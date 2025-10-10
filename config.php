<?php
// config.php

// Define se o ambiente é local ou de produção
define('IS_LOCAL', in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1']));

// Configurações do banco de dados local
$local_config = [
    'servername' => "localhost",
    'username' => "root",
    'password' => "",
    'port' => 3306
];

// Configurações do Hostinger (você vai pegar essas informações no painel)
$hostinger_config = [
    'servername' => "localhost",
    'username' => "seu_usuario_hostinger", // Ex: u123456789_user
    'password' => "sua_senha_hostinger",   // A senha que você criou
    'port' => 3306
];

// Função para obter a configuração ativa
function get_active_config() {
    global $local_config, $hostinger_config;
    return IS_LOCAL ? $local_config : $hostinger_config;
}

// Função para conectar a um banco específico
function connectToDatabase($database_name) {
    $config = get_active_config();
    
    $conn = new mysqli(
        $config['servername'],
        $config['username'], 
        $config['password'],
        $database_name,
        $config['port']
    );
    
    if ($conn->connect_error) {
        die("Erro ao conectar ao banco '$database_name': " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8");
    return $conn;
}
?> 