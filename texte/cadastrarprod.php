<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "trabalho";
$port = 3306;

$conn = new mysqli($servername, $username, $password, $database, $port);

// Verifica a conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
} else {
    echo "Conexão bem-sucedida!";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtém os valores dos campos do formulário
    $tipo = $_POST['tipo'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $cor = $_POST['cor'];
    $voltagem = $_POST['voltagem'];
    $cod_fabricante = $_POST['cod_fabricante'];
    $preco = $_POST['preco'];

    // Prepara a consulta SQL para inserir um novo produto na tabela "produtos"
    $sql = "INSERT INTO produtos (tipo, marca, modelo, cor, voltagem, cod_fabricante, preco) 
            VALUES ('$tipo', '$marca', '$modelo', '$cor', '$voltagem', '$cod_fabricante', '$preco')";
    $sql = "INSERT INTO marcas (marcas) VALUES ('$marca')";

    if ($conn->query($sql) === TRUE) {
        echo "Novo produto cadastrado com sucesso!";
    } else {
        echo "Erro ao cadastrar produto: " . $conn->error;
    }
}

$conn->close();

?>
