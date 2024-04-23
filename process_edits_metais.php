<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php

session_start();

// Add this block to validate and sanitize the input
$requiredFields = ['CODM', 'amostra', 'fornecedor','versao'];
foreach ($requiredFields as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        echo "Error: Required field '$field' is missing.";
        exit();
    }
}

$data = [

        'amostra' => null,
        'fornecedor' => null,
        'C_min' => null,
        'Mn_min' => null,
        'P_min' => null,
        'S_min' => null,
        'Si_min' => null,
        'Cr_min' => null,
        'Ni_min' => null,
        'Mo_min' => null,
        'Cu_min' => null,
        'N_min' => null,
        'Al_min' => null,
        'V_min' => null,
        'W_min' => null,
        'C_max' => null,
        'Mn_max' => null,
        'P_max' => null,
        'S_max' => null,
        'Si_max' => null,
        'Cr_max' => null,
        'Ni_max' => null,
        'Mo_max' => null,
        'Cu_max' => null,
        'N_max' => null,
        'Al_max' => null,
        'V_max' => null,
        'W_max' => null,
        'Co_min' => null,
        'Ti_min' => null,
        'Pb_min' => null,
        'B_min' => null,
        'Ca_min' => null,
        'Mg_min' => null,
        'Ce_min' => null,
        'Zr_min' => null,
        'Ta_min' => null,
        'Sn_min' => null,
        'Co_max' => null,
        'Ti_max' => null,
        'Pb_max' => null,
        'B_max' => null,
        'Ca_max' => null,
        'Mg_max' => null,
        'Ce_max' => null,
        'Zr_max' => null,
        'Ta_max' => null,
        'Sn_max' => null,
        'Limite_Resistencia_min' => null,
        'Limite_Escoamento_min' => null,
        'Alongamento_min' => null,
        'Reducao_Area_min' => null,
        'Limite_Resistencia_max' => null,
        'Limite_Escoamento_max' => null,
        'Alongamento_max' => null,
        'Reducao_Area_max' => null,
        'Dureza_Brinell_min' => null,
        'Dureza_Rockwell_C_min' => null,
        'Dureza_Rockwell_A_min' => null,
        'Dureza_Vickers_min' => null,
        'Dureza_Brinell_max' => null,
        'Dureza_Rockwell_C_max' => null,
        'Dureza_Rockwell_A_max' => null,
        'Dureza_Vickers_max' => null,
        'Dureza_BrinellN_min' => null,
        'Dureza_RockwellN_C_min' => null,
        'Dureza_RockwellN_A_min' => null,
        'Dureza_VickersN_min' => null,
        'Dureza_BrinellN_max' => null,
        'Dureza_RockwellN_C_max' => null,
        'Dureza_RockwellN_A_max' => null,
        'Dureza_VickersN_max' => null,
        'Dureza_BrinellS_min' => null,
        'Dureza_RockwellS_C_min' => null,
        'Dureza_RockwellS_A_min' => null,
        'Dureza_VickersS_min' => null,
        'Dureza_BrinellS_max' => null,
        'Dureza_RockwellS_C_max' => null,
        'Dureza_RockwellS_A_max' => null,
        'Dureza_VickersS_max' => null,
        'Impacto_Charpy_min' => null,
        'Impacto_Charpy_max' => null,
        'Camada_Endurecida_min' => null,
        'Camada_Endurecida_max' => null    
   
];

$allowedFields = [
    'amostra', 'CODM','versao', 'fornecedor', 'C_min', 'Mn_min', 'P_min', 'S_min', 'Si_min',
    'Cr_min', 'Ni_min', 'Mo_min', 'Cu_min', 'N_min', 'Al_min', 'V_min',
    'W_min', 'C_max', 'Mn_max', 'P_max', 'S_max', 'Si_max', 'Cr_max', 
    'Ni_max', 'Mo_max', 'Cu_max', 'N_max', 'Al_max', 'V_max', 'W_max',
    'Co_min', 'Ti_min', 'Pb_min', 'B_min', 'Ca_min', 'Mg_min', 'Ce_min',
    'Zr_min', 'Ta_min', 'Sn_min', 'Co_max', 'Ti_max', 'Pb_max', 'B_max',
    'Ca_max', 'Mg_max', 'Ce_max', 'Zr_max', 'Ta_max', 'Sn_max',
    'Limite_Resistencia_min', 'Limite_Escoamento_min', 'Alongamento_min',
    'Reducao_Area_min', 'Limite_Resistencia_max', 'Limite_Escoamento_max',
    'Alongamento_max', 'Reducao_Area_max', 'Dureza_Brinell_min',
    'Dureza_Rockwell_C_min', 'Dureza_Rockwell_A_min', 'Dureza_Vickers_min',
    'Dureza_Brinell_max', 'Dureza_Rockwell_C_max', 'Dureza_Rockwell_A_max',
    'Dureza_Vickers_max', 'Dureza_BrinellN_min', 'Dureza_RockwellN_C_min',
    'Dureza_RockwellN_A_min', 'Dureza_VickersN_min', 'Dureza_BrinellN_max',
    'Dureza_RockwellN_C_max', 'Dureza_RockwellN_A_max', 'Dureza_VickersN_max', 
    'Dureza_BrinellS_min', 'Dureza_RockwellS_C_min', 'Dureza_RockwellS_A_min',
    'Dureza_VickersS_min', 'Dureza_BrinellS_max', 'Dureza_RockwellS_C_max',
    'Dureza_RockwellS_A_max', 'Dureza_VickersS_max', 'Impacto_Charpy_min',
    'Impacto_Charpy_max', 'Camada_Endurecida_min', 'Camada_Endurecida_max'

];




$versao = isset($_POST['versao']) ? ($_POST['versao'] + 0.01) : ($_POST['versao'] + 0.01);

// Preenche o array $data com os valores dos campos permitidos
foreach ($_POST as $key => $value) {
    if (in_array($key, $allowedFields)) {
        $data[$key] = trim($value);

        }
}

require_once "conectorM.php";

// Prepare and bind parameters
$stmt = $conn->prepare(
    "   INSERT INTO especificacao (
        amostra,versao, CODM, fornecedor,
        C_min, Mn_min, P_min, S_min, Si_min, Cr_min, Ni_min, Mo_min, Cu_min, N_min, Al_min, V_min, W_min,
        C_max, Mn_max, P_max, S_max, Si_max, Cr_max, Ni_max, Mo_max, Cu_max, N_max, Al_max, V_max, W_max,
        Co_min, Ti_min, Pb_min, B_min, Ca_min, Mg_min, Ce_min, Zr_min, Ta_min, Sn_min,
        Co_max, Ti_max, Pb_max, B_max, Ca_max, Mg_max, Ce_max, Zr_max, Ta_max, Sn_max,
        Limite_Resistencia_min, Limite_Escoamento_min, Alongamento_min, Reducao_Area_min,
        Limite_Resistencia_max, Limite_Escoamento_max, Alongamento_max, Reducao_Area_max,
        Dureza_Brinell_min, Dureza_Rockwell_C_min, Dureza_Rockwell_A_min, Dureza_Vickers_min,
        Dureza_Brinell_max, Dureza_Rockwell_C_max, Dureza_Rockwell_A_max, Dureza_Vickers_max,
        Dureza_BrinellN_min, Dureza_RockwellN_C_min, Dureza_RockwellN_A_min, Dureza_VickersN_min,
        Dureza_BrinellN_max, Dureza_RockwellN_C_max, Dureza_RockwellN_A_max, Dureza_VickersN_max,
        Dureza_BrinellS_min, Dureza_RockwellS_C_min, Dureza_RockwellS_A_min, Dureza_VickersS_min,
        Dureza_BrinellS_max, Dureza_RockwellS_C_max, Dureza_RockwellS_A_max, Dureza_VickersS_max,
        Impacto_Charpy_min, Impacto_Charpy_max, Camada_Endurecida_min, Camada_Endurecida_max
    )   
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
 if ($stmt ===true){
    echo " inserte teoricamente deu certo";
 }
// Debug: Verifica se a preparação da declaração foi bem-sucedida
if ($stmt === false) {
    die("Error in preparing the statement: " . $conn->error);
}




// Bind parameters

    $stmt->bind_param(
        str_repeat("s", 86),
        $data['amostra'], $versao, $data['CODM'], $data['fornecedor'],
        $data['C_min'], $data['Mn_min'], $data['P_min'], $data['S_min'], $data['Si_min'], $data['Cr_min'], $data['Ni_min'],
        $data['Mo_min'], $data['Cu_min'], $data['N_min'], $data['Al_min'], $data['V_min'], $data['W_min'], $data['C_max'],
        $data['Mn_max'], $data['P_max'], $data['S_max'], $data['Si_max'], $data['Cr_max'], $data['Ni_max'], $data['Mo_max'],
        $data['Cu_max'], $data['N_max'], $data['Al_max'], $data['V_max'], $data['W_max'], $data['Co_min'], $data['Ti_min'],
        $data['Pb_min'], $data['B_min'], $data['Ca_min'], $data['Mg_min'], $data['Ce_min'], $data['Zr_min'], $data['Ta_min'],
        $data['Sn_min'], $data['Co_max'], $data['Ti_max'], $data['Pb_max'], $data['B_max'], $data['Ca_max'], $data['Mg_max'],
        $data['Ce_max'], $data['Zr_max'], $data['Ta_max'], $data['Sn_max'], $data['Limite_Resistencia_min'],
        $data['Limite_Escoamento_min'], $data['Alongamento_min'], $data['Reducao_Area_min'], $data['Limite_Resistencia_max'],
        $data['Limite_Escoamento_max'], $data['Alongamento_max'], $data['Reducao_Area_max'], $data['Dureza_Brinell_min'],
        $data['Dureza_Rockwell_C_min'], $data['Dureza_Rockwell_A_min'], $data['Dureza_Vickers_min'], $data['Dureza_Brinell_max'],
        $data['Dureza_Rockwell_C_max'], $data['Dureza_Rockwell_A_max'], $data['Dureza_Vickers_max'], $data['Dureza_BrinellN_min'],
        $data['Dureza_RockwellN_C_min'], $data['Dureza_RockwellN_A_min'], $data['Dureza_VickersN_min'], $data['Dureza_BrinellN_max'],
        $data['Dureza_RockwellN_C_max'], $data['Dureza_RockwellN_A_max'], $data['Dureza_VickersN_max'], $data['Dureza_BrinellS_min'],
        $data['Dureza_RockwellS_C_min'], $data['Dureza_RockwellS_A_min'], $data['Dureza_VickersS_min'], $data['Dureza_BrinellS_max'],
        $data['Dureza_RockwellS_C_max'], $data['Dureza_RockwellS_A_max'], $data['Dureza_VickersS_max'], $data['Impacto_Charpy_min'],
        $data['Impacto_Charpy_max'], $data['Camada_Endurecida_min'], $data['Camada_Endurecida_max']
    );
    
// Execute the statement
$result = $stmt->execute();
if( $result===true){
    echo "bind deu certo ";
}
// Debug: Verifica se a execução da declaração foi bem-sucedida
if ($result === false) {
    die("Error in executing the statement: " . $stmt->error);
}




exit();

$stmt->close();
$conn->close();
?>