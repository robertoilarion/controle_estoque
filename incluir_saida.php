<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incluir Saída</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>📤 Incluir Saída de Produto</h2>
        <form class="form-estoque" id="formSaida" action="processa_saida.php" method="POST">
            <label for="produto_saida">Produto:</label>
            <input type="text" id="produto_saida" name="produto_saida" placeholder="Código do Produto" required> 

            <label for="quantidade_saida">Quantidade:</label>
            <input type="number" id="quantidade_saida" name="quantidade_saida" min="1" required>

            <label for="data_saida">Data da Saída:</label>
            <input type="date" id="data_saida" name="data_saida" required>

            <label for="motivo_saida">Motivo da Saída:</label>
            <select id="motivo_saida" name="motivo_saida">
                <option value="venda">Venda</option>
                <option value="ajuste">Ajuste / Perda</option>
                <option value="consumo">Uso Interno / Consumo</option>
                <option value="outros">Outros</option>
            </select>

            <button type="submit">Registrar Saída</button>
        </form>

        <div id="successMessage" class="success-message">
            Saída **inserida** com sucesso!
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