<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incluir Entrada</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>📥 Incluir Entrada de Produto</h2>
        
        <form class="form-estoque" id="formEntrada" action="processa_entrada.php" method="POST">
            <label for="produto_entrada">Produto:</label>
            <input type="text" id="produto_entrada" name="produto_entrada" placeholder="Código do Produto" required> 

            <label for="quantidade_entrada">Quantidade:</label>
            <input type="number" id="quantidade_entrada" name="quantidade_entrada" min="1" required>

            <label for="data_entrada">Data da Entrada:</label>
            <input type="date" id="data_entrada" name="data_entrada" required>

            <label for="fornecedor">Fornecedor (Opcional):</label>
            <input type="text" id="fornecedor" name="fornecedor">

            <button type="submit">Registrar Entrada</button>
        </form>

        <div id="successMessage" class="success-message">
            Entrada de produto **inserida** com sucesso!
        </div>

        <a href="index.php" class="back-link">Voltar para o Início</a>
    </div>

    <script>
            // Função para pegar parâmetros da URL
    function getUrlParameter(name) {
        name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
        var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
        var results = regex.exec(location.search);
        return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
    };

    // Verifica o status na URL
    const status = getUrlParameter('status');
    const msg = getUrlParameter('msg');
    const messageElement = document.getElementById('successMessage');

    if (status === 'sucesso') {
        // Se sucesso, mostra a mensagem
        messageElement.innerHTML = messageElement.innerHTML; // Mantém o texto padrão
        messageElement.style.display = 'block';
        setTimeout(() => messageElement.style.opacity = 1, 10);

        // Esconde a mensagem após 3 segundos
        setTimeout(() => {
            messageElement.style.opacity = 0;
            setTimeout(() => {
                messageElement.style.display = 'none';
            }, 500); 
        }, 3000);

    } else if (status === 'erro') {
        // Se erro, mostra o erro (opcional, requer CSS para .error-message)
        alert('ERRO: ' + msg); 
    }
    
    // Opcional: Remove o parâmetro da URL para não reaparecer no refresh
    if (status) {
         history.replaceState(null, '', location.pathname);
    }
    </script>
</body>
</html>