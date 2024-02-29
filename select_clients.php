<?php
require_once 'conector.php';

$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT cliente, COD_CLIENTE FROM clientes";

if (!empty($searchTerm)) {
    $searchTerm = '%' . $searchTerm . '%';
    $sql .= " WHERE cliente LIKE ?";
}

$stmt = $conn->prepare($sql);

if (!empty($searchTerm)) {
    $stmt->bind_param('s', $searchTerm);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<option value='" . $row["cliente"] . "' data-client-id='" . $row["COD_CLIENTE"] . "'>" . $row["cliente"] . "</option>";
    }
} else {
    echo "<option value=''>Nenhum resultado encontrado</option>";
}

$stmt->close();
$conn->close();
?>