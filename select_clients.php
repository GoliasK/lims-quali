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
    echo "<select id='clientDropdown' name='cliente' required>"; // Adicionando o atributo name com o valor "cliente"
    while($row = $result->fetch_assoc()) {
        echo "<option value='" . $row["cliente"] . "' data-client-id='" . $row["COD_CLIENTE"] . "'>" . $row["cliente"] . "</option>";
    }
    echo "</select>";
} else {
    echo "<option value='' name='cliente'>Nenhum resultado encontrado</option>";
}

$stmt->close();
$conn->close();
?>
