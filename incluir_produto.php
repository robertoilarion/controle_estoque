<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incluir Produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>📦 Incluir Novo Produto</h2>
        
        <form class="form-estoque" id="formProduto" action="processa_produto.php" method="POST">
            <label for="nome">Nome do Produto:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="codigo">Código/SKU:</label>
            <input type="text" id="codigo" name="codigo">

            <label for="unidade">Unidade de Medida:</label>
            <select id="unidade" name="unidade">
                <option value="un">Unidade</option>
                <option value="kg">Quilograma (KG)</option>
                <option value="m">Metro (M)</option>
            </select>
            
            <label for="descricao">Descrição (Opcional):</label>
            <textarea id="descricao" name="descricao"></textarea>

            <button type="submit">Cadastrar Produto</button>
        </form>

        <div id="successMessage" class="success-message">
            Produto **cadastrado** com sucesso!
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