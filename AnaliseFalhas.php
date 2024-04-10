<?php
$ordem_servico = $_GET['ordem_servico'];
// Establish a connection to the database
try {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "cadastro";
    $port = 3306;
    
    // Crie a conexão com o banco de dados
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: ". $e->getMessage();
}

// Prepare and bind
$stmt = $conn->prepare($sql = "SELECT COD_CLIENTE FROM analise_falhas WHERE id = $ordem_servico ORDER BY versao DESC LIMIT 1");
$result =  $conn;


 $result->prepare("SELECT * FROM analise_falhas WHERE versao=?");
$result->bindParam(1, $_GET['id']);

// Execute the prepared statement
if ($result->execute()) {
    $row = $result->fetch();

$stmt->bindParam('id', $id);
echo $stmt;

// Set parameters
$id = $_GET['ordem_servico'];                                                                                                         


echo $id;
// Execute query
$stmt->execute();
echo $id;
// Check if record exists
if ($stmt->rowCount() > 0) {
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $estadoSql = $row['estadoSql'];
    $COD = $row['COD'];
    $COD_CLIENTE = $row['COD_CLIENTE'];
    $analise_falhas = $row['analise_falhas'];
    $conclusao = $row['conclusao'];
    $comentarios = $row['comentarios'];

    // Present the required client information in the report page
    echo "<h1>Client Information</h1>";
    echo "<p><strong>Client Name:</strong> ". $COD. "</p>";
    echo "<p><strong>Client Code:</strong> ". $COD_CLIENTE. "</p>";
    echo "<p><strong>Number of Tests:</strong> ". $analise_falhas. "</p>";
    echo "<p><strong>Conclusion:</strong> ". $conclusao. "</p>";
    echo "<p><strong>Comments:</strong> ". $comentarios. "</p>";
} else {
    echo "No records found.";
}

$conn = null;
}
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
