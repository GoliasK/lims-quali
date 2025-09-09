<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cadastro";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
    $id = intval($_POST["id"]);
    $data = isset($_POST["data_custom"]) && !empty($_POST["data_custom"]) 
        ? $_POST["data_custom"] 
        : date("Y-m-d");

    $sql = "UPDATE amostra SET data_saida = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $data, $id);

    if ($stmt->execute()) {
        echo "Data de saída atualizada com sucesso!";
    } else {
        echo "Erro ao atualizar: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();

// voltar para a página anterior
header("Location: banco-de-dados.html");
exit();
?>
