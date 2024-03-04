<?php


require_once "select_clients.php";
// Obter form data
$cliente  = $_POST['cliente'];
$amostra = $_POST['amostra'];
$material = $_POST['material'];
$COD_CLIENTE = $_POST['COD_CLIENTE'];
$analise_falhas = $_POST['analise_falhas'];
$analise_macrografica = $_POST['analise_macrografica'];
$macrografia_ASMED1 = $_POST['macrografia_ASMED1'];
$macrografica_ASME_IX = $_POST['macrografica_ASME_IX'];
$analise_metalografica = $_POST['analise_metalografica'];
$analise_quimica = $_POST['analise_quimica'];
$camada_endurecida = $_POST['camada_endurecida'];
$impacto_charpy = $_POST['impacto_charpy'];
$ensaio_achatamento = $_POST['ensaio_achatamento'];
$ensaio_achatamento_reverso = $_POST['ensaio_achatamento_reverso'];
$ensaio_corrosao_G36 = $_POST['ensaio_corrosao_G36'];
$ensaio_corrosão_G48 = $_POST['ensaio_corrosão_G48'];
$ensaio_desgaste = $_POST['ensaio_desgaste'];
$ensaio_dobramento_face_raiz_AWSD1 = $_POST['ensaio_dobramento_face_raiz_AWSD1'];
$ensaio_dobramento_face_raiz_ASME = $_POST['ensaio_dobramento_face_raiz_ASME'];
$ensaio_dobramento_lateral_ASME = $_POST['ensaio_dobramento_lateral_ASME'];
$ensaio_dobramento_lateral_AWSD1 = $_POST['ensaio_dobramento_lateral_AWSD1'];
$ensaio_durezaHRC = $_POST['ensaio_durezaHRC'];
$ensaio_durezaHB = $_POST['ensaio_durezaHB'];
$ensaio_durezaHV = $_POST['ensaio_durezaHB'];
$ensaio_dureza_N133_HV = $_POST['ensaio_dureza_N133_HV'];
$ensaio_expansao = $_POST['ensaio_expansao'];
$ensaio_flangamento = $_POST['ensaio_flangamento'];
$ensaio_nick_breack = $_POST['ensaio_nick_breack'];
$ensaio_tracao = $_POST['ensaio_tracao'];
$ensaio_tracao_solda_ASME_IX = $_POST['ensaio_tracao_solda_ASME_IX'];
$ensaio_desgaste = $_POST['ensaio_desgaste'];
$teste_de_fratura_ASME_IX = $_POST['teste_de_fratura_ASME_IX'];
$teste_fratura_AWS1 = $_POST['teste_fratura_AWS1'];
$tratamento_térmico_CPS = $_POST['tratamento_térmico_CPS'];
$ensaio_dobramento_lateral_ASME = $_POST['ensaio_dobramento_lateral_ASME'];
$medicao_camada_endurecimento = $_POST['medicao_camada_endurecimento'];
$qualificação =$_POST['qualificacao_soldador'];
$especificacao= $_POST['especificacao_procedimento'];

$prioridade = $_POST['prioridade'];
$tecnico_responsavel = $_POST['tecnico_responsavel'];
$Ano = date('Y');
$mes = date('m'); // Obtém o mês atual no formato de 2 dígitos (por exemplo, 02 para fevereiro)
$hoje = date('Y-m-d'); // Obtém a data atual no formato 'Y-m-d' (por exemplo, '2024-02-28' para 28 de fevereiro de 2024)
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

// Estabelecer a conexão com o banco de dados


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
    // $cliente = $row["COD"];
  if($cliente !=NULL)  {
    echo "pessoa encontrada";
    // Agora você pode usar $nome_cliente conforme necessário
} else {
    // Caso não encontre nenhum cliente com o código fornecido
    echo "Cliente não encontrado";
}
echo "Tempo de Finalização: ";

// Estabelecer a conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$database = "cadastro";
$port = 3306;

$conn = new mysqli($servername, $username, $password, $database, $port);

// Verificar a conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
} else {
    echo "Conexão bem-sucedida!";
}


// Insert data into database
$sql = "INSERT INTO amostra (cliente,   amostra,    material,    COD_CLIENTE,    analise_falhas,    analise_macrografica,    macrografia_ASMED1,    macrografica_ASME_IX,    analise_metalografica,    analise_quimica,    camada_endurecida,    impacto_charpy,    ensaio_achatamento,    ensaio_achatamento_reverso,    ensaio_corrosao_G36,    ensaio_corrosão_G48,    ensaio_dobramento_face_raiz_AWSD1,    ensaio_dobramento_face_raiz_ASME,    ensaio_dobramento_lateral_ASME,    ensaio_dobramento_lateral_AWSD1,    ensaio_durezaHRC,    ensaio_durezaHB,    ensaio_durezaHV,    ensaio_dureza_N133_HV,    ensaio_expansao,    ensaio_flangamento,    ensaio_nick_breack,    ensaio_tracao,    ensaio_tracao_solda_ASME_IX,     teste_de_fratura_ASME_IX,    teste_fratura_AWS1,    tratamento_térmico_CPS,    medicao_camada_endurecimento,    especificacao,    qualificação,    prioridade,    tecnico_responsavel,    mes,    data_entrada, data_prevista) 
                    VALUES ('$cliente','$amostra', '$material', '$COD_CLIENTE', '$analise_falhas', '$analise_macrografica', '$macrografia_ASMED1', '$macrografica_ASME_IX', '$analise_metalografica', '$analise_quimica', '$camada_endurecida', '$impacto_charpy', '$ensaio_achatamento', '$ensaio_achatamento_reverso', '$ensaio_corrosao_G36', '$ensaio_corrosão_G48', '$ensaio_dobramento_face_raiz_AWSD1', '$ensaio_dobramento_face_raiz_ASME', '$ensaio_dobramento_lateral_ASME', '$ensaio_dobramento_lateral_AWSD1', '$ensaio_durezaHRC', '$ensaio_durezaHB', '$ensaio_durezaHV', '$ensaio_dureza_N133_HV', '$ensaio_expansao', '$ensaio_flangamento', '$ensaio_nick_breack', '$ensaio_tracao', '$ensaio_tracao_solda_ASME_IX', '$teste_de_fratura_ASME_IX', '$teste_fratura_AWS1', '$tratamento_térmico_CPS', '$medicao_camada_endurecimento', '$especificacao', '$qualificação', '$prioridade', '$tecnico_responsavel', '$mes', '$hoje', '$tempo_finalizacao')";

// Fecha a conexão com o banco de dados
if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
} 


require_once "conectorS.php";
$RQS = 'RQS';
$EPS = "EPS";
$query_numero_relatorio ="SELECT id FROM amostra ORDER BY id DESC LIMIT 1;";
$result = $conn->query($query_numero_relatorio);
$row = $result->fetch_assoc();
$sequencia = $row['id'];


$qualificacao_soldador =$_POST['qualificacao_soldador'];
$especificacao_procedimento = $_POST['especificacao_procedimento'];
if (!empty($qualificacao_soldador) || !empty($especificacao_procedimento)) {
    // Se ambos tiverem valor
    if (!empty($qualificacao_soldador) && !empty($especificacao_procedimento)) {
        $sql = "INSERT INTO solda (Ano, Cod, Sequencia, RQS, EPS, IdentificacaoCupom, TecnicoResponsavel)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiissss", $Ano, $COD_CLIENTE, $sequencia, $RQS, $EPS, $amostra, $tecnico_responsavel);
        $stmt->execute();
    } elseif (!empty($especificacao_procedimento)) { // Se apenas especificacao_procedimento tiver valor                
        $sql = "INSERT INTO solda (Ano, Cod, Sequencia, EPS, IdentificacaoCupom, TecnicoResponsavel)
            VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiisss", $Ano, $COD_CLIENTE, $sequencia, $EPS,  $amostra, $tecnico_responsavel);
        $stmt->execute();
    } elseif (!empty($qualificacao_soldador)) { // Se apenas qualificacao_soldador tiver valor
        $sql = "INSERT INTO solda (Ano, Cod, Sequencia, RQS, IdentificacaoCupom, TecnicoResponsavel)
            VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiisss", $Ano, $COD_CLIENTE, $sequencia, $RQS, $amostra, $tecnico_responsavel);
        $stmt->execute();
    } else {
        echo "não foi ";
    }
}


$stmt->close();
$conn->close();

?>