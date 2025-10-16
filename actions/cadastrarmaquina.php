
<?php
require_once '../config.php';

// Conexão com o banco de dados usando a função centralizada
$conn = connectToDatabase('trabalho');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtém os valores dos campos do formulário
    $nome = $_POST['nome'];
    $tipo_maquina = $_POST['tipo_maquina'];
    $certificado_validacao = $_POST['certificado_validacao'];
    $historico_reparo = $_POST['historico_reparo'];
    $calibracao     = $_POST['calibracao'];
    // Prepara a consulta SQL para inserir um novo cliente na tabela "clientes"
    $sql = "INSERT INTO maquinario (nome, tipo_maquina, certificado_validacao, historico_reparo, calibracao) VALUES ('$nome', '$tipo_maquina', '$certificado_validacao', '$historico_reparo', '$calibracao')";

    if ($conn->query($sql) === TRUE) {
        echo "Novo Maquinario inserido com sucesso!";
    } else {
        echo "Erro ao inserir Maquinario: " . $conn->error;
    }
}

$conn->close();

?>

