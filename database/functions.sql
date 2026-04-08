-- 1. Retorna o saldo atual de um produto em uma filial
DELIMITER $$
CREATE FUNCTION sfObterSaldoEstoque(
    p_cd_produto BIGINT UNSIGNED,
    p_cd_filial  BIGINT UNSIGNED
)
RETURNS DECIMAL(10,3)
DETERMINISTIC
BEGIN
    DECLARE vt_saldo DECIMAL(10,3) DEFAULT 0;

    SELECT qt_estoque INTO vt_saldo
        FROM estoque
        WHERE cd_produto = p_cd_produto
          AND cd_filial  = p_cd_filial;

    RETURN COALESCE(vt_saldo, 0);
END$$
DELIMITER ;

-- 2. Calcula o valor total do estoque de um produto em uma filial (saldo × preço de custo)
DELIMITER $$
CREATE FUNCTION sfCalcularValorEstoque(
    p_cd_produto BIGINT UNSIGNED,
    p_cd_filial  BIGINT UNSIGNED
)
RETURNS DECIMAL(15,2)
DETERMINISTIC
BEGIN
    DECLARE vt_saldo  DECIMAL(10,3);
    DECLARE vt_preco  DECIMAL(10,2);

    SELECT e.qt_estoque, p.vl_preco_custo
        INTO vt_saldo, vt_preco
        FROM estoque e
        JOIN produto p ON p.cd_produto = e.cd_produto
        WHERE e.cd_produto = p_cd_produto
          AND e.cd_filial  = p_cd_filial;

    RETURN COALESCE(vt_saldo * vt_preco, 0);
END$$
DELIMITER ;

-- 3. Verifica se um produto está abaixo do estoque mínimo (retorna TRUE/FALSE)
DELIMITER $$
CREATE FUNCTION sfEstoqueAbaixoDoMinimo(
    p_cd_produto BIGINT UNSIGNED,
    p_cd_filial  BIGINT UNSIGNED
)
RETURNS BOOLEAN
DETERMINISTIC
BEGIN
    DECLARE vt_saldo  DECIMAL(10,3);
    DECLARE vt_minima DECIMAL(10,3);

    SELECT qt_estoque INTO vt_saldo
        FROM estoque
        WHERE cd_produto = p_cd_produto AND cd_filial = p_cd_filial;

    SELECT qt_minima INTO vt_minima
        FROM estoque_minimo
        WHERE cd_produto = p_cd_produto AND cd_filial = p_cd_filial;

    RETURN (vt_saldo IS NOT NULL AND vt_minima IS NOT NULL AND vt_saldo < vt_minima);
END$$
DELIMITER ;

-- 4. Retorna quantos dias faltam para a assinatura de uma empresa vencer
DELIMITER $$
CREATE FUNCTION sfDiasParaVencimentoAssinatura(
    p_cd_empresa BIGINT UNSIGNED
)
RETURNS INT
DETERMINISTIC
BEGIN
    DECLARE vt_renovacao DATE;

    SELECT dt_renovacao INTO vt_renovacao
        FROM assinatura
        WHERE cd_empresa = p_cd_empresa
          AND nm_status  = 'ativa'
        LIMIT 1;

    RETURN DATEDIFF(vt_renovacao, CURDATE());
END$$
DELIMITER ;