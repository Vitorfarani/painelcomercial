<?php

// ===============================================
// EXPLICAÇÃO GERAL:
// Este código identifica se o sistema está rodando
// no ambiente local (localhost) ou no servidor oficial,
// monta a URL base correta de acordo com isso e define
// essa URL como uma constante (BASE_URL) para ser usada
// em qualquer parte do sistema.
// ===============================================




// Verifica se a variável global $_SERVER['SERVER_NAME'] existe.
// Caso exista, atribui seu valor à variável $server_name.
// Caso não exista, atribui NULL.
$server_name = isset($_SERVER['SERVER_NAME']) ? ($_SERVER['SERVER_NAME']) : (NULL);

// Verifica se a variável global $_SERVER['REQUEST_SCHEME'] existe (http ou https).
// Caso exista, atribui seu valor à variável $server_scheme.
// Caso não exista, atribui NULL.
$server_scheme = isset($_SERVER['REQUEST_SCHEME']) ? ($_SERVER['REQUEST_SCHEME']) : (NULL);

// Verifica se o nome do servidor é 'localhost' (ambiente de desenvolvimento local).
if($server_name==='localhost') {
    // Monta a URL base do projeto quando estiver rodando localmente.
    $url = $server_scheme . '://' . $server_name . '/comercialproderj/src/public';
}

// Verifica se o nome do servidor é o domínio oficial de produção.
if($server_name==='comercialproderj.proderj.rj.gov.br') {
    // Monta a URL base do projeto quando estiver no servidor de produção.
    $url = $server_scheme . '://' . $server_name . '/src/public';
}

// Define uma constante chamada BASE_URL com a URL montada anteriormente.
// Essa constante poderá ser usada em qualquer parte do sistema.
define('BASE_URL', $url);
?>
