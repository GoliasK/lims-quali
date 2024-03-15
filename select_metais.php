<?php
require_once 'conectorM.php';

$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT amostra FROM material";

if (!empty($searchTerm)) {
    $searchTerm = '%' . $searchTerm . '%';
    $sql .= " WHERE amostra LIKE ?";
}

$stmt = $conn->prepare($sql);

if (!empty($searchTerm)) {
    $stmt->bind_param('s', $searchTerm);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<option value='" . $row["amostra"] . "'>" . $row["amostra"] . "</option>";
    }
} else {
    echo "<option value=''>Nenhum resultado encontrado</option>";
}

$stmt->close();
$conn->close();
?>
