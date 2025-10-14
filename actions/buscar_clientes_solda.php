<?php
require_once '../config.php';

$conn = connectToDatabase('cadastro');

$search = isset($_GET['term']) ? $_GET['term'] : '';

$sql = "SELECT DISTINCT Cliente FROM solda WHERE Cliente LIKE ? LIMIT 10";
$stmt = $conn->prepare($sql);
$search_term = "%" . $search . "%";
$stmt->bind_param("s", $search_term);
$stmt->execute();
$result = $stmt->get_result();

$clients = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $clients[] = $row['Cliente'];
    }
}

$conn->close();

header('Content-Type: application/json');
echo json_encode($clients);
?>
