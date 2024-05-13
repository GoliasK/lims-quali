<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php

session_start();

// Add this block to validate and sanitize the input
$requiredFields = ['os', 'amostra', 'material', 'cliente', 'cliente_id'];
foreach ($requiredFields as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        echo "Error: Required field '$field' is missing.";
        exit();
    }
}

$data = [
    'analise_falhas' => null,
    'analise_macrografica' => null,
    'macrografia_ASMED1' => null,
    'macrografica_ASME_IX' => null,
    'analise_metalografica' => null,
    'analise_quimica' => null,
    'camada_endurecida' => null,
    'impacto_charpy' => null,
    'ensaio_achatamento' => null,
    'ensaio_achatamento_reverso' => null,
    'ensaio_corrosao_G36' => null,
    'ensaio_corrosão_G48' => null,
    'ensaio_desgaste' => null,
    'ensaio_dobramento_face_raiz_AWSD1' => null,
    'ensaio_dobramento_face_raiz_ASME' => null,
    'ensaio_dobramento_lateral_ASME' => null,
    'ensaio_dobramento_lateral_AWSD1' => null,
    'ensaio_durezaHRC' => null,
    'ensaio_durezaHB' => null,
    'ensaio_durezaHV' => null,
    'ensaio_dureza_N133_HV' => null,
    'ensaio_expansao' => null,
    'ensaio_flangamento' => null,
    'ensaio_nick_breack' => null,
    'ensaio_tracao' => null,
    'ensaio_tracao_solda_AWSD1' => null,
    'ensaio_tracao_solda_ASME_IX' => null,
    'teste_de_fratura_ASME_IX' => null,
    'teste_fratura_AWS1' => null,
    'tratamento_térmico_CPS' => null,
    'medicao_camada_endurecimento' => null,
    'qualificação' => null,
    'especificacao' => null,
    'Ano' => date('Y'),
    'RQS' => 'RQS',
    'EPS' => "EPS",
    'tecnico_responsavel' => null,
    'prioridade' => 0, // Valor padrão para prioridade
    'mes'  => date('m'),
    'data_entrada' =>  date('Y-m-d'), // Data de entrada padrão
    'data_prevista' => null, // Será definido posteriormente com base na prioridade
    'data_saida' => null // Data de saída padrão
];

$allowedFields = [
    'os', 'amostra', 'material', 'cliente', 'cliente_id', 'analise_falhas',
    'analise_macrografica', 'macrografia_ASMED1', 'macrografica_ASME_IX',
    'analise_metalografica', 'analise_quimica', 'camada_endurecida',
    'impacto_charpy', 'ensaio_achatamento', 'ensaio_achatamento_reverso',
    'ensaio_corrosao_G36', 'ensaio_corrosão_G48', 'ensaio_desgaste',
    'ensaio_dobramento_face_raiz_AWSD1', 'ensaio_dobramento_face_raiz_ASME',
    'ensaio_dobramento_lateral_ASME', 'ensaio_dobramento_lateral_AWSD1',
    'ensaio_durezaHRC', 'ensaio_durezaHB', 'ensaio_durezaHV', 'ensaio_dureza_N133_HV',
    'ensaio_expansao', 'ensaio_flangamento', 'ensaio_nick_breack',
    'ensaio_tracao', 'ensaio_tracao_solda_AWSD1',
    'ensaio_tracao_solda_ASME_IX', 'teste_de_fratura_ASME_IX',
    'teste_fratura_AWS1', 'tratamento_térmico_CPS',
    'medicao_camada_endurecimento', 'qualificação',
    'especificacao', 'tecnico_responsavel', 'prioridade','mes', 'data_entrada', 'data_prevista', 'data_saida'
];


$versao = isset($_POST['versao']) ? ($_POST['versao'] + 0.01) : ($_POST['versao'] + 0.01);

// Preenche o array $data com os valores dos campos permitidos
foreach ($_POST as $key => $value) {
    if (in_array($key, $allowedFields)) {
        $data[$key] = trim($value);
    }
}

require_once "conectorS.php";

// Prepare and bind parameters
$stmt = $conn->prepare("INSERT INTO amostra ( versao, id, cliente, amostra, material, cliente_id, 
    analise_falhas, analise_macrografica, macrografia_ASMED1, macrografica_ASME_IX, 
    analise_metalografica, analise_quimica, camada_endurecida, impacto_charpy, 
    ensaio_achatamento, ensaio_achatamento_reverso, ensaio_corrosao_G36, ensaio_corrosão_G48, 
    ensaio_desgaste, ensaio_dobramento_face_raiz_AWSD1, ensaio_dobramento_face_raiz_ASME, 
    ensaio_dobramento_lateral_ASME, ensaio_dobramento_lateral_AWSD1, ensaio_durezaHRC, 
    ensaio_durezaHB, ensaio_durezaHV, ensaio_dureza_N133_HV, ensaio_expansao, 
    ensaio_flangamento, ensaio_nick_breack, ensaio_tracao, ensaio_tracao_solda_AWSD1, 
    ensaio_tracao_solda_ASME_IX, teste_de_fratura_ASME_IX, teste_fratura_AWS1, 
    tratamento_térmico_CPS, medicao_camada_endurecimento, qualificação, 
    especificacao, prioridade, tecnico_responsavel, mes, data_entrada, data_prevista, data_saida) 
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)" );

// Debug: Verifica se a preparação da declaração foi bem-sucedida
if ($stmt === false) {
    die("Error in preparing the statement: " . $conn->error);
}




// Bind parameters
$stmt->bind_param(
    "disssiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiisssss",
    $versao, $data['os'],$data['cliente'], $data['amostra'], $data['material'], $data['cliente_id'],
    $data['analise_falhas'], $data['analise_macrografica'], $data['macrografia_ASMED1'], $data['macrografica_ASME_IX'],
    $data['analise_metalografica'], $data['analise_quimica'], $data['camada_endurecida'], $data['impacto_charpy'],
    $data['ensaio_achatamento'], $data['ensaio_achatamento_reverso'], $data['ensaio_corrosao_G36'], $data['ensaio_corrosão_G48'],
    $data['ensaio_desgaste'], $data['ensaio_dobramento_face_raiz_AWSD1'], $data['ensaio_dobramento_face_raiz_ASME'],
    $data['ensaio_dobramento_lateral_ASME'], $data['ensaio_dobramento_lateral_AWSD1'], $data['ensaio_durezaHRC'],
    $data['ensaio_durezaHB'], $data['ensaio_durezaHV'], $data['ensaio_dureza_N133_HV'], $data['ensaio_expansao'],
    $data['ensaio_flangamento'], $data['ensaio_nick_breack'], $data['ensaio_tracao'], $data['ensaio_tracao_solda_AWSD1'],
    $data['ensaio_tracao_solda_ASME_IX'], $data['teste_de_fratura_ASME_IX'], $data['teste_fratura_AWS1'],
    $data['tratamento_térmico_CPS'], $data['medicao_camada_endurecimento'], $data['qualificação'],
    $data['especificacao'], $data['prioridade'], $data['tecnico_responsavel'], $data['mes'], $data['data_entrada'] , $data['data_prevista'],$data['data_saida']
);
$result = $stmt->execute();

// Debug: Verifica se a execução da declaração foi bem-sucedida
if ($result === false) {
    die("Error in executing the statement: " . $stmt->error);
}


$query_numero_relatorio ="SELECT id FROM amostra ORDER BY id DESC LIMIT 1;";
$result = $conn->query($query_numero_relatorio);
$row = $result->fetch_assoc();
$sequencia = $row['id'];


if (!empty($data['qualificação']) || !empty($data['especificacao'])) {
    // Se ambos tiverem valor
    if (!empty($data['qualificação']) && !empty($data['especificacao'])) {
        $sql = "INSERT INTO solda (versao,Ano, Cod, Sequencia, RQS, EPS, IdentificacaoCupom,Cliente, TecnicoResponsavel)
            VALUES (?,?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siiisssss",$versao, $data['Ano'], $data['cliente_id'], $data['os'], $data['RQS'], $data['EPS'], $data['amostra'],$data['cliente'], $data['tecnico_responsavel']);
        $stmt->execute();
    } elseif (!empty($data['especificacao'])) { // Se apenas especificacao_procedimento tiver valor                
        $sql = "INSERT INTO solda (versao, Ano, Cod, Sequencia, EPS, IdentificacaoCupom,Cliente, TecnicoResponsavel)
            VALUES (?,?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siiissss",$versao, $data['Ano'], $data['cliente_id'], $data['os'], $data['EPS'],  $data['amostra'],$data['cliente'], $data['tecnico_responsavel']);
        $stmt->execute();
    } elseif (!empty($data['qualificação'])) { // Se apenas qualificacao_soldador tiver valor
        $sql = "INSERT INTO solda (versao,Ano, Cod, Sequencia, RQS, IdentificacaoCupom,Cliente, TecnicoResponsavel)
            VALUES (?,?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siiissss",$versao, $data['Ano'], $data['cliente_id'], $data['os'], $data['RQS'],  $data['amostra'],$data['cliente'], $data['tecnico_responsavel']);
        $stmt->execute();
    } else {
        echo "não foi ";
    }
}
$servername = "localhost";
$username = "root";
$password = "";
$database = "relatorios";
$port = 3306;
$ronn = new mysqli($servername, $username, $password, $database);





function registrar($tabela, $data, $versao, $ronn) {
    // Verifica se há dados para inserir na tabela
    if (!empty($data)) {
        // Lista de colunas disponíveis na tabela
        $colunas = array('id_cod', 'COD', 'versao', 'id', $tabela, 'estadoSQL');
        // Lista de valores a serem inseridos
        $valores = array($data['cliente_id'], $data['cliente'], $versao, $data['os'], $data[$tabela], '1'); // Assumindo que o estadoSQL seja '1' inicialmente
        // Monta a consulta SQL dinamicamente
        $sql = "INSERT INTO $tabela (";
        $sql .= implode(", ", $colunas);
        $sql .= ") VALUES (";
        $sql .= rtrim(str_repeat("?, ", count($colunas)), ", ");
        $sql .= ")";
        // Prepara a consulta SQL
        $stmt = $ronn->prepare($sql);
        // Verifica se a preparação da consulta foi bem-sucedida
        if ($stmt) {
            // Liga os parâmetros da consulta
            $tipos = str_repeat("s", count($colunas)); // Supondo que todos os valores sejam strings
            $stmt->bind_param($tipos, ...$valores);
            // Executa a consulta
            $stmt->execute();
            // Verifica se a inserção foi bem-sucedida
            if ($stmt->affected_rows > 0) {
                echo "Inserção em $tabela realizada com sucesso." . "<br>";
            } else {
                echo "Não foi realizada a inserção em $tabela.";
            }
        } else {
            echo "Erro ao preparar a consulta.";
        }
    } else {
        echo "Não há dados para inserir em $tabela.";
    }
}


// Exemplo de chamada da função para inserir dados em "analise_metalografica"
registrar('analise_falhas', $data, $versao, $ronn);


// Execute the statement
registrar('analise_macrografica', $data,$versao, $ronn);
registrar('analise_metalografica', $data,$versao, $ronn);
registrar('analise_quimica', $data,$versao, $ronn);
registrar('camada_endurecida', $data, $versao, $ronn);

registrar('ensaio_achatamento', $data,$versao, $ronn);
registrar('ensaio_achatamento_reverso', $data,$versao, $ronn);
registrar('ensaio_corrosao_G36', $data,$versao, $ronn);
registrar('ensaio_corrosão_G48', $data, $versao, $ronn);

registrar('ensaio_desgaste', $data,$versao, $ronn);
registrar('ensaio_dobramento_face_raiz_ASME', $data,$versao, $ronn);
registrar('ensaio_dobramento_face_raiz_AWSD1', $data,$versao, $ronn);
registrar('ensaio_dobramento_lateral_ASME', $data, $versao, $ronn);

registrar('ensaio_dobramento_lateral_AWSD1', $data,$versao, $ronn);
registrar('ensaio_durezaHB', $data,$versao, $ronn);
registrar('ensaio_durezaHRC', $data,$versao, $ronn);
registrar('ensaio_durezaHV', $data, $versao, $ronn);

registrar('ensaio_dureza_N133_HV', $data,$versao, $ronn);
registrar('ensaio_expansao', $data,$versao, $ronn);
registrar('ensaio_flangamento', $data,$versao, $ronn);
registrar('ensaio_nick_breack', $data, $versao, $ronn);

registrar('ensaio_tracao', $data,$versao, $ronn);
registrar('ensaio_tracao_solda_ASME_IX', $data,$versao, $ronn);
registrar('ensaio_tracao_solda_AWSD1', $data,$versao, $ronn);
registrar('especificacao', $data, $versao, $ronn);

registrar('impacto_charpy', $data,$versao, $ronn);
registrar('macrografia_ASMED1', $data,$versao, $ronn);
registrar('macrografica_ASME_IX', $data,$versao, $ronn);
registrar('medicao_camada_endurecimento', $data, $versao, $ronn);

registrar('qualificação', $data,$versao, $ronn);
registrar('teste_de_fratura_ASME_IX', $data,$versao, $ronn);
registrar('teste_fratura_AWS1', $data,$versao, $ronn);
registrar('tratamento_térmico_CPS', $data, $versao, $ronn);


header("Location: index.html");
?>