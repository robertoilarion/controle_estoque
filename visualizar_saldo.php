<?php
// Inclui o arquivo de conexão com o banco de dados.
// Certifique-se de que 'db_connect.php' está no mesmo diretório.
include 'db_connect.php'; 

// 1. Define uma variável para armazenar os resultados
$produtos_saldo = [];

try {
    // 2. Prepara e executa a consulta na VIEW
    // A VIEW saldo_atual_view calcula o saldo dinamicamente (Entradas - Saídas)
    $stmt = $pdo->prepare("SELECT * FROM saldo_atual_view;");
    
    $stmt->execute();
    
    // 3. Obtém todos os resultados como um array associativo
    $produtos_saldo = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (\PDOException $e) {
    // Em caso de erro na consulta, registra e exibe uma mensagem
    // Em produção, você apenas registraria o erro.
    $erro = "Erro ao buscar dados do saldo: " . $e->getMessage();
    // Você pode querer exibir uma mensagem de erro mais amigável ao usuário final
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Saldo de Estoque</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>📄 Saldo Atual do Estoque</h2>
        <p>Visão geral de todos os produtos cadastrados e suas quantidades atuais.</p>
        
        <?php if (!empty($erro)): ?>
            <div style="color: red; padding: 10px; border: 1px solid red; margin-bottom: 20px;"><?php echo $erro; ?></div>
        <?php endif; ?>

        <?php if (empty($produtos_saldo)): ?>
            <p style="text-align: center; color: #555;">Nenhum produto encontrado ou saldo indisponível.</p>
        <?php else: ?>
            <table class="inventory-table">
                <thead>
                    <tr>
                        <th>Cód. SKU</th>
                        <th>Produto</th>
                        <th>Entradas (Total)</th>
                        <th>Saídas (Total)</th>
                        <th>Saldo Atual</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produtos_saldo as $produto): ?>
                        <?php
                            $saldo = (int)$produto['saldo'];
                            // Lógica de status (Limite baixo fictício de 50 unidades)
                            $status_class = ($saldo < 5) ? 'status-low' : 'status-ok';
                            $status_text = ($saldo < 5) ? 'Baixo' : 'Em Estoque';
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($produto['codigo']); ?></td>
                            <td><?php echo htmlspecialchars($produto['produto']); ?></td>
                            <td><?php echo number_format($produto['entrada'], 0, ',', '.'); ?></td>
                            <td><?php echo number_format($produto['saida'], 0, ',', '.'); ?></td>
                            <td><?php echo number_format($saldo, 0, ',', '.'); ?></td>
                            <td class="<?php echo $status_class; ?>"><?php echo $status_text; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <a href="index.php" class="back-link">Voltar para o Início</a>
    </div>
</body>
</html>