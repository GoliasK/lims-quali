<?php
// config.php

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
        die("Erro ao conectar ao banco '$database_name': " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8");
    return $conn;
}
?>