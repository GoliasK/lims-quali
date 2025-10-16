
<?php
require_once '../config.php';
$conn = connectToDatabase('cadastro');
// Consulta SQL
$sql = "SELECT id FROM amostra ORDER BY id DESC LIMIT 1;";
$result = $conn->query($sql);

// Verificar se a consulta retornou resultados
if ($result->num_rows > 0) {
    // Output dos dados de cada linha
    while($row = $result->fetch_assoc()) {
        echo "Última O.S.: " . $row["id"];
    }
} else {
    echo "0 resultados";
}

// Fechar conexão
$conn->close();
?>
