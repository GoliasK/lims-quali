<?php
require_once 'conectorS.php';

// Get the current year using the date function
$ano = date('Y');

// Assuming that the form has been submitted and the data is available in the $_POST superglobal array
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amostra = $_POST['amostra'];
    $COD_CLIENTE = $_POST['COD_CLIENTE']; // COD_Cliente no banco de dado cliente
    $prioridade = $_POST['prioridade'];
    $tecnico_responsavel = $_POST['tecnico_responsavel'];

    // Query SQL para inserir os dados na tabela solda
    $sql = "INSERT INTO solda (Ano, COD_CLIENTE, amostra, TecnicoResponsavel)
            VALUES ('$ano', '$COD_CLIENTE', '$amostra', '$tecnico_responsavel')";

    if (mysqli_query($conn, $sql)) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    echo "Form data not received.";
}

mysqli_close($conn);
?>
