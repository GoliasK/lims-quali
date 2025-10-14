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

<!-- Title: Generating a Report Page for Fault Analysis Testing

You need to train an AI to generate code for a report page which serves as the final part of the project. The page will be used for creating reports that will later be transformed into PDFs. The report page should have a simple design and its main purpose is to present client information in an informative manner.

The title of the page should be: "Fault Analysis Testing Report".

Here is the basic outline for creating the page:

Connection to Database: Establish a connection to the 'registros' database hosted on localhost.

php
Copy code
// Establish connection to the 'registros' database
$servername = "localhost";
$username = "root";
$password = "";
$database = "registros";

$connection = new mysqli($servername, $username, $password, $database);
Database Schema Overview: The database schema includes the following columns:

estadoSql: This column stores the project's state. It initializes as 0 and changes to 2 when either comments or conclusions are ready. It changes to 3 when the report is finalized.
COD: This column stores the client's name.
COD_CLIENTE: This column stores the client's code.
versao: This is the primary key of the table, used to identify each record.
id: This column represents the Order of Service (O.S) and serves as a fundamental identifier alongside the version.
analise_falhas: This column stores the number of tests to be performed. It must have at least 1, with additional attachments during the process.
conclusao: This is the most important field, storing data in the database.
comentarios: Similar to 'conclusao', this field stores code comments.
Explanation: Provide detailed explanations for each column of the database schema to ensure clarity and understanding.

You need to guide the AI to generate PHP code that effectively implements the functionality described above, incorporating appropriate error handling and security measures where necessary. The generated code should effectively interact with the database and present the required client information in the report page. -->
