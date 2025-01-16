<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste de Destacar Opções</title>
    <style>
        .highlighted-button {
            background-color: #1b035f; /* Cor de fundo para destacar */
            border: 1px solid #DAA520;
            color: #fff;
            padding: 10px;
            text-align: center;
            display: inline-block;
            margin: 5px;
            text-decoration: none;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
<?php
session_start();

$ordem_servico = $_POST['ordem_servico'];
$_SESSION['ordem_servico'] = $ordem_servico;
$servername = "localhost";
$username = "root";
$password = "";
$database = "cadastro";

// Conexão com o banco de dados 'cadastro'
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql3 = "SELECT versao FROM amostra WHERE id = '$ordem_servico' ORDER BY versao DESC LIMIT 1";
$result3 = $conn->query($sql3);
if ($result3) {
    $row3 = $result3->fetch_assoc();
    $versao = isset($row3["versao"]) ? $row3["versao"] : null;
    echo "Versão: " . $versao . "<br>";
} else {
    echo "Error fetching version: " . $conn->error;
}

$stmtc = $conn->prepare("SELECT id, cliente, amostra, material, fornecedor, cliente_id, data_entrada, data_prevista FROM amostra WHERE id=? ORDER BY versao DESC LIMIT 1");
$stmtc->bind_param("i", $ordem_servico);
$stmtc->execute();
$stmtc->bind_result($id, $cliente, $amostra, $material, $fornecedor, $cliente_id, $data_entrada, $data_prevista);

if ($stmtc->fetch()) {
    $_SESSION['versao'] = $versao;
    $_SESSION['id'] = $id;
    $_SESSION['cliente'] = $cliente;
    $_SESSION['amostra'] = $amostra;
    $_SESSION['fornecedor'] = $fornecedor;
    $_SESSION['material'] = $material;
    $_SESSION['cliente_id'] = $cliente_id;
    $_SESSION['data_entrada'] = $data_entrada;
    $_SESSION['data_prevista'] = $data_prevista;
} else {
    echo "Error: Não foi possível encontrar os dados da amostra.";
}

// Definir os tipos de teste em um array
$tiposTeste = [
    'analise_falhas',
    'analise_macrografica',
    'macrografia_ASMED1',
    'macrografica_ASME_IX',
    'analise_metalografica',
    'analise_quimica',
    'camada_endurecida',
    'impacto_charpy',
    'ensaio_achatamento',
    'ensaio_achatamento_reverso',
    'ensaio_corrosao_G36',
    'ensaio_corrosão_G48',
    'ensaio_desgaste',
    'ensaio_dobramento_face_raiz_asme',
    'ensaio_dobramento_face_raiz_awsd1',
    'ensaio_dobramento_lateral_ASME',
    'ensaio_dobramento_lateral_AWSD1',
    'ensaio_durezaHRC',
    'ensaio_durezaHB',
    'ensaio_durezaHV',
    'ensaio_dureza_N133_HV',
    'ensaio_expansao',
    'ensaio_flangamento',
    'ensaio_nick_breack',
    'ensaio_tracao',
    'ensaio_tracao_solda_AWSD1',
    'ensaio_tracao_solda_ASME_IX',
    'teste_de_fratura_ASME_IX',
    'teste_fratura_AWS1',
    'tratamento_térmico_CPS',
    'medicao_camada_endurecimento',
    'qualificação',
    'especificacao',
];

// Conectar ao banco de dados 'relatorios'
$database = "relatorios";
$ronn = new mysqli($servername, $username, $password, $database);
if ($ronn->connect_error) {
    die("Falha na conexão com o banco de dados 'relatorios': " . $ronn->connect_error);
}

// Destacar as opções específicas templat(impacto_charpy).php
$opcoesDestacadas = [
    'analise_macrografica',
    'analise_metalografica',
    'analise_quimica',
    'ensaio_durezaHRC',
    'ensaio_durezaHB',
    'ensaio_durezaHV',
    'impacto_charpy',
    'ensaio_expansao',
    'ensaio_dobramento_face_raiz_asme',
    'ensaio_tracao_solda_ASME_IX',
    'ensaio_dobramento_lateral_ASME',
    'ensaio_flangamento', 
    'ensaio_achatamento',
    'ensaio_tracao',
    'ensaio_achatamento_reverso'
];

echo "<table>";
echo "<tr><th>Teste</th><th>Estado</th></tr>";

foreach ($tiposTeste as $tipoTeste) {
    $sql = "SELECT * FROM {$tipoTeste} WHERE id = '$ordem_servico' AND {$tipoTeste} >= 1 ORDER BY versao DESC LIMIT 1";
    $result = $ronn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $estadoSql = isset($row['estadoSql']) ? $row['estadoSql'] : "N/A";

        if (in_array($tipoTeste, $opcoesDestacadas)) {
            echo "<tr><td><a href='relatorio_teste.php?ordem_servico={$ordem_servico}&tipo_teste={$tipoTeste}' class='highlighted-button'>{$tipoTeste}</a></td><td>{$estadoSql}</td></tr>";
        } else {
            echo "<tr><td><a href='relatorio_teste.php?ordem_servico={$ordem_servico}&tipo_teste={$tipoTeste}'>{$tipoTeste}</a></td><td>{$estadoSql}</td></tr>";
        }
    }
}

echo "</table>";

// Fechar conexões
$stmtc->close();
$conn->close();
$ronn->close();
?>
</body>
</html>
