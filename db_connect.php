<?php
    // Configurações do Banco de Dados
    $host = 'localhost'; // Seu host (geralmente localhost)
    $db   = 'controle_estoque'; // O nome que você deu ao seu banco de dados
    $user = 'root'; // Seu usuário do BD
    $pass = ''; // Sua senha do BD (vazio no XAMPP/WAMP padrão)
    $charset = 'utf8';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $e) {
        // Em um ambiente de produção, registre o erro ao invés de mostrá-lo.
        throw new \PDOException($e->getMessage(), (int)$e->getCode());
    }
?>