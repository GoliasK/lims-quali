<?php
// Inclua o arquivo de conexão com o banco de dados
require_once 'ConectorM.php';


// Obtenha os dados do formulário
$amostra = $_POST['amostra'];
$fornecedor = $_POST['fornecedor'];
$C_min = $_POST['C_min'];
$Mn_min = $_POST['Mn_min'];
$P_min = $_POST['P_min'];
$S_min = $_POST['S_min'];
$Si_min = $_POST['Si_min'];
$Cr_min = $_POST['Cr_min'];
$Ni_min = $_POST['Ni_min'];
$Mo_min = $_POST['Mo_min'];
$Cu_min = $_POST['Cu_min'];
$N_min = $_POST['N_min'];
$Al_min = $_POST['Al_min'];
$V_min = $_POST['V_min'];
$W_min = $_POST['W_min'];
$C_max = $_POST['C_max'];
$Mn_max = $_POST['Mn_max'];
$P_max = $_POST['P_max'];
$S_max = $_POST['S_max'];
$Si_max = $_POST['Si_max'];
$Cr_max = $_POST['Cr_max'];
$Ni_max = $_POST['Ni_max'];
$Mo_max = $_POST['Mo_max'];
$Cu_max = $_POST['Cu_max'];
$N_max = $_POST['N_max'];
$Al_max = $_POST['Al_max'];
$V_max = $_POST['V_max'];
$W_max = $_POST['W_max'];
$Co_min = $_POST['Co_min'];
$Ti_min = $_POST['Ti_min'];
$Pb_min = $_POST['Pb_min'];
$B_min = $_POST['B_min'];
$Ca_min = $_POST['Ca_min'];
$Mg_min = $_POST['Mg_min'];
$Ce_min = $_POST['Ce_min'];
$Zr_min = $_POST['Zr_min'];
$Ta_min = $_POST['Ta_min'];
$Sn_min = $_POST['Sn_min'];
$Co_max = $_POST['Co_max'];
$Ti_max = $_POST['Ti_max'];
$Pb_max = $_POST['Pb_max'];
$B_max = $_POST['B_max'];
$Mg_max = $_POST['Mg_max'];
$Ce_max = $_POST['Ce_max'];
$Zr_max = $_POST['Zr_max'];
$Ta_max = $_POST['Ta_max'];
$Sn_max = $_POST['Sn_max'];
$Limite_Resistencia_min = $_POST['Limite_Resistencia_min'];
$Limite_Escoamento_min = $_POST['Limite_Escoamento_min'];
$Alongamento_min = $_POST['Alongamento_min'];
$Reducao_Area_min = $_POST['Reducao_Area_min'];
$Limite_Resistencia_max = $_POST['Limite_Resistencia_max'];
$Limite_Escoamento_max = $_POST['Limite_Escoamento_max'];
$Alongamento_max = $_POST['Alongamento_max'];
$Reducao_Area_max = $_POST['Reducao_Area_max'];
$Dureza_Brinell_min = $_POST['Dureza_Brinell_min'];
$Dureza_Rockwell_C_min = $_POST['Dureza_Rockwell_C_min'];
$Dureza_Rockwell_A_min = $_POST['Dureza_Rockwell_A_min'];
$Dureza_Vickers_min = $_POST['Dureza_Vickers_min'];
$Dureza_Brinell_max = $_POST['Dureza_Brinell_max'];
$Dureza_Rockwell_C_max = $_POST['Dureza_Rockwell_C_max'];
$Dureza_Rockwell_A_max = $_POST['Dureza_Rockwell_A_max'];
$Dureza_Vickers_max = $_POST['Dureza_Vickers_max'];
$Dureza_BrinellN_min = $_POST['Dureza_BrinellN_min'];
$Dureza_RockwellN_C_min = $_POST['Dureza_RockwellN_C_min'];
$Dureza_RockwellN_A_min = $_POST['Dureza_RockwellN_A_min'];
$Dureza_VickersN_min = $_POST['Dureza_VickersN_min'];
$Dureza_BrinellN_max = $_POST['Dureza_BrinellN_max'];
$Dureza_RockwellN_C_max = $_POST['Dureza_RockwellN_C_max'];
$Dureza_RockwellN_A_max = $_POST['Dureza_RockwellN_A_max'];
$Dureza_VickersN_max = $_POST['Dureza_VickersN_max'];
$Dureza_BrinellS_min = $_POST['Dureza_BrinellS_min'];
$Dureza_RockwellS_C_min = $_POST['Dureza_RockwellS_C_min'];
$Dureza_RockwellS_A_min = $_POST['Dureza_RockwellS_A_min'];
$Dureza_VickersS_min = $_POST['Dureza_VickersS_min'];
$Dureza_BrinellS_max = $_POST['Dureza_BrinellS_max'];
$Dureza_RockwellS_C_max = $_POST['Dureza_RockwellS_C_max'];
$Dureza_RockwellS_A_max = $_POST['Dureza_RockwellS_A_max'];
$Dureza_VickersS_max = $_POST['Dureza_VickersS_max'];
$Impacto_Charpy_min = $_POST['Impacto_Charpy_min'];
$Impacto_Charpy_max = $_POST['Impacto_Charpy_max'];
$Camada_Endurecida_min = $_POST['Camada_Endurecida_min'];
$Camada_Endurecida_max = $_POST['Camada_Endurecida_max'];

// Prepare a declaração SQL para inserir os dados no banco de dados
$campos = "amostra, fornecedor, C_min, Mn_min, P_min, S_min, Si_min, Cr_min, Ni_min, Mo_min, Cu_min, N_min, Al_min, V_min, W_min, C_max, Mn_max, P_max, S_max, Si_max, Cr_max, Ni_max, Mo_max, Cu_max, N_max, Al_max, V_max, W_max, Co_min, Ti_min, Pb_min, B_min, Ca_min, Mg_min, Ce_min, Zr_min, Ta_min, Sn_min, Co_max, Ti_max, Pb_max, B_max, Mg_max, Ce_max, Zr_max, Ta_max, Sn_max, Limite_Resistencia_min, Limite_Escoamento_min, Alongamento_min, Reducao_Area_min, Limite_Resistencia_max, Limite_Escoamento_max, Alongamento_max, Reducao_Area_max, Dureza_Brinell_min, Dureza_Rockwell_C_min, Dureza_Rockwell_A_min, Dureza_Vickers_min, Dureza_Brinell_max, Dureza_Rockwell_C_max, Dureza_Rockwell_A_max, Dureza_Vickers_max, Dureza_BrinellN_min, Dureza_RockwellN_C_min, Dureza_RockwellN_A_min, Dureza_VickersN_min, Dureza_BrinellN_max, Dureza_RockwellN_C_max, Dureza_RockwellN_A_max, Dureza_VickersN_max, Dureza_BrinellS_min, Dureza_RockwellS_C_min, Dureza_RockwellS_A_min, Dureza_VickersS_min, Dureza_BrinellS_max, Dureza_RockwellS_C_max, Dureza_RockwellS_A_max, Dureza_VickersS_max, Impacto_Charpy_min, Impacto_Charpy_max, Camada_Endurecida_min, Camada_Endurecida_max";

// Montando os placeholders para a instrução preparada
$placeholders = implode(', ', array_fill(0, count(explode(', ', $campos)), '?'));

// Recupera os dados enviados via POST
$dados = json_decode(file_get_contents('php://input'), true);

// Aqui você pode processar e armazenar os dados no banco de dados
// Exemplo simples: inserção dos dados em um banco de dados MySQL usando PDO
try {
    $pdo = new PDO('mysql:host=localhost;dbname=material', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Exemplo de inserção dos dados em uma tabela chamada 'dados_editaveis'
    $stmt = $pdo->prepare('INSERT INTO especificacao (id, valor) VALUES (:id, :valor)');
    foreach ($dados as $id => $valor) {
        $stmt->execute(['id' => $id, 'valor' => $valor]);
    }

    echo 'Dados salvos com sucesso!';
} catch (PDOException $e) {
    echo 'Erro ao salvar os dados no banco de dados: ' . $e->getMessage();
}

// // Preparando a instrução SQL
// $stmt = $conn->prepare("INSERT INTO especificacao ($campos) VALUES ($placeholders)");

// // Vincule os parâmetros à declaração preparada
// $stmt->bind_param("sssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss", 
//     $amostra, $fornecedor, $C_min, $Mn_min, $P_min, $S_min, $Si_min, $Cr_min, $Ni_min, $Mo_min, $Cu_min, $N_min, $Al_min, $V_min, $W_min, $C_max, $Mn_max, $P_max, $S_max, $Si_max, $Cr_max, $Ni_max, $Mo_max, $Cu_max, $N_max, $Al_max, $V_max, $W_max, $Co_min, $Ti_min, $Pb_min, $B_min, $Ca_min, $Mg_min, $Ce_min, $Zr_min, $Ta_min, $Sn_min, $Co_max, $Ti_max, $Pb_max, $B_max, $Mg_max, $Ce_max, $Zr_max, $Ta_max, $Sn_max, $Limite_Resistencia_min, $Limite_Escoamento_min, $Alongamento_min, $Reducao_Area_min, $Limite_Resistencia_max, $Limite_Escoamento_max, $Alongamento_max, $Reducao_Area_max, $Dureza_Brinell_min, $Dureza_Rockwell_C_min, $Dureza_Rockwell_A_min, $Dureza_Vickers_min, $Dureza_Brinell_max, $Dureza_Rockwell_C_max, $Dureza_Rockwell_A_max, $Dureza_Vickers_max, $Dureza_BrinellN_min, $Dureza_RockwellN_C_min, $Dureza_RockwellN_A_min, $Dureza_VickersN_min, $Dureza_BrinellN_max, $Dureza_RockwellN_C_max, $Dureza_RockwellN_A_max, $Dureza_VickersN_max, $Dureza_BrinellS_min, $Dureza_RockwellS_C_min, $Dureza_RockwellS_A_min, $Dureza_VickersS_min, $Dureza_BrinellS_max, $Dureza_RockwellS_C_max, $Dureza_RockwellS_A_max, $Dureza_VickersS_max, $Impacto_Charpy_min, $Impacto_Charpy_max, $Camada_Endurecida_min, $Camada_Endurecida_max);

// // Execute a declaração preparada
// $stmt->execute();

// // Feche a declaração preparada e a conexão
// $stmt->close();
// $conn->close();

// // Redirecione o usuário de volta para o formulário
// header("Location: cadastro_material.html");
// exit();
?>
