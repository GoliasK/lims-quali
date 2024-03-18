<?php
require 'conectorM.php';

$searchTerm = isset($_GET['material']) ? $_GET['material'] : '';
echo "Termo de pesquisa: " . $searchTerm;


$sql = "SELECT amostra FROM especificacao";

if (!empty($searchTerm)) {
    $searchTerm = '%' . $searchTerm . '%';
    $sql .= " WHERE amostra LIKE ?";
}

echo "Executando consulta SQL...";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo "Erro ao preparar a consulta SQL: " . $conn->error;
} else {
    echo "Consulta SQL preparada com sucesso.";
}


if (!empty($searchTerm)) {
    $stmt->bind_param('s', $searchTerm);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<option value='" . $row["amostra"] ."'>" . $row["amostra"] ."</option>";
    }
} else {
    echo "<option value=''>Nenhum resultado encontrado</option>";
}

$stmt->close();
$conn->close();
?>
