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
    especificacao, prioridade, tecnico_responsavel, mes, data_entrada, data_prevista, data_saida) 
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)" );

// Debug: Verifica se a preparação da declaração foi bem-sucedida
if ($stmt === false) {
    die("Error in preparing the statement: " . $conn->error);
}




// Bind parameters
$stmt->bind_param(
    "disssiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiiisssss",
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
    $data['especificacao'], $data['prioridade'], $data['tecnico_responsavel'], $data['mes'], $data['data_entrada'] , $data['data_prevista'],$data['data_saida']
);

// Execute the statement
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
        $stmt->bind_param("siiisssss",$versao, $data['Ano'], $data['COD_CLIENTE'], $data['os'], $data['RQS'], $data['EPS'], $data['amostra'],$data['cliente'], $data['tecnico_responsavel']);
        $stmt->execute();
    } elseif (!empty($data['especificacao'])) { // Se apenas especificacao_procedimento tiver valor                
        $sql = "INSERT INTO solda (versao, Ano, Cod, Sequencia, EPS, IdentificacaoCupom,Cliente, TecnicoResponsavel)
            VALUES (?,?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siiissss",$versao, $data['Ano'], $data['COD_CLIENTE'], $data['os'], $data['EPS'],  $data['amostra'],$data['cliente'], $data['tecnico_responsavel']);
        $stmt->execute();
    } elseif (!empty($data['qualificação'])) { // Se apenas qualificacao_soldador tiver valor
        $sql = "INSERT INTO solda (versao,Ano, Cod, Sequencia, RQS, IdentificacaoCupom,Cliente, TecnicoResponsavel)
            VALUES (?,?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("siiissss",$versao, $data['Ano'], $data['COD_CLIENTE'], $data['os'], $data['RQS'],  $data['amostra'],$data['cliente'], $data['tecnico_responsavel']);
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

// Verifica se a conexão foi estabelecida com sucesso
if ($ronn->connect_error) {
    die("Falha na conexão com o banco de dados: " . $ronn->connect_error);
}

// Consulta para obter os tipos de teste disponíveis na tabela 'amostra'
$sql = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'amostra' AND COLUMN_NAME NOT IN ('id', 'Versão', 'cliente', 'Amostra', 'material', 'prioridade', 'COD_CLIENTE', 'Técnico Responsável', 'tecnico_responsavel', 'data_saida', 'MES', 'Data de Entrada', 'Data prevista', 'Data real de saida', 'data_entrada', 'data_prevista')";
// Executa a consulta
$result = $ronn->query($sql);

// Verifica se a consulta foi bem-sucedida
if (!$result) {
    die("Erro ao executar a consulta: " . $ronn->error);
}

// Loop através das colunas da tabela 'amostra' para determinar os tipos de teste
while ($row = $result->fetch_assoc()) {
    // ok está funcionando 1 por 1
    $tipoTeste = $row['COLUMN_NAME'];
    
    echo "Tipo de teste: $tipoTeste<br>";
    $sqlValor = " SELECT $tipoTeste WHERE versao = '$versao'";
    $resultado = $conn->query($sqlValor);
    echo $sqlValor;
    
    // Consulta para obter o valor do tipo de teste na versão atual
    $sqlTeste = "SELECT $tipoTeste FROM $tipoTeste WHERE versao = '$versao'";
    $resultTeste = $ronn->query($sqlTeste);
 
    // Verifica se a consulta foi bem-sucedida
    if (!$resultTeste) {
        die("Erro ao executar a consulta: " . $ronn->error);
    }

    // Verifica se há registros retornados na consulta
    if ($resultTeste > 0) {
        $rowTeste = $resultTeste->fetch_assoc();
        $valorTeste = $rowTeste[$tipoTeste];
        echo "Valor do teste $tipoTeste encontrado: $valorTeste<br>";

        // Insere o valor do teste na tabela correspondente ao tipo de teste
        $atualizarv = "INSERT INTO $tipoTeste (COD_CLIENTE, COD, versao, id, $tipoTeste) VALUES (?,?,?,?,?)";
        $stmt = $ronn->prepare($atualizarv);

        // Verifica se a preparação da instrução SQL foi bem-sucedida
        if (!$stmt) {
            die("Erro ao preparar a instrução SQL: " . $ronn->error);
        }

        // Você precisa substituir 'os' pelo nome correto da variável que contém o ID da OS
        $stmt->bind_param("sssss", $data['COD_CLIENTE'], $data['cliente'], $versao, $data['os'], $data['$COLUMN_NAME']);
        $stmt->execute();
        echo "Inserido registro em $tipoTeste<br>";
    } else {
        echo "Nenhum resultado encontrado para $tipoTeste na versão atual<br>";
    }
}

// Fechar a declaração preparada
$stmt->close();
$ronn->close();
$stmt->close();
$conn->close();

?>