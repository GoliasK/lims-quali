<?php
// Inclua o arquivo de conexão com o banco de dados
require_once '../config.php';
$conn = connectToDatabase('material');

// Adiciona verificação de erro na conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Consulta SQL para obter o máximo CODM de forma mais confiável
$query_max_codm = "SELECT MAX(CODM) as max_codm FROM especificacao";
$result = $conn->query($query_max_codm);

// Adiciona verificação de erro na consulta
if (!$result) {
    // Se a consulta falhar, exibe uma mensagem de erro clara.
    // Isso provavelmente significa que a tabela 'especificacao' não foi criada no novo banco de dados.
    die("Erro na consulta ao banco de dados: " . $conn->error . ". Verifique se a tabela 'especificacao' existe no banco de dados 'material'.");
}

$row = $result->fetch_assoc();
// Define o CODM base como 0 se a tabela estiver vazia
$latest_codm = $row['max_codm'] ?? 0; 

// Calcula o novo ID e versão
$versao = $latest_codm + 1;
$Id = $latest_codm + 1;
 
function substituir_php_por_hifen($string) {
    return empty($string) ? '-' : $string;
}
$amostra = substituir_php_por_hifen($_POST['amostra']);
$fornecedor = $_POST['fornecedor'];
$C_min =  substituir_php_por_hifen($_POST['C_min']);
$Mn_min =  substituir_php_por_hifen($_POST['Mn_min']);
$P_min =  substituir_php_por_hifen($_POST['P_min']);
$S_min =  substituir_php_por_hifen($_POST['S_min']);
$Si_min =  substituir_php_por_hifen($_POST['Si_min']);
$Cr_min =  substituir_php_por_hifen($_POST['Cr_min']);
$Ni_min =  substituir_php_por_hifen($_POST['Ni_min']);
$Mo_min =  substituir_php_por_hifen($_POST['Mo_min']);
$Cu_min =  substituir_php_por_hifen($_POST['Cu_min']);
$N_min =  substituir_php_por_hifen($_POST['N_min']);
$Al_min =  substituir_php_por_hifen($_POST['Al_min']);
$V_min =  substituir_php_por_hifen($_POST['V_min']);
$W_min =  substituir_php_por_hifen($_POST['W_min']);
$C_max =  substituir_php_por_hifen($_POST['C_max']);
$Mn_max =  substituir_php_por_hifen($_POST['Mn_max']);
$P_max =  substituir_php_por_hifen($_POST['P_max']);
$S_max =  substituir_php_por_hifen($_POST['S_max']);
$Si_max =  substituir_php_por_hifen($_POST['Si_max']);
$Cr_max =  substituir_php_por_hifen($_POST['Cr_max']);
$Ni_max =  substituir_php_por_hifen($_POST['Ni_max']);
$Mo_max =  substituir_php_por_hifen($_POST['Mo_max']);
$Cu_max =  substituir_php_por_hifen($_POST['Cu_max']);
$N_max =  substituir_php_por_hifen($_POST['N_max']);
$Al_max =  substituir_php_por_hifen($_POST['Al_max']);
$V_max =  substituir_php_por_hifen($_POST['V_max']);
$W_max =  substituir_php_por_hifen($_POST['W_max']);
$Co_min =  substituir_php_por_hifen($_POST['Co_min']);
$Ti_min =  substituir_php_por_hifen($_POST['Ti_min']);
$Pb_min =  substituir_php_por_hifen($_POST['Pb_min']);
$B_min =  substituir_php_por_hifen($_POST['B_min']);
$Ca_min =  substituir_php_por_hifen($_POST['Ca_min']);
$Mg_min =  substituir_php_por_hifen($_POST['Mg_min']);
$Ce_min =  substituir_php_por_hifen($_POST['Ce_min']);
$Zr_min =  substituir_php_por_hifen($_POST['Zr_min']);
$Ta_min =  substituir_php_por_hifen($_POST['Ta_min']);
$Sn_min =  substituir_php_por_hifen($_POST['Sn_min']);
$Co_max =  substituir_php_por_hifen($_POST['Co_max']);
$Ti_max =  substituir_php_por_hifen($_POST['Ti_max']);
$Pb_max =  substituir_php_por_hifen($_POST['Pb_max']);
$B_max =  substituir_php_por_hifen($_POST['B_max']);
$Ca_max =  substituir_php_por_hifen($_POST['Ca_max']);
$Mg_max =  substituir_php_por_hifen($_POST['Mg_max']);
$Ce_max =  substituir_php_por_hifen($_POST['Ce_max']);
$Zr_max =  substituir_php_por_hifen($_POST['Zr_max']);
$Ta_max =  substituir_php_por_hifen($_POST['Ta_max']);
$Sn_max =  substituir_php_por_hifen($_POST['Sn_max']);
$Limite_Resistencia_min = substituir_php_por_hifen($_POST['Limite_Resistencia_min']);
$Limite_Escoamento_min = substituir_php_por_hifen($_POST['Limite_Escoamento_min']);
$Alongamento_min = substituir_php_por_hifen($_POST['Alongamento_min']);
$Reducao_Area_min = substituir_php_por_hifen($_POST['Reducao_Area_min']);
$Limite_Resistencia_max = substituir_php_por_hifen($_POST['Limite_Resistencia_max']);
$Limite_Escoamento_max =substituir_php_por_hifen( $_POST['Limite_Escoamento_max']);
$Alongamento_max = substituir_php_por_hifen($_POST['Alongamento_max']);
$Reducao_Area_max = substituir_php_por_hifen($_POST['Reducao_Area_max']);
$Dureza_Brinell_min = substituir_php_por_hifen($_POST['Dureza_Brinell_min']);
$Dureza_Rockwell_C_min = substituir_php_por_hifen($_POST['Dureza_Rockwell_C_min']);
$Dureza_Rockwell_A_min = substituir_php_por_hifen($_POST['Dureza_Rockwell_A_min']);
$Dureza_Vickers_min = substituir_php_por_hifen($_POST['Dureza_Vickers_min']);
$Dureza_Brinell_max = substituir_php_por_hifen($_POST['Dureza_Brinell_max']);
$Dureza_Rockwell_C_max = substituir_php_por_hifen($_POST['Dureza_Rockwell_C_max']);
$Dureza_Rockwell_A_max = substituir_php_por_hifen($_POST['Dureza_Rockwell_A_max']);
$Dureza_Vickers_max = substituir_php_por_hifen($_POST['Dureza_Vickers_max']);
$Dureza_BrinellN_min = substituir_php_por_hifen($_POST['Dureza_BrinellN_min']);
$Dureza_RockwellN_C_min = substituir_php_por_hifen($_POST['Dureza_RockwellN_C_min']);
$Dureza_RockwellN_A_min = substituir_php_por_hifen($_POST['Dureza_RockwellN_A_min']);
$Dureza_VickersN_min = substituir_php_por_hifen($_POST['Dureza_VickersN_min']);
$Dureza_BrinellN_max = substituir_php_por_hifen($_POST['Dureza_BrinellN_max']);
$Dureza_RockwellN_C_max = substituir_php_por_hifen($_POST['Dureza_RockwellN_C_max']);
$Dureza_RockwellN_A_max = substituir_php_por_hifen($_POST['Dureza_RockwellN_A_max']);
$Dureza_VickersN_max = substituir_php_por_hifen($_POST['Dureza_VickersN_max']);
$Dureza_BrinellS_min = substituir_php_por_hifen($_POST['Dureza_BrinellS_min']);
$Dureza_RockwellS_C_min = substituir_php_por_hifen($_POST['Dureza_RockwellS_C_min']);
$Dureza_RockwellS_A_min = substituir_php_por_hifen($_POST['Dureza_RockwellS_A_min']);
$Dureza_VickersS_min = substituir_php_por_hifen($_POST['Dureza_VickersS_min']);
$Dureza_BrinellS_max = substituir_php_por_hifen($_POST['Dureza_BrinellS_max']);
$Dureza_RockwellS_C_max = substituir_php_por_hifen($_POST['Dureza_RockwellS_C_max']);
$Dureza_RockwellS_A_max = substituir_php_por_hifen($_POST['Dureza_RockwellS_A_max']);
$Dureza_VickersS_max = substituir_php_por_hifen($_POST['Dureza_VickersS_max']);
$Impacto_Charpy_min = substituir_php_por_hifen($_POST['Impacto_Charpy_min']);
$Impacto_Charpy_max =substituir_php_por_hifen( $_POST['Impacto_Charpy_max']);
$Camada_Endurecida_min = substituir_php_por_hifen($_POST['Camada_Endurecida_min']);
$Camada_Endurecida_max = substituir_php_por_hifen($_POST['Camada_Endurecida_max']);


// Prepare a declaração SQL para inserir os dados no banco de dados
$campos = "amostra, CODM, versao, fornecedor, C_min, Mn_min, P_min, S_min, Si_min, Cr_min, Ni_min, Mo_min, Cu_min, N_min, Al_min, V_min, W_min, C_max, Mn_max, P_max, S_max, Si_max, Cr_max, Ni_max, Mo_max, Cu_max, N_max, Al_max, V_max, W_max, Co_min, Ti_min, Pb_min, B_min, Ca_min, Mg_min, Ce_min, Zr_min, Ta_min, Sn_min, Co_max, Ti_max, Pb_max, B_max, Ca_max, Mg_max, Ce_max, Zr_max, Ta_max, Sn_max, Limite_Resistencia_min, Limite_Escoamento_min, Alongamento_min, Reducao_Area_min, Limite_Resistencia_max, Limite_Escoamento_max, Alongamento_max, Reducao_Area_max, Dureza_Brinell_min, Dureza_Rockwell_C_min, Dureza_Rockwell_A_min, Dureza_Vickers_min, Dureza_Brinell_max, Dureza_Rockwell_C_max, Dureza_Rockwell_A_max, Dureza_Vickers_max, Dureza_BrinellN_min, Dureza_RockwellN_C_min, Dureza_RockwellN_A_min, Dureza_VickersN_min, Dureza_BrinellN_max, Dureza_RockwellN_C_max, Dureza_RockwellN_A_max, Dureza_VickersN_max, Dureza_BrinellS_min, Dureza_RockwellS_C_min, Dureza_RockwellS_A_min, Dureza_VickersS_min, Dureza_BrinellS_max, Dureza_RockwellS_C_max, Dureza_RockwellS_A_max, Dureza_VickersS_max, Impacto_Charpy_min, Impacto_Charpy_max, Camada_Endurecida_min, Camada_Endurecida_max";
// Montando os placeholders para a instrução preparada
$placeholders = rtrim(str_repeat('?, ', substr_count($campos, ',') + 1), ', ');

// Preparando a instrução SQL
$stmt = $conn->prepare("INSERT INTO especificacao ($campos) VALUES ($placeholders)");

// Defina os tipos de parâmetros: s para string, i para integer, d para double
$types = 'siis' . str_repeat('s', 82);
// Vincule os parâmetros à declaração preparada
$stmt->bind_param($types, 
    $amostra, $Id, $versao, $fornecedor, $C_min, $Mn_min, $P_min, $S_min, $Si_min, $Cr_min, $Ni_min, $Mo_min, $Cu_min, $N_min, $Al_min, $V_min, $W_min, $C_max, $Mn_max, $P_max, $S_max, $Si_max, $Cr_max, $Ni_max, $Mo_max, $Cu_max, $N_max, $Al_max, $V_max, $W_max, $Co_min, $Ti_min, $Pb_min, $B_min, $Ca_min, $Mg_min, $Ce_min, $Zr_min, $Ta_min, $Sn_min, $Co_max, $Ti_max, $Pb_max, $B_max, $Ca_max, $Mg_max, $Ce_max, $Zr_max, $Ta_max, $Sn_max, $Limite_Resistencia_min, $Limite_Escoamento_min, $Alongamento_min, $Reducao_Area_min, $Limite_Resistencia_max, $Limite_Escoamento_max, $Alongamento_max, $Reducao_Area_max, $Dureza_Brinell_min, $Dureza_Rockwell_C_min, $Dureza_Rockwell_A_min, $Dureza_Vickers_min, $Dureza_Brinell_max, $Dureza_Rockwell_C_max, $Dureza_Rockwell_A_max, $Dureza_Vickers_max, $Dureza_BrinellN_min, $Dureza_RockwellN_C_min, $Dureza_RockwellN_A_min, $Dureza_VickersN_min, $Dureza_BrinellN_max, $Dureza_RockwellN_C_max, $Dureza_RockwellN_A_max, $Dureza_VickersN_max, $Dureza_BrinellS_min, $Dureza_RockwellS_C_min, $Dureza_RockwellS_A_min, $Dureza_VickersS_min, $Dureza_BrinellS_max, $Dureza_RockwellS_C_max, $Dureza_RockwellS_A_max, $Dureza_VickersS_max, $Impacto_Charpy_min, $Impacto_Charpy_max, $Camada_Endurecida_min, $Camada_Endurecida_max);

// Execute a declaração preparada
if ($stmt->execute()) {
    header("Location: ../cadastro_material.html?status=success");
} else {
    header("Location: ../cadastro_material.html?status=error");
}

// Feche a declaração preparada
$stmt->close();

$conn->close();

// Redirecione o usuário de volta para o formulário

exit();

?>
