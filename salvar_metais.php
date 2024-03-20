<?php
// Conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "material";

// Criar a conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Obter os dados da requisição AJAX
$linha = $_POST['linha'];
$campo = $_POST['campo'];
$novoValor = $_POST['novoValor'];

// Nomes das colunas da tabela
$columnNames = [ 'amostra', 'fornecefor',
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
if ($campo < 0 || $campo >= count($columnNames)) {
    die("Campo inválido.");
}

// Atualizar o banco de dados
$sql = "UPDATE especificacao SET " . $columnNames[$campo] . " = ? WHERE amostra = ?";
$stmt = $conn->prepare($sql);

// Handle prepare error
if (!$stmt) {
    die("Erro de preparação: " . $conn->error);
}

// Obter o valor da amostra da primeira célula na linha
$amostra = $_POST['amostra'];

// Bind parameters
$stmt->bind_param("si", $novoValor, $amostra);

// Handle bind_param error
if (!$stmt->bind_param("si", $novoValor, $amostra)) {
    die("Erro de bind_param: " . $stmt->error);
}

// Execute query
if ($stmt->execute() === true) {
    echo "Novos valores salvos com sucesso";
} else {
    echo "Erro: " . $sql . "<br>" . $conn->error;
}

// Fechar a declaração preparada e a conexão
$stmt->close();
$conn->close();
?>