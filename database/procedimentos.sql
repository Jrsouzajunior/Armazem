-- 1. Registra uma transferência completa com todos os itens de uma vez
DELIMITER $$
CREATE PROCEDURE spRegistrarTransferencia(
    IN p_cd_filial_origem  BIGINT UNSIGNED,
    IN p_cd_filial_destino BIGINT UNSIGNED,
    IN p_cd_usuario        BIGINT UNSIGNED,
    IN p_itens             JSON   
)
BEGIN
    DECLARE vt_cd_transferencia BIGINT UNSIGNED;
    DECLARE vt_i INT DEFAULT 0;
    DECLARE vt_total INT;
    DECLARE vt_produto BIGINT UNSIGNED;
    DECLARE vt_qty DECIMAL(10,3);

    IF p_cd_filial_origem = p_cd_filial_destino THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Filial de origem e destino não podem ser iguais.';
    END IF;

    START TRANSACTION;

    INSERT INTO transferencia (cd_filial_origem, cd_filial_destino, cd_usuario, nm_status)
        VALUES (p_cd_filial_origem, p_cd_filial_destino, p_cd_usuario, 'pendente');

    SET vt_cd_transferencia = LAST_INSERT_ID();
    SET vt_total = JSON_LENGTH(p_itens);

    WHILE vt_i < vt_total DO
        SET vt_produto = JSON_UNQUOTE(JSON_EXTRACT(p_itens, CONCAT('$[', vt_i, '].cd_produto')));
        SET vt_qty     = JSON_UNQUOTE(JSON_EXTRACT(p_itens, CONCAT('$[', vt_i, '].qt')));

        INSERT INTO transferencia_item (cd_transferencia, cd_produto, qt_transferencia_item)
            VALUES (vt_cd_transferencia, vt_produto, vt_qty);

        SET vt_i = vt_i + 1;
    END WHILE;

    COMMIT;

    SELECT vt_cd_transferencia AS cd_transferencia_gerada;
END$$
DELIMITER ;

-- 2. Confirma uma transferência e gera as movimentações de saída e entrada
DELIMITER $$
CREATE PROCEDURE spConfirmarTransferencia(
    IN p_cd_transferencia BIGINT UNSIGNED
)
BEGIN
    DECLARE vt_origem  BIGINT UNSIGNED;
    DECLARE vt_destino BIGINT UNSIGNED;
    DECLARE vt_usuario BIGINT UNSIGNED;
    DECLARE vt_status  VARCHAR(20);

    SELECT cd_filial_origem, cd_filial_destino, cd_usuario, nm_status
        INTO vt_origem, vt_destino, vt_usuario, vt_status
        FROM transferencia
        WHERE cd_transferencia = p_cd_transferencia;

    IF vt_status != 'pendente' THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Somente transferências pendentes podem ser confirmadas.';
    END IF;

    START TRANSACTION;

    INSERT INTO movimentacao (cd_produto, cd_filial, cd_usuario, nm_tipo, qt_movimentacao, nm_referencia_tipo, cd_referencia_id)
        SELECT cd_produto, vt_origem,  vt_usuario, 'transferencia_saida',   qt_transferencia_item, 'transferencia', p_cd_transferencia
            FROM transferencia_item WHERE cd_transferencia = p_cd_transferencia
    UNION ALL
        SELECT cd_produto, vt_destino, vt_usuario, 'transferencia_entrada', qt_transferencia_item, 'transferencia', p_cd_transferencia
            FROM transferencia_item WHERE cd_transferencia = p_cd_transferencia;

    UPDATE transferencia SET nm_status = 'confirmada' WHERE cd_transferencia = p_cd_transferencia;

    COMMIT;
END$$
DELIMITER ;

-- 3. Abre um inventário e pré-popula com o saldo atual de cada produto da filial
DELIMITER $$
CREATE PROCEDURE spAbrirInventario(
    IN p_cd_filial  BIGINT UNSIGNED,
    IN p_cd_usuario BIGINT UNSIGNED
)
BEGIN
    DECLARE vt_cd_inventario BIGINT UNSIGNED;

    IF EXISTS (
        SELECT 1 FROM inventario
        WHERE cd_filial = p_cd_filial AND nm_status = 'aberto'
    ) THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Já existe um inventário aberto para esta filial.';
    END IF;

    INSERT INTO inventario (cd_filial, cd_usuario, nm_status)
        VALUES (p_cd_filial, p_cd_usuario, 'aberto');

    SET vt_cd_inventario = LAST_INSERT_ID();

    INSERT INTO inventario_item (cd_inventario, cd_produto, qt_esperada, qt_contada, qt_divergencia)
        SELECT vt_cd_inventario, cd_produto, qt_estoque, 0, 0
            FROM estoque
            WHERE cd_filial = p_cd_filial;

    SELECT vt_cd_inventario AS cd_inventario_gerado;
END$$
DELIMITER ;

-- 4. Fecha o inventário, calcula divergências e gera ajustes no estoque
DELIMITER $$
CREATE PROCEDURE spFecharInventario(
    IN p_cd_inventario BIGINT UNSIGNED
)
BEGIN

    UPDATE inventario_item
        SET qt_divergencia = qt_contada - qt_esperada
        WHERE cd_inventario = p_cd_inventario;

    INSERT INTO movimentacao (cd_produto, cd_filial, cd_usuario, nm_tipo, qt_movimentacao, nm_referencia_tipo, cd_referencia_id)
        SELECT
            ii.cd_produto,
            i.cd_filial,
            i.cd_usuario,
            IF(ii.qt_divergencia > 0, 'ajuste_positivo', 'ajuste_negativo'),
            ABS(ii.qt_divergencia),
            'inventario',
            p_cd_inventario
        FROM inventario_item ii
        JOIN inventario i ON i.cd_inventario = ii.cd_inventario
        WHERE ii.cd_inventario = p_cd_inventario
          AND ii.qt_divergencia != 0;

    UPDATE inventario
        SET nm_status = 'fechado', dt_fechado_em = NOW()
        WHERE cd_inventario = p_cd_inventario;
END$$
DELIMITER ;