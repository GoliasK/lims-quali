<!-- Bem para aquele que vir a ler esse código futuramente, eu gostaria de dizer que enquanto eu codava ele, apenas duas pessoas entendiam como ele funcionava 
apenas eu e o Murrei (minha esquizofrenia), agora apenas o Murrei! -->
<?php

$config = [
    'dbhost' => 'localhost',
    'dbname' => 'material',
    'dbuser' => 'root',
    'dbpass' => '',
  ];
  $stmt1 = $monn->prepare($sql1);
  $stmt = $monn->prepare($sql);
  $monn->setAttribute(MYSQLI_ATTR_INIT_COMMAND, "SET SQL_MODE=ANSI_QUOTES");
$monn->setAttribute(MYSQLI_ATTR_LOCAL_INFILE, true);
$stmt1 = $monn->stmt_init();
$stmt = $monn->stmt_init();
// Estabelecer conexão com o banco de dados clientes

$conn_material = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, $port);
//   return $config;
// $servername = "localhost";
// $username = "root";
// $password = "";
// $database = "material";
// $port = 3306;
define('DB_HOST', $config['dbhost']);
define('DB_NAME', $config['dbname']);
define('DB_USER', $config['dbuser']);
define('DB_PASS', $config['dbpass']);

if(isset(DB_NAME, DB_USER, DB_PASS, DB_HOST)) {
    // Always a good idea to check if the constants have the expected values
    echo "Constants are set!";
}
// $monn = new mysqli($servername, $username, $password, $database, $port);
$conn_material->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Process GET request for material ID
if (isset($_GET['materialId'])) {
    $materialId = $_GET['materialId'];
    echo "ID do material recebido: " . $materialId;
  } else {
    echo "ID do material não recebido.";
  }

// Verificar se a conexão foi estabelecida com sucesso
if ($conn_material->connect_error) {
    die("Connection failed: " . $conn_material->connect_error);
}

// $monn = new PDO("mysql:host=$dbhost;dbname=$dbname", $dbuser, $dbpass);
$conn_material->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// Obtém o código do material enviado via POST
$material = $_POST['Id'];

// Consulta o banco de dados para obter os detalhes do material selecionado
$sql1 = "SELECT amostra FROM especificacao WHERE Id = ?";
$stmt1 = $monn->prepare($sql1);
$stmt1->bind_param('s', $material);
$stmt1->execute();
$result = $stmt1->get_result();

if ($result->num_rows > 0) {
    // O material foi encontrado, agora você pode salvar os detalhes do cliente no banco de dados conforme necessário
    $row = $result->fetch_assoc();

    // Atribui o código do material retornado da consulta à variável $cliente
    $cliente = $row['amostra'];
    echo 'Amostra: '. $cliente;
} else {
    echo "Material não encontrado no banco de dados.";
}
// Obtém o código do material enviado via POST
$material = $_POST['Id'];

// Initialise and prepare the statement
$result_stmt = $monn->stmt_init();

// Crete the SQL query
$sql1 = "SELECT amostra FROM especificacao WHERE Id = ?";

// Bind parameters and execute the statement
$result_stmt->bind_param('s', $material);
$ok = $result_stmt->execute();

// Make sure the execution was succesful
if ($ok === TRUE) {
    // Get the result
    $res = $result_stmt->get_result();

    if ($res->num_rows > 0) {
        // O material foi encontrado, agora você pode salvar os detalhes do cliente no banco de dados conforme necessário
        $row = $res->fetch_assoc();

        // Atribui o código do material retornado da consulta à variável $cliente
        $cliente = $row['amostra'];
        echo 'Amostra: '. $cliente;
    } else {
        echo "Material não encontrado no banco de dados.";
    }

    // Limpa resultados
    $res->free();
} else {
    echo "Error while executing query: " . $monn->error;
    $cliente = '';
}

// Fecha o statement
$result_stmt->close();

// Verifique se o ID do material foi recebido
if(isset($_GET['materialId'])) {
    $materialId = $_GET['materialId'];
    // Faça o que você precisa com $materialId, por exemplo, realizar uma consulta no banco de dados com este ID
    echo "ID do material recebido: " . $materialId;
} else {
    echo "ID do material não recebido.";
}



$amostra = $_POST['amostra'];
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
$qualificação = $_POST['qualificacao_soldador'];
$especificacao = $_POST['especificacao_procedimento'];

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

$servername = "localhost";
$username = "root";
$password = "";
$database = "cliente";
$port = 3306;

// Estabelecer conexão com o banco de dados cliente
$donn = new mysqli($servername, $username, $password, $database, $port);

// Verificar se a conexão foi estabelecida com sucesso
if ($donn->connect_error) {
    die("Connection failed: " . $donn->connect_error);
}



require_once "conectorS.php";

// Estabelecer a conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$database = "cadastro";
$port = 3306;

$conn = new mysqli($servername, $username, $password, $database, $port);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo ' esse é o material' ;
echo $material;
// if (isset($_POST['Id'])) {
//     // Obtém o código do material enviado via POST
//     $material = $_POST['Id'];

//     // Consulta o banco de dados para obter os detalhes do material selecionado
//     $sql1 = "SELECT amostra FROM especificacao WHERE Id = ?";
//     $stmt1 = $monn->prepare($sql1);
//     $stmt1->bind_param('s', $material);
//     $stmt1->execute();
//     $result = $stmt1->get_result();

//     if ($result->num_rows > 0) {
//         // O material foi encontrado, agora você pode salvar os detalhes do cliente no banco de dados conforme necessário
//         $row = $result->fetch_assoc();

//         // Atribui o código do material retornado da consulta à variável $cliente
//         $material = $row['amostra'];
//         echo 'Amostra: '. $material;
//     } else {
//         echo "Material não encontrado no banco de dados.";
//     }
// }

if (isset($_POST['COD_CLIENTE'])) {
    // Obtém o código do cliente enviado via POST
    $cliente = $_POST['COD_CLIENTE'];

    // Consulta o banco de dados para obter os detalhes do cliente selecionado
    $sql = "SELECT COD FROM clientes WHERE COD_CLIENTE = ?";
    $stmt = $donn->prepare($sql);
    $stmt->bind_param('s', $cliente);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // O cliente foi encontrado, agora você pode salvar os detalhes do cliente no banco de dados conforme necessário
        $row = $result->fetch_assoc();

        // Atribui o código do cliente retornado da consulta à variável $cliente
        $cliente = $row['COD'];
    }
}

// Fechamento do bloco if(isset($_POST['material']))
else {
    echo "O código do material não foi enviado.";
}

$RQS = 'RQS';
$EPS = "EPS";
$query_numero_relatorio = "SELECT id FROM amostra ORDER BY id DESC LIMIT 1;";
$result = $conn->query($query_numero_relatorio);
$row = $result->fetch_assoc();
$sequencia = $row['id'] + 1;
$versao = $row['id'] + 1;

$sql = "INSERT INTO amostra (versao, id, cliente, amostra, material, COD_CLIENTE, analise_falhas, analise_macrografica, macrografia_ASMED1, macrografica_ASME_IX, analise_metalografica, analise_quimica, camada_endurecida, impacto_charpy, ensaio_achatamento, ensaio_achatamento_reverso, ensaio_corrosao_G36, ensaio_corrosão_G48, ensaio_desgaste, ensaio_dobramento_face_raiz_AWSD1, ensaio_dobramento_face_raiz_ASME, ensaio_dobramento_lateral_ASME, ensaio_dobramento_lateral_AWSD1, ensaio_durezaHRC, ensaio_durezaHB, ensaio_durezaHV, ensaio_dureza_N133_HV, ensaio_expansao, ensaio_flangamento, ensaio_nick_breack, ensaio_tracao, ensaio_tracao_solda_AWSD1, ensaio_tracao_solda_ASME_IX, teste_de_fratura_ASME_IX, teste_fratura_AWS1, tratamento_térmico_CPS, medicao_camada_endurecimento, qualificação, especificacao, prioridade, tecnico_responsavel, mes, data_entrada, data_prevista) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssssssssssssssssssssssssssssssssssssssssS", $versao, $sequencia, $cliente, $amostra, $material, $COD_CLIENTE, $analise_falhas, $analise_macrografica, $macrografia_ASMED1, $macrografica_ASME_IX, $analise_metalografica, $analise_quimica, $camada_endurecida, $impacto_charpy, $ensaio_achatamento, $ensaio_achatamento_reverso, $ensaio_corrosao_G36, $ensaio_corrosão_G48, $ensaio_desgaste, $ensaio_dobramento_face_raiz_AWSD1, $ensaio_dobramento_face_raiz_ASME, $ensaio_dobramento_lateral_ASME, $ensaio_dobramento_lateral_AWSD1, $ensaio_durezaHRC, $ensaio_durezaHB, $ensaio_durezaHV, $ensaio_dureza_N133_HV, $ensaio_expansao, $ensaio_flangamento, $ensaio_nick_breack, $ensaio_tracao, $ensaio_tracao_solda_AWSD1, $ensaio_tracao_solda_ASME_IX, $teste_de_fratura_ASME_IX, $teste_fratura_AWS1, $tratamento_térmico_CPS, $medicao_camada_endurecimento, $qualificação, $especificacao, $prioridade, $tecnico_responsavel, $mes, $hoje, $tempo_finalizacao);

// Executar a declaração preparada
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "New record created successfully";
} else {
    echo "Error: " . $stmt->error;
}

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
header( 'Location: cadastro.html?success=1' );


$stmt->close();
$conn->close();
$monn->close();
$donn->close();
?>

