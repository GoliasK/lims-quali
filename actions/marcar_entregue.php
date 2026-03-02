<?php
require_once '../config.php';
header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Requisição inválida.'];

try {
    $conn = connectToDatabase('cadastro');
    if (!$conn) {
        throw new Exception('Falha ao conectar ao banco de dados.');
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
        $id = intval($_POST["id"]);
        $data = isset($_POST["data_saida"]) && !empty($_POST["data_saida"]) 
            ? $_POST["data_saida"] 
            : date("Y-m-d");

        $sql = "UPDATE amostra SET data_saida = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception('Erro na preparação da query: ' . $conn->error);
        }
        
        $stmt->bind_param("si", $data, $id);

        if ($stmt->execute()) {
            $response = ['success' => true, 'message' => 'Data de saída atualizada com sucesso!'];
        } else {
            throw new Exception('Erro ao executar a query: ' . $stmt->error);
        }
        $stmt->close();
    }
    $conn->close();
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
exit();
?>

