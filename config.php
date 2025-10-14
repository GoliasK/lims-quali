<?php
// config.php

// Controle de Erros: Exibe erros em ambiente local, mas os oculta em produção.
if (in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) {
    // Ambiente de Desenvolvimento (Local)
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    // Ambiente de Produção (Online)
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(E_ALL);
    ini_set('log_errors', 1); // Ativa o log de erros em arquivo
}

// Função para conectar a um banco específico
function connectToDatabase($database_name) {
    $servername = getenv('DB_HOST') ?: 'localhost';
    $username = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASS') ?: '';
    $port = getenv('DB_PORT') ?: 3306;

    $conn = new mysqli(
        $servername,
        $username, 
        $password,
        $database_name,
        (int)$port
    );
    
    if ($conn->connect_error) {
        // Em vez de die(), que expõe detalhes, podemos logar o erro em produção.
        if (ini_get('display_errors')) {
            die("Erro ao conectar ao banco '$database_name': " . $conn->connect_error);
        } else {
            // Em produção, logue o erro e mostre uma mensagem genérica.
            error_log("MySQL Connection Error: " . $conn->connect_error);
            die("Erro: Não foi possível conectar ao serviço de banco de dados.");
        }
    }
    
    $conn->set_charset("utf8");
    return $conn;
}
?>