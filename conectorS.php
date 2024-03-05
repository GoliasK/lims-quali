<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "cadastro";
$port = 3306;

$conn = new mysqli($servername, $username, $password, $database, $port);

// Verifica a conexão
// if ($conn->connect_error) {
//     die("Falha na conexão: " . $conn->connect_error);
// } else {
//     echo "Conexão bem-sucedida!";
// }


?>
