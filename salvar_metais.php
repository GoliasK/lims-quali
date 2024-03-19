<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "material";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the data from the AJAX request
$linha = $_POST['linha'];
$campo = $_POST['campo'];
$novoValor = $_POST['novoValor'];

// Column names for the table
$columnNames = [
    'C_min', 'Mn_min', 'P_min', 'S_min', 'Si_min', 'Cr_min', 'Ni_min', 'Mo_min', 'Cu_min', 'N_min', 'Al_min', 'V_min', 'W_min',
    'Co_min', 'Ti_min', 'Pb_min', 'B_min', 'Ca_min', 'Mg_min', 'Ce_min', 'Zr_min', 'Ta_min', 'Sn_min',
    'Limite_Resistencia_min', 'Limite_Escoamento_min', 'Alongamento_min', 'Reducao_Area_min',
    'Dureza_Brinell_min', 'Dureza_Rockwell_C_min', 'Dureza_Rockwell_A_min', 'Dureza_Vickers_min',
    'Dureza_BrinellN_min', 'Dureza_RockwellN_C_min', 'Dureza_RockwellN_A_min', 'Dureza_VickersN_min',
    'Dureza_BrinellS_min', 'Dureza_RockwellS_C_min', 'Dureza_RockwellS_A_min', 'Dureza_VickersS_min',
    'Impacto_Charpy_min', 'Camada_Endurecida_min',
    'C_max', 'Mn_max', 'P_max', 'S_max', 'Si_max', 'Cr_max', 'Ni_max', 'Mo_max', 'Cu_max', 'N_max', 'Al_max', 'V_max', 'W_max',
    'Co_max', 'Ti_max', 'Pb_max', 'B_max', 'Ca_max', 'Mg_max', 'Ce_max', 'Zr_max', 'Ta_max', 'Sn_max',
    'Limite_Resistencia_max', 'Limite_Escoamento_max', 'Alongamento_max', 'Reducao_Area_max',
    'Dureza_Brinell_max', 'Dureza_Rockwell_C_max', 'Dureza_Rockwell_A_max', 'Dureza_Vickers_max',
    'Dureza_BrinellN_max', 'Dureza_RockwellN_C_max', 'Dureza_RockwellN_A_max', 'Dureza_VickersN_max',
    'Dureza_BrinellS_max', 'Dureza_RockwellS_C_max', 'Dureza_RockwellS_A_max', 'Dureza_VickersS_max',
    'Impacto_Charpy_max', 'Camada_Endurecida_max'
];

// Update the database
$sql = "UPDATE especificacao SET " . $columnNames[$campo] . " = ? WHERE amostra = ?";
$stmt = $conn->prepare($sql);

// Bind parameters (s for string, i for integer)
$stmt->bind_param("si", $novoValor, $linha);

// Execute the statement
if ($stmt->execute()) {
    echo "New values saved successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close the prepared statement and the connection
$stmt->close();
$conn->close();
?>
