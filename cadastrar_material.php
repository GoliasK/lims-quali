<?php
// Inclua o arquivo de conexão com o banco de dados
require_once 'ConectorM.php';

// Obtenha os dados do formulário
$amostra = $_POST['amostra'];
$fornecedor = $_POST['fornecedor'];
$C_min = $_POST['C_min'];
$C_max = $_POST['C_max'];
$Mn_min = $_POST['Mn_min'];
$Mn_max = $_POST['Mn_max'];
$P_min = $_POST['P_min'];
$P_max = $_POST['P_max'];
$S_min = $_POST['S_min'];
$S_max = $_POST['S_max'];
$Si_min = $_POST['Si_min'];
$Si_max = $_POST['Si_max'];
$Cr_min = $_POST['Cr_min'];
$Cr_max = $_POST['Cr_max'];
$Ni_min = $_POST['Ni_min'];
$Ni_max = $_POST['Ni_max'];
$Mo_min = $_POST['Mo_min'];
$Mo_max = $_POST['Mo_max'];
$Cu_min = $_POST['Cu_min'];
$Cu_max = $_POST['Cu_max'];
$N_min = $_POST['N_min'];
$N_max = $_POST['N_max'];
$Al_min = $_POST['Al_min'];
$Al_max = $_POST['Al_max'];
$V_min = $_POST['V_min'];
$V_max = $_POST['V_max'];
$W_min = $_POST['W_min'];
$W_max = $_POST['W_max'];
$Limite_Resistencia_min = $_POST['Limite_Resistencia_min'];
$Limite_Resistencia_max = $_POST['Limite_Resistencia_max'];
$Limite_Escoamento_min = $_POST['Limite_Escoamento_min'];
$Limite_Escoamento_max = $_POST['Limite_Escoamento_max'];
$Alongamento_min = $_POST['Alongamento_min'];
$Alongamento_max = $_POST['Alongamento_max'];
$Reducao_Area_min = $_POST['Reducao_Area_min'];
$Reducao_Area_max = $_POST['Reducao_Area_max'];
$Dureza_Brinell_min = $_POST['Dureza_Brinell_min'];
$Dureza_Brinell_max = $_POST['Dureza_Brinell_max'];
$Dureza_Rockwell_C_min = $_POST['Dureza_Rockwell_C_min'];
$Dureza_Rockwell_C_max = $_POST['Dureza_Rockwell_C_max'];
$Dureza_Rockwell_A_min = $_POST['Dureza_Rockwell_A_min'];
$Dureza_Rockwell_A_max = $_POST['Dureza_Rockwell_A_max'];
$Dureza_Vickers_min = $_POST['Dureza_Vickers_min'];
$Dureza_Vickers_max = $_POST['Dureza_Vickers_max'];
$Impacto_Charpy_min = $_POST['Impacto_Charpy_min'];
$Impacto_Charpy_max = $_POST['Impacto_Charpy_max'];
$Camada_Endurecida_min = $_POST['Camada_Endurecida_min'];
$Camada_Endurecida_max = $_POST['Camada_Endurecida_max'];

// Prepare a declaração SQL para inserir os dados no banco de dados
$stmt = $conn->prepare("INSERT INTO tabela_quimica (amostra, fornecedor, C_min, C_max, Mn_min, Mn_max, P_min, P_max, S_min, S_max, Si_min, Si_max, Cr_min, Cr_max, Ni_min, Ni_max, Mo_min, Mo_max, Cu_min, Cu_max, N_min, N_max, Al_min, Al_max, V_min, V_max, W_min, W_max, Limite_Resistencia_min, Limite_Resistencia_max, Limite_Escoamento_min, Limite_Escoamento_max, Alongamento_min, Alongamento_max, Reducao_Area_min, Reducao_Area_max, Dureza_Brinell_min, Dureza_Brinell_max, Dureza_Rockwell_C_min, Dureza_Rockwell_C_max, Dureza_Rockwell_A_min, Dureza_Rockwell_A_max, Dureza_Vickers_min, Dureza_Vickers_max, Impacto_Charpy_min, Impacto_Charpy_max, Camada_Endurecida_min, Camada_Endurecida_max) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

// Vincule os parâmetros à declaração preparada
$stmt->bind_param("ssssssssssssssssssssssssssssssssssssssssssssssssssssssssssssss", $amostra, $fornecedor, $C_min, $C_max, $Mn_min, $Mn_max, $P_min, $P_max, $S_min, $S_max, $Si_min, $Si_max, $Cr_min, $Cr_max, $Ni_min, $Ni_max, $Mo_min, $Mo_max, $Cu_min, $Cu_max, $N_min, $N_max, $Al_min, $Al_max, $V_min, $V_max, $W_min, $W_max, $Limite_Resistencia_min, $Limite_Resistencia_max, $Limite_Escoamento_min, $Limite_Escoamento_max, $Alongamento_min, $Alongamento_max, $Reducao_Area_min, $Reducao_Area_max, $Dureza_Brinell_min, $Dureza_Brinell_max, $Dureza_Rockwell_C_min, $Dureza_Rockwell_C_max, $Dureza_Rockwell_A_min, $Dureza_Rockwell_A_max, $Dureza_Vickers_min, $Dureza_Vickers_max, $Impacto_Charpy_min, $Impacto_Charpy_max, $Camada_Endurecida_min, $Camada_Endurecida_max);

// Execute a declaração preparada
$stmt->execute();

// Feche a declaração preparada e a conexão
$stmt->close();
$conn->close();

// Redirecione o usuário de volta para o formulário
header("Location: cadastro_material.html");
exit();
?>
