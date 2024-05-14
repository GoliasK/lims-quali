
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
    $nome = $_POST['nome'];
    $documentacao = $_POST['documentacao'];
    $endereco = $_POST['endereco'];
    $cartao = $_POST['cartao'];

    // Prepara a consulta SQL para inserir um novo cliente na tabela "clientes"
    $sql = "INSERT INTO clientes (nome, documentacao, endereco, cartao) VALUES ('$nome', '$documentacao', '$endereco', '$cartao')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Novo cliente inserido com sucesso!";
    } else {
        echo "Erro ao inserir cliente: " . $conn->error;
    }
}

$conn->close();

?>

