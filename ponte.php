<!-- Bem para aquele que vir a ler esse código futuramente, eu gostaria de dizer que enquanto eu codava ele, apenas duas pessoas entendiam como ele funcionava 
apenas eu e o Murrei (minha esquizofrenia), agora apenas o Murrei! -->
<?php

//funcional 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capturando os dados do formulário
    $secreto = $_POST['secreto'] ?? '';
    $cliente = $_POST['cliente'] ?? '';
    $clientDropdown = $_POST['clientDropdown'] ?? '';
    $amostra = $_POST['amostra'] ?? '';
    $material = $_POST['material'] ?? '';
    $materialNomeInput = $_POST['materialNomeInput'] ?? '';
    $materialDropdown = $_POST['materialDropdown'] ?? '';
    $cliente_id = $_POST['cliente_id'] ?? '';
    $IdmaterialInput = $_POST['IdmaterialInput'] ?? '';
    $Idmaterial_ = $_POST['Idmaterial_'] ?? '';
    $materialIdInput = $_POST['materialIdInput'] ?? '';

}
// Pegando os valores de que vem do cadastro usando o metodo POST ( para melhor seuranção do html )
$secreto                    = $_POST['secreto'];
$amostra                    = $_POST['amostra'];
$prioridade                 = $_POST['prioridade'];
$fornecedor                 = $_POST['fornecedor'];
$cliente_id                 = $_POST['cliente_id'];
$ensaio_tracao              = $_POST['ensaio_tracao'];
$analise_falhas             = $_POST['analise_falhas'];
$impacto_charpy             = $_POST['impacto_charpy'];
$analise_quimica            = $_POST['analise_quimica'];
$ensaio_desgaste            = $_POST['ensaio_desgaste'];
$ensaio_durezaHB            = $_POST['ensaio_durezaHB'];
$ensaio_durezaHV            = $_POST['ensaio_durezaHV'];
$ensaio_expansao            = $_POST['ensaio_expansao'];
$ensaio_expansao            = $_POST['ensaio_expansao'];
$ensaio_durezaHRC           = $_POST['ensaio_durezaHRC'];
$camada_endurecida          = $_POST['camada_endurecida'];
$macrografia_ASMED1         = $_POST['macrografia_ASMED1'];
$ensaio_achatamento         = $_POST['ensaio_achatamento'];
$ensaio_flangamento         = $_POST['ensaio_flangamento'];
$ensaio_nick_breack         = $_POST['ensaio_nick_breack'];
$teste_fratura_AWS1         = $_POST['teste_fratura_AWS1'];
$ensaio_corrosao_G36        = $_POST['ensaio_corrosao_G36'];
$ensaio_corrosão_G48        = $_POST['ensaio_corrosão_G48'];
$tecnico_responsavel        = $_POST['tecnico_responsavel'];
$analise_macrografica       = $_POST['analise_macrografica'];
$macrografica_ASME_IX       = $_POST['macrografica_ASME_IX'];
$ensaio_dureza_N133_HV      = $_POST['ensaio_dureza_N133_HV'];
$qualificação               = $_POST['qualificacao_soldador'];
$analise_metalografica      = $_POST['analise_metalografica'];
$tratamento_térmico_CPS     = $_POST['tratamento_térmico_CPS'];
$teste_de_fratura_ASME_IX   = $_POST['teste_de_fratura_ASME_IX'];
$ensaio_tracao_solda_AWSD1  = $_POST['ensaio_tracao_solda_AWSD1'];
$especificacao              = $_POST['especificacao_procedimento'];
$ensaio_achatamento_reverso = $_POST['ensaio_achatamento_reverso'];
$ensaio_tracao_solda_ASME_IX       = $_POST['ensaio_tracao_solda_ASME_IX'];
$medicao_camada_endurecimento      = $_POST['medicao_camada_endurecimento'];
$ensaio_dobramento_face_raiz_AWSD1 = $_POST['ensaio_dobramento_face_raiz_AWSD1'];
$ensaio_dobramento_face_raiz_ASME  = $_POST['ensaio_dobramento_face_raiz_ASME'];
$ensaio_dobramento_lateral_ASME    = $_POST['ensaio_dobramento_lateral_ASME'];
$ensaio_dobramento_lateral_AWSD1   = $_POST['ensaio_dobramento_lateral_AWSD1'];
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
$estadoSql = 0;
// Abrindo as passagens do SQL ( atualmente pelo XAMMP)
$servername = "localhost";
$username = "root";
$password = "";
$database = "cliente";
$port = 3306;
$donn = new mysqli($servername, $username, $password, $database, $port);
if ($donn->connect_error) {
    die("Connection failed: " . $donn->connect_error);
}
require_once "conectorS.php";
$servername = "localhost";
$username = "root";
$password = "";
$database = "cadastro";
$port = 3306;
$fonn = new mysqli($servername, $username, $password, $database, $port);
if ($fonn->connect_error) {
    die("Connection failed: " . $fonn->connect_error);
}
$servername = "localhost";
$username = "root";
$password = "";
$database = "material";
$port = 3306;
$monn = new mysqli($servername, $username, $password, $database, $port);
if ($monn->connect_error) {
    die("Connection failed: " . $monn->connect_error);
}
$servername = "localhost";
$username = "root";
$password = "";
$database = "relatorios";
$port = 3306;
$ronn = new mysqli($servername, $username, $password, $database, $port);
if ($ronn->connect_error) {
    die("Connection failed: " . $ronn->connect_error);
}
if (isset($_POST['materialDropdown'])) {
    $sql = "SELECT amostra FROM especificacao WHERE CODM = ?";
    $stmt = $monn->prepare($sql);
    $stmt->bind_param('s', $materialDropdown);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $materialid = $row['amostra'];
        echo 'o material é' . $materialid;
    }}
if (isset($_POST['cliente_id'])) {
    $cliente = $_POST['cliente_id'];
    $sql = "SELECT COD FROM clientes WHERE COD_CLIENTE = ?";
    $stmt = $donn->prepare($sql);
    $stmt->bind_param('s', $cliente);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $cliente = $row['COD'];
    }}
$RQS = 'RQS';
$EPS = "EPS";
//Selecionando o ID pra conseguir inserir no ultimo ponto que foi registrado no banco de dados - Amostra 
$query_numero_relatorio = "SELECT id FROM amostra ORDER BY id DESC LIMIT 1;";
$result = $fonn->query($query_numero_relatorio);
$row = $result->fetch_assoc();
$sequencia = $row['id'] + 1;
$versao = $row['id'] + 1;
$sql = "INSERT INTO                                       amostra (versao, id, cliente, amostra,fornecedor, material, cliente_id, analise_falhas, analise_macrografica, macrografia_ASMED1, macrografica_ASME_IX, analise_metalografica, analise_quimica, camada_endurecida, impacto_charpy, ensaio_achatamento, ensaio_achatamento_reverso, ensaio_corrosao_G36, ensaio_corrosão_G48, ensaio_desgaste, ensaio_dobramento_face_raiz_AWSD1, ensaio_dobramento_face_raiz_ASME, ensaio_dobramento_lateral_ASME, ensaio_dobramento_lateral_AWSD1, ensaio_durezaHRC, ensaio_durezaHB, ensaio_durezaHV, ensaio_dureza_N133_HV, ensaio_expansao, ensaio_flangamento, ensaio_nick_breack, ensaio_tracao, ensaio_tracao_solda_AWSD1, ensaio_tracao_solda_ASME_IX, teste_de_fratura_ASME_IX, teste_fratura_AWS1, tratamento_térmico_CPS, medicao_camada_endurecimento, qualificação, especificacao, prioridade, tecnico_responsavel, mes, data_entrada, data_prevista) 
        VALUES (?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $fonn->prepare($sql);
$stmt->bind_param("sssssssssssssssssssssssssssssssssssssssssssss", $versao, $sequencia, $cliente, $amostra,$fornecedor, $materialid, $cliente_id, $analise_falhas, $analise_macrografica, $macrografia_ASMED1, $macrografica_ASME_IX, $analise_metalografica, $analise_quimica, $camada_endurecida, $impacto_charpy, $ensaio_achatamento, $ensaio_achatamento_reverso, $ensaio_corrosao_G36, $ensaio_corrosão_G48, $ensaio_desgaste, $ensaio_dobramento_face_raiz_AWSD1, $ensaio_dobramento_face_raiz_ASME, $ensaio_dobramento_lateral_ASME, $ensaio_dobramento_lateral_AWSD1, $ensaio_durezaHRC, $ensaio_durezaHB, $ensaio_durezaHV, $ensaio_dureza_N133_HV, $ensaio_expansao, $ensaio_flangamento, $ensaio_nick_breack, $ensaio_tracao, $ensaio_tracao_solda_AWSD1, $ensaio_tracao_solda_ASME_IX, $teste_de_fratura_ASME_IX, $teste_fratura_AWS1, $tratamento_térmico_CPS, $medicao_camada_endurecimento, $qualificação, $especificacao, $prioridade, $tecnico_responsavel, $mes, $hoje, $tempo_finalizacao);

$stmt->execute();
if ($stmt->affected_rows > 0) {
    echo "New record created successfully" . '<br>';
} else { 
    echo "Error: " . $stmt->error;
}

//Selecionando o ID pra conseguir inserir no ultimo ponto que foi registrado no banco de dados - Solda
$query_numero_relatorio ="SELECT id FROM amostra ORDER BY id DESC LIMIT 1;";
$result = $fonn->query($query_numero_relatorio);    
$row = $result->fetch_assoc();
$sequencia = $row['id'];
$qualificacao_soldador =$_POST['qualificacao_soldador'];
$especificacao_procedimento = $_POST['especificacao_procedimento'];
if (!empty($qualificacao_soldador) || !empty($especificacao_procedimento)) {
    if (!empty($qualificacao_soldador) && !empty($especificacao_procedimento)) {
        $sql = "INSERT INTO solda (versao,Ano, Cod, Sequencia, RQS, EPS, IdentificacaoCupom,Cliente, TecnicoResponsavel)
            VALUES (?,?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiiisssss",$versao, $Ano, $cliente_id, $sequencia, $RQS, $EPS, $amostra,$cliente, $tecnico_responsavel);
        $stmt->execute();
        $sqlInsert1 = "INSERT INTO relatorios.qualificação (estadoSql, COD, id_cod, id, versao,qualificação)  VALUES (?,?,?,?,?,?)";
        $stmt3 = $ronn->prepare($sqlInsert1);
            $stmt3->bind_param("isiisi", $estadoSql, $cliente, $cliente_id, $sequencia, $versao, $qualificação);
            $stmt3->execute();
            $sqlInsert2 = "INSERT INTO relatorios.especificacao (estadoSql, COD, id_cod, id, versao,especificacao)  VALUES (?,?,?,?,?,?)";
            $stmt4 = $ronn->prepare($sqlInsert2);
            $stmt4->bind_param("isiisi", $estadoSql, $cliente, $cliente_id, $sequencia, $versao, $especificacao);
            $stmt4->execute();
    } elseif (!empty($especificacao_procedimento)) { // Se apenas especificacao_procedimento tiver valor                
        $sql = "INSERT INTO solda (versao, Ano, Cod, Sequencia, EPS, IdentificacaoCupom,Cliente, TecnicoResponsavel)
            VALUES (?,?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiiissss",$versao, $Ano, $cliente_id, $sequencia, $EPS,  $amostra,$cliente, $tecnico_responsavel);
        $stmt->execute();
        $sqlInsert1 = "INSERT INTO relatorios.qualificação (estadoSql, COD, id_cod, id, versao,qualificação)  VALUES (?,?,?,?,?,?)";
        $stmt3 = $ronn->prepare($sqlInsert1);
                $stmt3->bind_param("isiisi", $estadoSql, $cliente, $cliente_id, $sequencia, $versao, $qualificação);
                $stmt3->execute();
    } elseif (!empty($qualificacao_soldador)) { // Se apenas qualificacao_soldador tiver valor
        $sql = "INSERT INTO solda (versao,Ano, Cod, Sequencia, RQS, IdentificacaoCupom,Cliente, TecnicoResponsavel)
            VALUES (?,?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiiissss",$versao, $Ano, $cliente_id, $sequencia, $RQS, $amostra,$cliente, $tecnico_responsavel);
        $stmt->execute();
        $sqlInsert1 = "INSERT INTO relatorios.especificacao (estadoSql, COD, id_cod, id, versao,especificacao)  VALUES (?,?,?,?,?,?)";
        $stmt3 = $ronn->prepare($sqlInsert1);
                // Vincula os parâmetros à declaração preparada
                $stmt3->bind_param("isiisi", $estadoSql, $cliente, $cliente_id, $sequencia, $versao, $especificacao);
                $stmt3->execute();
    } else {
        echo "não foi ";
    }}

//Selecionando o Amostra pra conseguir inserir no ultimo ponto que foi registrado no banco de dados - Relatórios 
    $sql = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'amostra' AND COLUMN_NAME NOT IN ('id_cod','fornecedor', 'cliente_id', 'id', 'Versão', 'cliente', 'Amostra', 'material', 'prioridade', 'qualificação', 'especificacao' , 'Técnico Responsável', 'tecnico_responsavel', 'data_saida', 'MES', 'Data de Entrada', 'Data prevista', 'Data real de saida', 'data_entrada', 'data_prevista')";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $tipoTeste = $row['COLUMN_NAME'];
            echo $tipoTeste . '<br>';
            $valorTeste = $_POST[$tipoTeste];   
            if (!empty($valorTeste)) {
                $tabelaRelatorio = strtolower($tipoTeste);
                $sqlInsert = "INSERT INTO relatorios.$tabelaRelatorio (id_cod, estadoSql, COD, id, versao, $tipoTeste) VALUES (?,?,?,?,?,?)";
                $stmt2 = $ronn->prepare($sqlInsert);
                $stmt2->bind_param("iisisi",$cliente_id, $estadoSql, $cliente, $sequencia, $versao, $valorTeste);
                $stmt2->execute();
                if ($stmt2->affected_rows > 0) {
                    echo "Dados inseridos com sucesso na tabela $tabelaRelatorio.";
                } else {
                    echo "Erro ao inserir dados na tabela $tabelaRelatorio: ". $stmt2->error;
                }}}}
     header( 'Location: cadastro.html?success=1' );

//Fechamaento dos bancos pra não dar problema posteriormente 
$fonn->close();
$conn->close();
$monn->close();
$donn->close();
$ronn->close();
$stmt->close();
$stmt2->close();
$stmt3->close();

?>

