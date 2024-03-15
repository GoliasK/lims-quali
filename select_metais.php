<?php
require 'conectorM.php';

$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT amostra FROM especificacao";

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
        echo "<li class='option'>" . $row["amostra"] . "</li>";
    }
} else {
    echo "<li class='option'>Nenhum resultado encontrado</li>";
}

$stmt->close();
$conn->close();
?>