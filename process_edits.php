<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php


$servername = "localhost";
$username = "root";
$password = "";
$database = "cliente";
$port = 3306;

$conn = new mysqli($servername, $username, $password, $database, $port);

// Verifica a conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
} else {
    echo "Conexão bem-sucedida!";
}



$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT COD, COD_CLIENTE FROM clientes";

if (!empty($searchTerm)) {
    $searchTerm = '%' . $searchTerm . '%';
    $sql .= " WHERE COD LIKE ?";
}

$stmt = $conn->prepare($sql);

if (!empty($searchTerm)) {
    $stmt->bind_param('s', $searchTerm);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        // echo "<option value='" . $row["COD"] . "' data-client-id='" . $row["COD_CLIENTE"] . "'>" . $row["COD"] . "</option>";
    }
} else {
    echo "<option value=''>Nenhum resultado encontrado</option>";
}
// Obter form data
$os = $_POST['os'];
$versaoA = $_POST['versao'];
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
$ensaio_durezaHV = $_POST['ensaio_durezaHV'];
$ensaio_dureza_N133_HV = $_POST['ensaio_dureza_N133_HV'];
$ensaio_expansao = $_POST['ensaio_expansao'];
$ensaio_flangamento = $_POST['ensaio_flangamento'];
$ensaio_nick_breack = $_POST['ensaio_nick_breack'];
$ensaio_tracao = $_POST['ensaio_tracao'];
$ensaio_tracao_solda_AWSD1 = $_POST['ensaio_tracao_solda_AWSD1'];
$ensaio_tracao_solda_ASME_IX = $_POST['ensaio_tracao_solda_ASME_IX'];
// $ensaio_desgaste = $_POST['ensaio_desgaste'];
$teste_de_fratura_ASME_IX = $_POST['teste_de_fratura_ASME_IX'];
$teste_fratura_AWS1 = $_POST['teste_fratura_AWS1'];
$tratamento_térmico_CPS = $_POST['tratamento_térmico_CPS'];
$medicao_camada_endurecimento = $_POST['medicao_camada_endurecimento'];
$qualificação =$_POST['qualificacao_soldador'];
$especificacao= $_POST['especificacao_procedimento'];

$prioridade = $_POST['prioridade'];
$tecnico_responsavel = $_POST['tecnico_responsavel'];
setlocale(LC_TIME, 'pt_BR.utf-8');
$Ano = date('Y');
setlocale(LC_TIME, 'pt_BR.utf-8');
$mes = strftime('%B');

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
// Verifica se o código do cliente foi enviado via POST
require_once 'conector.php';

if(isset($_POST['COD_CLIENTE'])) {
    // Obtém o código do cliente enviado via POST
    $cliente = $_POST['COD_CLIENTE'];
    
    // Consulta o banco de dados para obter os detalhes do cliente selecionado
    $sql = "SELECT COD FROM clientes WHERE COD_CLIENTE = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $cliente);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // O cliente foi encontrado, agora você pode salvar os detalhes do cliente no banco de dados conforme necessário
        $row = $result->fetch_assoc();
        
        // Atribui o código do cliente retornado da consulta à variável $cliente
        $cliente = $row['COD'];
        
 
        echo "Cliente selecionado salvo com sucesso!";
    } else {
        echo "Cliente não encontrado no banco de dados.";
    }
}

// Fechamento do bloco if(isset($_POST['COD_CLIENTE']))
else {
    echo "O código do cliente não foi enviado.";
}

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

require_once "conectorS.php";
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





$RQS = 'RQS';
$EPS = "EPS";
$query_numero_relatorio ="SELECT id FROM amostra ORDER BY id DESC LIMIT 1;";
$result = $conn->query($query_numero_relatorio);
$row = $result->fetch_assoc();
$sequencia = $os;
$versao = $versaoA+0.1;


$sql = "INSERT INTO amostra(versao,        id,           cliente,  amostra,    material,    COD_CLIENTE,    analise_falhas,    analise_macrografica,    macrografia_ASMED1,    macrografica_ASME_IX,    analise_metalografica,    analise_quimica,    camada_endurecida,    impacto_charpy,    ensaio_achatamento,    ensaio_achatamento_reverso,    ensaio_corrosao_G36,    ensaio_corrosão_G48,    ensaio_desgaste,    ensaio_dobramento_face_raiz_AWSD1,    ensaio_dobramento_face_raiz_ASME,    ensaio_dobramento_lateral_ASME,    ensaio_dobramento_lateral_AWSD1,    ensaio_durezaHRC,    ensaio_durezaHB,    ensaio_durezaHV,    ensaio_dureza_N133_HV,    ensaio_expansao,    ensaio_flangamento,    ensaio_nick_breack,    ensaio_tracao,     ensaio_tracao_solda_AWSD1,   ensaio_tracao_solda_ASME_IX,     teste_de_fratura_ASME_IX,    teste_fratura_AWS1,    tratamento_térmico_CPS,    medicao_camada_endurecimento,    qualificação,    especificacao,    prioridade,    tecnico_responsavel,    mes,    data_entrada, data_prevista) 
                    VALUES ('$versao', '$sequencia', '$cliente','$amostra', '$material', '$COD_CLIENTE', '$analise_falhas', '$analise_macrografica', '$macrografia_ASMED1', '$macrografica_ASME_IX', '$analise_metalografica', '$analise_quimica', '$camada_endurecida', '$impacto_charpy', '$ensaio_achatamento', '$ensaio_achatamento_reverso', '$ensaio_corrosao_G36', '$ensaio_corrosão_G48','$ensaio_desgaste', '$ensaio_dobramento_face_raiz_AWSD1', '$ensaio_dobramento_face_raiz_ASME', '$ensaio_dobramento_lateral_ASME', '$ensaio_dobramento_lateral_AWSD1', '$ensaio_durezaHRC', '$ensaio_durezaHB', '$ensaio_durezaHV', '$ensaio_dureza_N133_HV', '$ensaio_expansao', '$ensaio_flangamento', '$ensaio_nick_breack', '$ensaio_tracao', '$ensaio_tracao_solda_AWSD1', '$ensaio_tracao_solda_ASME_IX', '$teste_de_fratura_ASME_IX', '$teste_fratura_AWS1', '$tratamento_térmico_CPS', '$medicao_camada_endurecimento', '$qualificação', '$especificacao', '$prioridade', '$tecnico_responsavel', '$mes', '$hoje', '$tempo_finalizacao')";

// Fecha a conexão com o banco de dados
if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
} 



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
        $sql = "INSERT INTO solda (versao,Ano, Cod, Sequencia, RQS, EPS, IdentificacaoCupom,Cliente, TecnicoResponsavel)
            VALUES (?,?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiiisssss",$versao, $Ano, $COD_CLIENTE, $sequencia, $RQS, $EPS, $amostra,$cliente, $tecnico_responsavel);
        $stmt->execute();
    } elseif (!empty($especificacao_procedimento)) { // Se apenas especificacao_procedimento tiver valor                
        $sql = "INSERT INTO solda (versao, Ano, Cod, Sequencia, EPS, IdentificacaoCupom,Cliente, TecnicoResponsavel)
            VALUES (?,?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiiissss",$versao, $Ano, $COD_CLIENTE, $sequencia, $EPS,  $amostra,$cliente, $tecnico_responsavel);
        $stmt->execute();
    } elseif (!empty($qualificacao_soldador)) { // Se apenas qualificacao_soldador tiver valor
        $sql = "INSERT INTO solda (versao,Ano, Cod, Sequencia, RQS, IdentificacaoCupom,Cliente, TecnicoResponsavel)
            VALUES (?,?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiiissss",$versao, $Ano, $COD_CLIENTE, $sequencia, $RQS, $amostra,$cliente, $tecnico_responsavel);
        $stmt->execute();
    } else {
        echo "não foi ";
    }
}


$stmt->close();
$conn->close();

?>