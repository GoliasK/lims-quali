<?php
require_once 'ConectorM.php';
// Verifica se a requisição foi feita via AJAX
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    // Recebe os dados enviados via AJAX
    $dados_json = file_get_contents('php://input');
    $dados = json_decode($dados_json, true);
// Construa uma string de marcadores de posição para a consulta SQL
$placeholders = implode(",", array_fill(0, count($dados), "?"));

// Monta a instrução SQL
$sql = "INSERT INTO amostras (".implode(",", array_keys($dados)).") VALUES (".$placeholders.")";

// Prepara a declaração SQL para execução
$stmt = $conn->prepare($sql);

// Verifica se a preparação foi bem-sucedida
if ($stmt === false) {
    die("Erro na preparação da declaração SQL: " . $conn->error);
}

// Extrai os valores do array associativo para um array de valores
$valores = array_values($dados);

// Associa os valores aos parâmetros da declaração SQL
// O tipo de dado 's' significa que é um valor de string
$stmt->bind_param(str_repeat("s", count($valores)), ...$valores);

// Executa a declaração
$resultado = $stmt->execute();

// Verifica se a execução foi bem-sucedida
if ($resultado === false) {
    die("Erro na execução da declaração SQL: " . $stmt->error);
} else {
    echo "Dados inseridos com sucesso!";
}

// Fecha a declaração e a conexão
$stmt->close();
$conn->close();

?>
