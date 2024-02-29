<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "cadastro";
$port = 3306;

$conn = new mysqli($servername, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Obter form data
$amostra = $_POST['amostra'];
$material = $_POST['material'];
$COD_CLIENTE = $_POST['COD_CLIENTE'];
$analise_metalografica = $_POST['analise_metalografica'];
$analise_quimica = $_POST['analise_quimica'];
$ensaio_tracao = $_POST['ensaio_tracao'];
$dureza_superficie = $_POST['dureza_superficie'];
$dureza_nucleo = $_POST['dureza_nucleo'];
$microdureza = $_POST['microdureza'];
$impacto_charpy_20 = $_POST['impacto_charpy_20'];
$impacto_charpy_menos_20 = $_POST['impacto_charpy_menos_20'];
$analise_macrografica = $_POST['analise_macrografica'];
$ensaio_achatamento = $_POST['ensaio_achatamento'];
$ensaio_expansao = $_POST['ensaio_expansao'];
$ensaio_flangamento = $_POST['ensaio_flangamento'];
$profundidade_camada = $_POST['profundidade_camada'];
$ensaio_corrosao = $_POST['ensaio_corrosao'];
$ensaio_dobramento = $_POST['ensaio_dobramento'];
$qualificacao_soldador = $_POST['qualificacao_soldador'];
$especificacao_procedimento = $_POST['especificacao_procedimento'];
$tratamento_termico = $_POST['tratamento_termico'];
$analise_falhas = $_POST['analise_falhas'];
$prioridade = $_POST['prioridade'];
$tecnico_responsavel = $_POST['tecnico_responsavel'];
$Ano = date('Y');
$mes = date('m'); // Obtém o mês atual no formato de 2 dígitos (por exemplo, 02 para fevereiro)
$hoje = date('Y-m-d'); // Obtém a data atual no formato 'Y-m-d' (por exemplo, '2024-02-28' para 28 de fevereiro de 2024)
$tempo_finalizacao =Null;
if ($prioridade == 0) {
    $tempo_finalizacao = date('Y-m-d H:i:s', strtotime('+8 hours'));
} elseif ($prioridade == 1) {
    $tempo_finalizacao = date('Y-m-d H:i:s', strtotime('+24 hours'));
} elseif ($prioridade == 2) {
    $tempo_finalizacao = date('Y-m-d H:i:s', strtotime('+48 hours'));
} elseif ($prioridade == 3) {
    $tempo_finalizacao = date('Y-m-d H:i:s', strtotime('+72 hours'));
} else {
    $tempo_finalizacao = null; // Se a prioridade não corresponder a nenhuma das opções, define como null ou trata conforme necessário
}

echo "Tempo de Finalização: ";


// Insert data into database
$sql = "INSERT INTO amostra (amostra, material, COD_CLIENTE, analise_metalografica, analise_quimica, ensaio_tracao, dureza_superficie, dureza_nucleo, microdureza, impacto_charpy_20, impacto_charpy_menos_20, analise_macrografica, ensaio_achatamento, ensaio_expansao, ensaio_flangamento, profundidade_camada, ensaio_corrosao, ensaio_dobramento, qualificacao_soldador, especificacao_procedimento, tratamento_termico, analise_falhas, prioridade, tecnico_responsavel, mes, data_entrada, data_prevista)
VALUES ('$amostra', '$material', '$COD_CLIENTE', '$analise_metalografica', '$analise_quimica', '$ensaio_tracao', '$dureza_superficie', '$dureza_nucleo', '$microdureza', '$impacto_charpy_20', '$impacto_charpy_menos_20', '$analise_macrografica', '$ensaio_achatamento', '$ensaio_expansao', '$ensaio_flangamento', '$profundidade_camada', '$ensaio_corrosao', '$ensaio_dobramento', '$qualificacao_soldador', '$especificacao_procedimento', '$tratamento_termico', '$analise_falhas', '$prioridade', '$tecnico_responsavel', '$mes', '$hoje', '$tempo_finalizacao')";

// Execute a consulta
if ($conn->query($sql) === TRUE) {
    echo "Registro inserido com sucesso.";
} else {
    echo "Erro ao inserir registro: " . $conn->error;
}

if (!empty($qualificacao_soldador) || !empty($especificacao_procedimento)) {
    // Se ambos tiverem valor
    if (!empty($qualificacao_soldador) && !empty($especificacao_procedimento)) {
        $sql = "INSERT INTO solda (Ano, Cod, Sequencia, RQS, EPS, IdentificacaoCupom, TecnicoResponsavel)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisssds", $Ano, $COD_CLIENTE, $query_numero_relatorio, $RQS, $EPS, $amostra, $tecnico_responsavel);
        $stmt->execute();
    } elseif (!empty($especificacao_procedimento)) { // Se apenas especificacao_procedimento tiver valor                
        $sql = "INSERT INTO solda (Ano, Cod, Sequencia, EPS, IdentificacaoCupom, TecnicoResponsavel)
            VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisss", $Ano, $COD_CLIENTE, $query_numero_relatorio, $EPS,  $amostra, $tecnico_responsavel);
        $stmt->execute();
    } elseif (!empty($qualificacao_soldador)) { // Se apenas qualificacao_soldador tiver valor
        $sql = "INSERT INTO solda (Ano, Cod, Sequencia, RQS, IdentificacaoCupom, TecnicoResponsavel)
            VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iisss", $Ano, $COD_CLIENTE, $query_numero_relatorio, $RQS, $amostra, $tecnico_responsavel);
        $stmt->execute();
    } else {
        echo "não foi ";
    }
}


// Fecha a conexão com o banco de dados
$conn->close();

?>
