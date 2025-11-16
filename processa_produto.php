<?php
include 'db_connect.php'; // Inclui a conexão com o banco de dados

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Recebe e sanitiza os dados do formulário
    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $codigo = filter_input(INPUT_POST, 'codigo', FILTER_SANITIZE_SPECIAL_CHARS);
    // Nota: O campo 'unidade' e 'descricao' também devem ser tratados se forem usados.

    if (empty($nome) || empty($codigo)) {
        // Redireciona de volta com uma mensagem de erro
        header("Location: incluir_produto.php?status=erro&msg=Campos obrigatórios vazios.");
        exit();
    }

    try {
        // 2. Prepara a query SQL com placeholders (?)
        $stmt = $pdo->prepare("INSERT INTO produto (idt, nome) VALUES (?, ?)");

        // 3. Executa a query, passando os valores (Prepared Statement)
        // Nota: O campo idt é a chave primária. Em bancos reais, use AUTO_INCREMENT ou sequências. 
        // Aqui, estou usando o 'codigo' como o idt (SKU), mas você pode ajustar se o idt for automático.
        $stmt->execute([$codigo, $nome]); 

        // 5. Redireciona com mensagem de sucesso
        header("Location: incluir_produto.php?status=sucesso");
        exit();

    } catch (\PDOException $e) {
        // Trata erro (ex: produto com mesmo ID/SKU já existe)
        $erro = urlencode("Erro ao cadastrar: " . $e->getMessage());
        header("Location: incluir_produto.php?status=erro&msg=$erro");
        exit();
    }
} else {
    // Se a requisição não for POST, redireciona
    header("Location: incluir_produto.php");
    exit();
}
?>