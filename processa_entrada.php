<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Recebe e sanitiza os dados
    $produto_id = filter_input(INPUT_POST, 'produto_entrada', FILTER_VALIDATE_INT); // Assumindo que você usa o ID/SKU
    $quantidade = filter_input(INPUT_POST, 'quantidade_entrada', FILTER_VALIDATE_INT);
    $data = filter_input(INPUT_POST, 'data_entrada', FILTER_SANITIZE_SPECIAL_CHARS);
    $fornecedor = filter_input(INPUT_POST, 'fornecedor', FILTER_SANITIZE_SPECIAL_CHARS);

    if ($produto_id === false || $quantidade === false || $quantidade <= 0) {
        // Tratar erro de validação
        header("Location: incluir_entrada.php?status=erro&msg=Dados inválidos.");
        exit();
    }

    try {
        // INICIA TRANSAÇÃO: Garante que as duas operações ocorram ou nenhuma ocorra
        $pdo->beginTransaction(); 

        // 2. Insere o registro na tabela de entradas
        $stmt_entrada = $pdo->prepare("INSERT INTO entrada (produto, quantidade, data_entrada, fornecedor) VALUES (?, ?, ?, ?)");
        $stmt_entrada->execute([$produto_id, $quantidade, $data, $fornecedor]);

        // 4. Confirma as duas operações
        $pdo->commit();

        // 5. Redireciona com sucesso
        header("Location: incluir_entrada.php?status=sucesso");
        exit();

    } catch (\PDOException $e) {
        // Se algo falhou, desfaz todas as alterações
        $pdo->rollBack();
        $erro = urlencode("Erro na entrada/saldo: " . $e->getMessage());
        header("Location: incluir_entrada.php?status=erro&msg=$erro");
        exit();
    }
} else {
    header("Location: incluir_entrada.php");
    exit();
}
?>