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
    $id_produto = $_POST['id_produto'];
    $data_inicio = $_POST['data_inicio'];
    $data_termino = $_POST['data_termino'];

    // Prepara a consulta SQL para inserir uma nova promoção na tabela "promocao"
    $sql = "INSERT INTO promocao (id_produto, data_inicio, data_termino) VALUES ('$id_produto', '$data_inicio', '$data_termino')";

    if ($conn->query($sql) === TRUE) {
        echo "Nova promoção cadastrada com sucesso!";
    } else {
        echo "Erro ao cadastrar promoção: " . $conn->error;
    }
}

$conn->close();

?>
