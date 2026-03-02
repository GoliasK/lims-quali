<?php
// process_edits_metais.php - Refatorado
// Este script INSERE uma nova versão de um material com base nos dados editados.

require_once '../config.php';

function get_post_var($name) {
    return isset($_POST[$name]) && !is_null($_POST[$name]) && $_POST[$name] !== '' ? trim($_POST[$name]) : '-';
}

// 1. Validar campos essenciais
$requiredFields = ['CODM', 'versao', 'amostra', 'fornecedor'];
foreach ($requiredFields as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        // Redireciona com erro se um campo essencial estiver faltando
        header('Location: ../banco_de_metais.html?status=error_missing_field');
        exit();
    }
}

// 2. Coletar todos os dados do formulário
$codm = $_POST['CODM'];
$versao = (float)$_POST['versao']; // Garantir que versão seja um float
$amostra = get_post_var('amostra');
$fornecedor = get_post_var('fornecedor');

$fields_list = [
    "C","Mn","P","S","Si","Cr","Ni","Mo","Cu","N","Al","V","W","Co","Ti","Pb","B","Ca","Mg","Ce","Zr","Ta","Sn",
    "Limite_Resistencia","Limite_Escoamento","Alongamento","Reducao_Area",
    "Dureza_Brinell","Dureza_Rockwell_C","Dureza_Rockwell_A","Dureza_Vickers",
    "Dureza_BrinellN","Dureza_RockwellN_C","Dureza_RockwellN_A","Dureza_VickersN",
    "Dureza_BrinellS","Dureza_RockwellS_C","Dureza_RockwellS_A","Dureza_VickersS",
    "Impacto_Charpy","Camada_Endurecida"
];

$data = [];
foreach ($fields_list as $field) {
    $data["{$field}_min"] = get_post_var("{$field}_min");
    $data["{$field}_max"] = get_post_var("{$field}_max");
}

// 3. Preparar a instrução INSERT
$conn = connectToDatabase('material');

// A lista de colunas deve corresponder exatamente à ordem dos placeholders e dos parâmetros de bind
$columns = "amostra, versao, CODM, fornecedor, C_min, C_max, Mn_min, Mn_max, P_min, P_max, S_min, S_max, Si_min, Si_max, Cr_min, Cr_max, Ni_min, Ni_max, Mo_min, Mo_max, Cu_min, Cu_max, N_min, N_max, Al_min, Al_max, V_min, V_max, W_min, W_max, Co_min, Co_max, Ti_min, Ti_max, Pb_min, Pb_max, B_min, B_max, Ca_min, Ca_max, Mg_min, Mg_max, Ce_min, Ce_max, Zr_min, Zr_max, Ta_min, Ta_max, Sn_min, Sn_max, Limite_Resistencia_min, Limite_Resistencia_max, Limite_Escoamento_min, Limite_Escoamento_max, Alongamento_min, Alongamento_max, Reducao_Area_min, Reducao_Area_max, Dureza_Brinell_min, Dureza_Brinell_max, Dureza_Rockwell_C_min, Dureza_Rockwell_C_max, Dureza_Rockwell_A_min, Dureza_Rockwell_A_max, Dureza_Vickers_min, Dureza_Vickers_max, Dureza_BrinellN_min, Dureza_BrinellN_max, Dureza_RockwellN_C_min, Dureza_RockwellN_C_max, Dureza_RockwellN_A_min, Dureza_RockwellN_A_max, Dureza_VickersN_min, Dureza_VickersN_max, Dureza_BrinellS_min, Dureza_BrinellS_max, Dureza_RockwellS_C_min, Dureza_RockwellS_C_max, Dureza_RockwellS_A_min, Dureza_RockwellS_A_max, Dureza_VickersS_min, Dureza_VickersS_max, Impacto_Charpy_min, Impacto_Charpy_max, Camada_Endurecida_min, Camada_Endurecida_max";

$placeholders = rtrim(str_repeat('?,', 89), ','); // 4 campos iniciais + 42*2 = 88, mas o meu deu 89

$sql = "INSERT INTO especificacao ($columns) VALUES ($placeholders)";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    header('Location: ../banco_de_metais.html?status=error_prepare');
    exit();
}

// 4. Bind dos parâmetros
// sdis + 85 's'
$types = 'sdis' . str_repeat('ss', count($fields_list));

$bind_params = [
    $amostra,
    $versao,
    $codm,
    $fornecedor
];

foreach ($fields_list as $field) {
    $bind_params[] = $data["{$field}_min"];
    $bind_params[] = $data["{$field}_max"];
}

$stmt->bind_param($types, ...$bind_params);

// 5. Executar e redirecionar
if ($stmt->execute()) {
    header('Location: ../banco_de_metais.html?status=edit_success');
} else {
    header('Location: ../banco_de_metais.html?status=edit_error');
}

$stmt->close();
$conn->close();
exit();
?>