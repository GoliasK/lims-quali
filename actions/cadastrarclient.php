
<?php
require_once '../config.php';

// Conexão com o banco de dados usando a função centralizada
$conn = connectToDatabase('trabalho');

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
 header( 'Location: ../cadastro.php?success=1' );
$conn->close();

?>

