<?php

define('DB_HOST', '10.11.61.66');
define('DB_PORT', '3306');
define('DB_DATABASE', 'desenvolvimento');
define('DB_USERNAME', 'desenvolvedor');
define('DB_PASSWORD', '1234');

try {
    // A variável de conexão agora se chama $pdo
    $pdo = new PDO(
        "mysql:host=" . DB_HOST .
        ";port=" . DB_PORT . 
        ";dbname=" . DB_DATABASE, DB_USERNAME, DB_PASSWORD,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false, // Boa prática para segurança
        ]
    );

} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}

?>