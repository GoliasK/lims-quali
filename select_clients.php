<?php
require_once 'conector.php';

$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT COD, COD_CLIENTE FROM clientes";

if (!empty($searchTerm)) {
    $searchTerm = '%' . $searchTerm . '%';
    $sql .= " WHERE COD LIKE ?";
}

$stmt = $conn->prepare($sql);

if (!empty($searchTerm)) {
    $stmt->bind_param('s', $searchTerm);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<option value='" . $row["COD"] . "' data-client-id='" . $row["COD_CLIENTE"] . "'>" . $row["COD"] . "</option>";
    }
} else {
    echo "<option value=''>Nenhum resultado encontrado</option>";
}

$stmt->close();
$conn->close();
?>