-- 1. Após inserir uma movimentação, atualiza o cache de estoque
DELIMITER $$
CREATE TRIGGER spAtualizarEstoqueAposMovimentacao
AFTER INSERT ON movimentacao
FOR EACH ROW
BEGIN

    IF NEW.nm_tipo IN ('entrada', 'ajuste_positivo', 'transferencia_entrada') THEN
        INSERT INTO estoque (cd_produto, cd_filial, qt_estoque)
            VALUES (NEW.cd_produto, NEW.cd_filial, NEW.qt_movimentacao)
        ON DUPLICATE KEY UPDATE
            qt_estoque = qt_estoque + NEW.qt_movimentacao;
            
    ELSEIF NEW.nm_tipo IN ('saida', 'ajuste_negativo', 'transferencia_saida') THEN
        UPDATE estoque
            SET qt_estoque = qt_estoque - NEW.qt_movimentacao
        WHERE cd_produto = NEW.cd_produto
          AND cd_filial  = NEW.cd_filial;
    END IF;
END$$
DELIMITER ;

-- 2. Após atualizar estoque, verifica se atingiu o mínimo e gera alerta
DELIMITER $$
CREATE TRIGGER spVerificarEstoqueMinimoAposAtualizacao
AFTER UPDATE ON estoque
FOR EACH ROW
BEGIN
    DECLARE vt_minima DECIMAL(10,3);
    DECLARE vt_empresa BIGINT UNSIGNED;

    SELECT em.qt_minima INTO vt_minima
        FROM estoque_minimo em
        WHERE em.cd_produto = NEW.cd_produto
          AND em.cd_filial  = NEW.cd_filial
        LIMIT 1;

    SELECT f.cd_empresa INTO vt_empresa
        FROM filial f WHERE f.cd_filial = NEW.cd_filial;

    IF vt_minima IS NOT NULL AND NEW.qt_estoque < vt_minima THEN
        INSERT INTO alerta (cd_empresa, cd_produto, cd_filial, nm_status, ic_lido)
            VALUES (vt_empresa, NEW.cd_produto, NEW.cd_filial, 'estoque_min', FALSE);
    END IF;
END$$
DELIMITER ;

-- 3. Antes de inserir movimentação de saída, bloqueia se não houver saldo
DELIMITER $$
CREATE TRIGGER spBloquearSaidaSemSaldo
BEFORE INSERT ON movimentacao
FOR EACH ROW
BEGIN
    DECLARE vt_saldo DECIMAL(10,3);

    IF NEW.nm_tipo IN ('saida', 'transferencia_saida') THEN
        SELECT qt_estoque INTO vt_saldo
            FROM estoque
            WHERE cd_produto = NEW.cd_produto
              AND cd_filial  = NEW.cd_filial;

        IF vt_saldo IS NULL OR vt_saldo < NEW.qt_movimentacao THEN
            SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Saldo insuficiente para esta movimentação.';
        END IF;
    END IF;
END$$
DELIMITER ;

-- 4. Após inserir movimentação, registra na auditoria automaticamente
DELIMITER $$
CREATE TRIGGER spRegistrarAuditoriaMovimentacao
AFTER INSERT ON movimentacao
FOR EACH ROW
BEGIN
    DECLARE vt_empresa BIGINT UNSIGNED;

    SELECT f.cd_empresa INTO vt_empresa
        FROM filial f WHERE f.cd_filial = NEW.cd_filial;

    INSERT INTO registro_auditoria (
        cd_usuario, cd_empresa, cd_registro,
        cd_ip, nm_acao, nm_tabela, vl_antigo, vl_novo
    ) VALUES (
        NEW.cd_usuario,
        vt_empresa,
        NEW.cd_movimentacao,
        '0.0.0.0',         
        'INSERT',
        'movimentacao',
        NULL,
        JSON_OBJECT(
            'nm_tipo',           NEW.nm_tipo,
            'qt_movimentacao',   NEW.qt_movimentacao,
            'vl_custo_unitario', NEW.vl_custo_unitario
        )
    );
END$$
DELIMITER ;

-- 5. Após atualizar status do pedido de compra para 'recebido', gera entrada no estoque
DELIMITER $$
CREATE TRIGGER spGerarEntradaAposRecebimentoPedido
AFTER UPDATE ON pedido_compra
FOR EACH ROW
BEGIN
    DECLARE done INT DEFAULT 0;
    DECLARE vt_produto  BIGINT UNSIGNED;
    DECLARE vt_qty      DECIMAL(10,3);
    DECLARE vt_preco    DECIMAL(10,2);

    DECLARE cur CURSOR FOR
        SELECT cd_produto, qt_pedido_compra_item, vl_preco_unitario
            FROM pedido_compra_item
            WHERE cd_pedido_compra = NEW.cd_pedido_compra;

    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;

    IF OLD.nm_status != 'recebido' AND NEW.nm_status = 'recebido' THEN
        OPEN cur;
        loop_itens: LOOP
            FETCH cur INTO vt_produto, vt_qty, vt_preco;
            IF done THEN LEAVE loop_itens; END IF;

            INSERT INTO movimentacao (
                cd_produto, cd_filial, cd_usuario,
                nm_tipo, qt_movimentacao, vl_custo_unitario,
                nm_referencia_tipo, cd_referencia_id
            ) VALUES (
                vt_produto,
                NEW.cd_filial,
                NEW.cd_usuario,
                'entrada',
                vt_qty,
                vt_preco,
                'pedido_compra',
                NEW.cd_pedido_compra
            );
        END LOOP;
        CLOSE cur;
    END IF;
END$$
DELIMITER ;