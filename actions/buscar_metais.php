<?php
require_once '../config.php';

$conn = connectToDatabase('material');

$search = isset($_GET['term']) ? $_GET['term'] : '';

$sql = "SELECT DISTINCT amostra FROM especificacao WHERE amostra LIKE ? LIMIT 10";
$stmt = $conn->prepare($sql);
$search_term = "%" . $search . "%";
$stmt->bind_param("s", $search_term);
$stmt->execute();
$result = $stmt->get_result();

$metais = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $metais[] = $row['amostra'];
    }
}

$conn->close();

header('Content-Type: application/json');
echo json_encode($metais);
?>
