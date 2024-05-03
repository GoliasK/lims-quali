<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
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

// Obter o valor de query_OS
require_once "conectorS.php";
$query_OS ="SELECT id FROM amostra ORDER BY id DESC LIMIT 1;";
echo "<script>var query_OS = '" . $query_OS . "';</script>";

$stmt->close();
$conn->close();
?>
