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
    $id_cliente = $_POST['id_cliente'];
    $id_produto = $_POST['id_produto'];
    $data_entrada = $_POST['data_entrada'];
    $data_saida = $_POST['data_saida'];
    $data_chegada = $_POST['data_chegada'];
    $preco_frete = $_POST['preco_frete'];

    // Prepara a consulta SQL para inserir um novo pedido na tabela "pedidos"
    $sql = "INSERT INTO pedidos (id_cliente, id_produto, data_entrada, data_saida, data_chegada, preco_frete) VALUES ('$id_cliente', '$id_produto', '$data_entrada', '$data_saida', '$data_chegada', '$preco_frete')";

    if ($conn->query($sql) === TRUE) {
        echo "Novo pedido inserido com sucesso!";
    } else {
        echo "Erro ao inserir pedido: " . $conn->error;
    }
}

$conn->close();

?>
