<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php
// Inclui o arquivo de conexão
require_once 'ConectorM.php';

// Função para limpar os dados de entrada
function limparDado($dado) {
    global $mysqli;
    return $mysqli->real_escape_string($dado);
}

// Verifica se foi feita uma requisição POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpa e guarda os dados recebidos do formulário
    $C_min = limparDado($_POST['C_min']);
    $C_max = limparDado($_POST['C_max']);
    $Mn_min = limparDado($_POST['Mn_min']);
    $Mn_max = limparDado($_POST['Mn_max']);
    $P_min = limparDado($_POST['P_min']);
    $P_max = limparDado($_POST['P_max']);
    $S_min = limparDado($_POST['S_min']);
    $S_max = limparDado($_POST['S_max']);
    $Si_min = limparDado($_POST['Si_min']);
    $Si_max = limparDado($_POST['Si_max']);
    $Cr_min = limparDado($_POST['Cr_min']);
    $Cr_max = limparDado($_POST['Cr_max']);
    $Ni_min = limparDado($_POST['Ni_min']);
    $Ni_max = limparDado($_POST['Ni_max']);
    $Mo_min = limparDado($_POST['Mo_min']);
    $Mo_max = limparDado($_POST['Mo_max']);
    $Cu_min = limparDado($_POST['Cu_min']);
    $Cu_max = limparDado($_POST['Cu_max']);
    $N_min = limparDado($_POST['N_min']);
    $N_max = limparDado($_POST['N_max']);
    $Al_min = limparDado($_POST['Al_min']);
    $Al_max = limparDado($_POST['Al_max']);
    $V_min = limparDado($_POST['V_min']);
    $V_max = limparDado($_POST['V_max']);
    $W_min = limparDado($_POST['W_min']);
    $W_max = limparDado($_POST['W_max']);
    $Limite_Resistencia_min = limparDado($_POST['Limite_Resistencia_min']);
    $Limite_Resistencia_max = limparDado($_POST['Limite_Resistencia_max']);
    $Limite_Escoamento_min = limparDado($_POST['Limite_Escoamento_min']);
    $Limite_Escoamento_max = limparDado($_POST['Limite_Escoamento_max']);
    $Alongamento_min = limparDado($_POST['Alongamento_min']);
    $Alongamento_max = limparDado($_POST['Alongamento_max']);
    $Reducao_Area_min = limparDado($_POST['Reducao_Area_min']);
    $Reducao_Area_max = limparDado($_POST['Reducao_Area_max']);
    $Dureza_Brinell_min = limparDado($_POST['Dureza_Brinell_min']);
    $Dureza_Brinell_max = limparDado($_POST['Dureza_Brinell_max']);
    $Dureza_Rockwell_C_min = limparDado($_POST['Dureza_Rockwell_C_min']);
    $Dureza_Rockwell_C_max = limparDado($_POST['Dureza_Rockwell_C_max']);
    $Dureza_Rockwell_A_min = limparDado($_POST['Dureza_Rockwell_A_min']);
    $Dureza_Rockwell_A_max = limparDado($_POST['Dureza_Rockwell_A_max']);
    $Dureza_Vickers_min = limparDado($_POST['Dureza_Vickers_min']);
    $Dureza_Vickers_max = limparDado($_POST['Dureza_Vickers_max']);
    $Impacto_Charpy_min = limparDado($_POST['Impacto_Charpy_min']);
    $Impacto_Charpy_max = limparDado($_POST['Impacto_Charpy_max']);
    $Camada_Endurecida_min = limparDado($_POST['Camada_Endurecida_min']);
    $Camada_Endurecida_max = limparDado($_POST['Camada_Endurecida_max']);

    // Query para inserir os dados na tabela do banco de dados
    $query = "INSERT INTO tabela_analise_quimica (
        C_min, C_max, Mn_min, Mn_max, P_min, P_max, S_min, S_max, Si_min, Si_max, Cr_min, Cr_max, Ni_min, Ni_max,
        Mo_min, Mo_max, Cu_min, Cu_max, N_min, N_max, Al_min, Al_max, V_min, V_max, W_min, W_max, Limite_Resistencia_min,
        Limite_Resistencia_max, Limite_Escoamento_min, Limite_Escoamento_max, Alongamento_min, Alongamento_max, Reducao_Area_min,
        Reducao_Area_max, Dureza_Brinell_min, Dureza_Brinell_max, Dureza_Rockwell_C_min, Dureza_Rockwell_C_max, Dureza_Rockwell_A_min,
        Dureza_Rockwell_A_max, Dureza_Vickers_min, Dureza_Vickers_max, Impacto_Charpy_min, Impacto_Charpy_max, Camada_Endurecida_min,
        Camada_Endurecida_max
    ) VALUES (
        '$C_min', '$C_max', '$Mn_min', '$Mn_max', '$P_min', '$P_max', '$S_min', '$S_max', '$Si_min', '$Si_max', '$Cr_min', '$Cr_max',
        '$Ni_min', '$Ni_max', '$Mo_min', '$Mo_max', '$Cu_min', '$Cu_max', '$N_min', '$N_max', '$Al_min', '$Al_max', '$V_min', '$V_max',
        '$W_min', '$W_max', '$Limite_Resistencia_min', '$Limite_Resistencia_max', '$Limite_Escoamento_min', '$Limite_Escoamento_max',
        '$Alongamento_min', '$Alongamento_max', '$Reducao_Area_min', '$Reducao_Area_max', '$Dureza_Brinell_min', '$Dureza_Brinell_max',
        '$Dureza_Rockwell_C_min', '$Dureza_Rockwell_C_max', '$Dureza_Rockwell_A_min', '$Dureza_Rockwell_A_max', '$Dureza_Vickers_min',
        '$Dureza_Vickers_max', '$Impacto_Charpy_min', '$Impacto_Charpy_max', '$Camada_Endurecida_min', '$Camada_Endurecida_max'
    )";
    
    // Executa a query
    if ($mysqli->query($query)) {
        echo "Dados salvos com sucesso!";
    } else {
        echo "Erro ao salvar os dados: " . $mysqli->error;
    }
}
?>

