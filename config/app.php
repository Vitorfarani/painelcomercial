<?php
// ===============================================
// CONFIGURAÇÃO DE URL BASE DO SISTEMA
// ===============================================

// Captura o nome do servidor (ex: localhost, painelcomercial.test, etc.)
$server_name = $_SERVER['SERVER_NAME'] ?? null;

// Captura o esquema de requisição (http ou https)
$server_scheme = $_SERVER['REQUEST_SCHEME'] ?? 'http';

// Define a URL base conforme o ambiente
if ($server_name === 'localhost') {
    // Ambiente local (Laragon, XAMPP, etc.)
    $url = $server_scheme . '://' . $server_name . '/painelcomercial/src/public';
} elseif ($server_name === 'comercialproderj.proderj.rj.gov.br') {
    // Ambiente de produção
    $url = $server_scheme . '://' . $server_name . '/src/public';
} else {
    // Ambiente de testes (ex: painelcomercial.test)
    $url = $server_scheme . '://' . $server_name . '/painelcomercial/src/public';
}

// Define a constante BASE_URL para uso global
define('BASE_URL', $url);
?>
