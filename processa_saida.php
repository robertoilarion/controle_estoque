<?php
include 'db_connect.php'; // Inclui o arquivo de conexão PDO

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Recebe e sanitiza os dados
    $produto_id = filter_input(INPUT_POST, 'produto_saida', FILTER_VALIDATE_INT);
    $quantidade = filter_input(INPUT_POST, 'quantidade_saida', FILTER_VALIDATE_INT);
    $data = filter_input(INPUT_POST, 'data_saida', FILTER_SANITIZE_SPECIAL_CHARS);
    $motivo = filter_input(INPUT_POST, 'motivo_saida', FILTER_SANITIZE_SPECIAL_CHARS);

    if ($produto_id === false || $quantidade === false || $quantidade <= 0) {
        $erro = urlencode("Dados inválidos ou quantidade incorreta.");
        header("Location: incluir_saida.php?status=erro&msg=$erro");
        exit();
    }

    try {
        // INICIA TRANSAÇÃO: Garante que as três operações (leitura, escrita na saida, escrita no saldo) sejam seguras.
        $pdo->beginTransaction(); 

        // 4. Insere o registro na tabela de saídas
        $stmt_saida = $pdo->prepare("INSERT INTO saida (produto, quantidade, data_saida, motivo) VALUES (?, ?, ?, ?)");
        $stmt_saida->execute([$produto_id, $quantidade, $data, $motivo]);

        // 6. Confirma todas as operações
        $pdo->commit();

        // 7. Redireciona com sucesso
        header("Location: incluir_saida.php?status=sucesso");
        exit();

    } catch (\PDOException $e) {
        // Se algo falhou (ex: erro de chave estrangeira, BD, etc.), desfaz tudo.
        $pdo->rollBack();
        $erro = urlencode("Erro na saída/saldo: " . $e->getMessage());
        header("Location: incluir_saida.php?status=erro&msg=$erro");
        exit();
    }
} else {
    // Redireciona se a requisição não for POST
    header("Location: incluir_saida.php");
    exit();
}
?>