<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php
session_start();

// Add this block to validate and sanitize the input
$requiredFields = ['os', 'amostra', 'material', 'cliente', 'COD_CLIENTE'];
foreach ($requiredFields as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        echo "Error: Required field '$field' is missing.";
        exit();
    }
}

$data = [];
$allowedFields = [
    'os', 'amostra', 'material', 'cliente', 'COD_CLIENTE', 'analise_falhas',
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
    'especificacao', 'tecnico_responsavel', 'prioridade', 'data_entrada', 'data_prevista'
];

// Define os valores padrão para prioridade, data de entrada e data prevista
$prioridade = isset($_POST['prioridade']) ? $_POST['prioridade'] : 0;
$data_entrada = isset($_POST['data_entrada']) ? $_POST['data_entrada'] : date('Y-m-d');
$data_prevista = isset($_POST['data_prevista']) ? $_POST['data_prevista'] : date('Y-m-d');

$versao = isset($_POST['versao']) ? ($_POST['versao'] + 0.01) : ($_POST['versao'] + 0.01);

// Preenche o array $data com os valores dos campos permitidos
foreach ($_POST as $key => $value) {
    if (in_array($key, $allowedFields)) {
        $data[$key] = trim($value);
    }
}

require_once "conectorS.php";

// Calcula a data prevista com base na prioridade
$tempo_finalizacao = null;
if ($prioridade == 0) {
    $tempo_finalizacao = date('Y-m-d H:i:s', strtotime('+8 hours'));
} elseif ($prioridade == 1) {
    $tempo_finalizacao = date('Y-m-d H:i:s', strtotime('+24 hours'));
} elseif ($prioridade == 2) {
    $tempo_finalizacao = date('Y-m-d H:i:s', strtotime('+48 hours'));
} elseif ($prioridade == 3) {
    $tempo_finalizacao = date('Y-m-d H:i:s', strtotime('+72 hours'));
}
$data['data_prevista'] = $tempo_finalizacao;
$data['data_entrada'] = date('Y-m-d');

// Prepare and bind parameters
$stmt = $conn->prepare("INSERT INTO amostra ( versao, id, cliente, amostra, material, COD_CLIENTE, 
    analise_falhas, analise_macrografica, macrografia_ASMED1, macrografica_ASME_IX, 
    analise_metalografica, analise_quimica, camada_endurecida, impacto_charpy, 
    ensaio_achatamento, ensaio_achatamento_reverso, ensaio_corrosao_G36, ensaio_corrosão_G48, 
    ensaio_desgaste, ensaio_dobramento_face_raiz_AWSD1, ensaio_dobramento_face_raiz_ASME, 
    ensaio_dobramento_lateral_ASME, ensaio_dobramento_lateral_AWSD1, ensaio_durezaHRC, 
    ensaio_durezaHB, ensaio_durezaHV, ensaio_dureza_N133_HV, ensaio_expansao, 
    ensaio_flangamento, ensaio_nick_breack, ensaio_tracao, ensaio_tracao_solda_AWSD1, 
    ensaio_tracao_solda_ASME_IX, teste_de_fratura_ASME_IX, teste_fratura_AWS1, 
    tratamento_térmico_CPS, medicao_camada_endurecimento, qualificação, 
    especificacao, prioridade, tecnico_responsavel, mes, data_entrada, data_prevista) 
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)" );

// Debug: Verifica se a preparação da declaração foi bem-sucedida
if ($stmt === false) {
    die("Error in preparing the statement: " . $conn->error);
}
$data['mes'] = date('m');

// Bind parameters
$stmt->bind_param(
    "disssiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiisiii",
    $versao, $data['os'],$data['cliente'], $data['amostra'], $data['material'], $data['COD_CLIENTE'],
    $data['analise_falhas'], $data['analise_macrografica'], $data['macrografia_ASMED1'], $data['macrografica_ASME_IX'],
    $data['analise_metalografica'], $data['analise_quimica'], $data['camada_endurecida'], $data['impacto_charpy'],
    $data['ensaio_achatamento'], $data['ensaio_achatamento_reverso'], $data['ensaio_corrosao_G36'], $data['ensaio_corrosão_G48'],
    $data['ensaio_desgaste'], $data['ensaio_dobramento_face_raiz_AWSD1'], $data['ensaio_dobramento_face_raiz_ASME'],
    $data['ensaio_dobramento_lateral_ASME'], $data['ensaio_dobramento_lateral_AWSD1'], $data['ensaio_durezaHRC'],
    $data['ensaio_durezaHB'], $data['ensaio_durezaHV'], $data['ensaio_dureza_N133_HV'], $data['ensaio_expansao'],
    $data['ensaio_flangamento'], $data['ensaio_nick_breack'], $data['ensaio_tracao'], $data['ensaio_tracao_solda_AWSD1'],
    $data['ensaio_tracao_solda_ASME_IX'], $data['teste_de_fratura_ASME_IX'], $data['teste_fratura_AWS1'],
    $data['tratamento_térmico_CPS'], $data['medicao_camada_endurecimento'], $data['qualificação'],
    $data['especificacao'], $prioridade, $data['tecnico_responsavel'], $data['mes'], $data_entrada, $data_prevista
);

// Execute the statement
$result = $stmt->execute();

// Debug: Verifica se a execução da declaração foi bem-sucedida
if ($result === false) {
    die("Error in executing the statement: " . $stmt->error);
}

// Debug: Mostra uma mensagem de sucesso se a inserção for bem-sucedida
echo "Record inserted successfully.";

$stmt->close();
$conn->close();
?>
