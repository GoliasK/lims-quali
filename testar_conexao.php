<?php
// Inclui o arquivo de conexão com o banco de dados
require_once 'conector.php';

// Testa a conexão com o banco de dados
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Conexão bem-sucedida!";
}

// Fecha a conexão com o banco de dados

?>