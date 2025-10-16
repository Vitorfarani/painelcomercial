<?php

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_DATABASE', 'desenvolvimento');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');

try {
    
    $pdo = new PDO(
        
        "mysql:host=" . DB_HOST .
        ";port=" . DB_PORT . 
        ";dbname=" . DB_DATABASE, DB_USERNAME, DB_PASSWORD,
        
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
