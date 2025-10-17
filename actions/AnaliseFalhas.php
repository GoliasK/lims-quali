<?php
require_once '../config.php';

$ordem_servico = $_GET['ordem_servico'];

// Establish a connection to the database
$conn = connectToDatabase('cadastro');

// Prepare and bind
$stmt = $conn->prepare("SELECT COD_CLIENTE FROM analise_falhas WHERE id = ? ORDER BY versao DESC LIMIT 1");
$stmt->bind_param("s", $ordem_servico);

// Execute the prepared statement
if ($stmt->execute()) {
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {
        $COD_CLIENTE = $row['COD_CLIENTE'];

        // Assuming you want to do something with the other columns as well
        // You would need to select them in the query above
        // For example: SELECT COD_CLIENTE, estadoSql, COD, analise_falhas, conclusao, comentarios FROM ...

        // Present the required client information in the report page
        echo "<h1>Client Information</h1>";
        // echo "<p><strong>Client Name:</strong> ". $row['COD'] . "</p>"; // Uncomment if you select this column
        echo "<p><strong>Client Code:</strong> ". $COD_CLIENTE . "</p>";
        // echo "<p><strong>Number of Tests:</strong> ". $row['analise_falhas'] . "</p>"; // Uncomment if you select this column
        // echo "<p><strong>Conclusion:</strong> ". $row['conclusao'] . "</p>"; // Uncomment if you select this column
        // echo "<p><strong>Comments:</strong> ". $row['comentarios'] . "</p>"; // Uncomment if you select this column
    } else {
        echo "No records found.";
    }
}

$conn->close();
?>


