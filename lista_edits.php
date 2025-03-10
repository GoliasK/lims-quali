<!DOCTYPE html>
<html>
<head>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .button-highlight {
            background-color: #4CAF50; /* Green */
            border: none;
            color: white;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 4px 2px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <th>Teste</th>
            <th>Estado</th>
        </tr>
<?php
 session_start(); // Inicie a sessão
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

$ordem_servico = $_POST['ordem_servico'];
$_SESSION['ordem_servico'] = $ordem_servico;
$servername = "localhost";
$username = "root";
$password = "";
$database = "cliente";

// Conexão com o banco de dados 'cadastro'
$ccnn = new mysqli($servername, $username, $password, $database);

if ($ccnn->connect_error) {
    die("Connection failed: " . $ccnn->connect_error);
};

$csql= "SELECT Endereco from clientes";
$resultc = $ccnn->query($csql);
if ($resultc) {
    $rowc = $resultc->fetch_assoc();
    $endereco = isset($rowc["Endereco"]) ? $rowc["Endereco"] : null;
    echo "Endereco:".$endereco. "<br> " ;
    
};
$sql= "SELECT versao from cadastro ";
// Conexão com o banco de dados 'relatorios'
$database = "relatorios";
$ronn = new mysqli($servername, $username, $password, $database);

if ($ronn->connect_error) {
    die("Falha na conexão com o banco de dados 'relatorios': " . $ronn->connect_error);
}

// Conexão com o banco de dados 'material'
$database = "material";
$port = 3306;

$monn = new mysqli($servername, $username, $password, $database, $port);

if ($monn->connect_error) {
    die("Falha na conexão com o banco de dados 'material': " . $monn->connect_error);
}

$sql3 = "SELECT versao FROM amostra WHERE id = '$ordem_servico' ORDER BY versao DESC LIMIT 1";
$result3 = $conn->query($sql3);

if ($result3) {
    $row3 = $result3->fetch_assoc();
    $versao = isset($row3["versao"]) ? $row3["versao"] : null;
    echo "Versão:".$versao. "<br> " ;
    
} else {
    echo "Error fetching version: " . $conn->error;
}

$sqlm = "SELECT material FROM amostra WHERE id = '$ordem_servico' ORDER BY versao DESC LIMIT 1"; 
$result4 = $conn -> query($sqlm);
if ($result4){
    $row4 = $result4 ->fetch_assoc();
    $material = isset($row4["amostra"]) ? $row4["amostra"] : null;

} else {
    echo "Error fetching version: " . $conn->error;
}
$_SESSION['material'] = $material;

$stmtc = $conn->prepare("SELECT id, cliente, amostra, material, cliente_id, data_entrada,	data_prevista FROM amostra WHERE id=?  ORDER BY versao DESC LIMIT 1");
$stmtc->bind_param("i", $ordem_servico);
$stmtc->execute();
$stmtc->bind_result( $id, $cliente, $amostra, $material, $cliente_id, $data_entrada, $data_prevista);

if ($stmtc->fetch()) {
    // Se a consulta foi bem-sucedida, defina 'versao' e outras variáveis de sessão
    $_SESSION['versao'] = $versao;
    $_SESSION['id'] = $id;
    $_SESSION['cliente'] = $cliente;
    $_SESSION['amostra'] = $amostra;
    $_SESSION['material'] = $material;
    $_SESSION['cliente_id'] = $cliente_id;
    $_SESSION['data_entrada'] = $data_entrada;
    $_SESSION['data_prevista'] = $data_prevista;
    $_SESSION['endereco'] = $endereco;
} else {
    // Se houver um erro, imprima a mensagem de erro
    echo "Error: Não foi possível encontrar os dados da amostra.";
}

// Definir os tipos de teste em um array
$tiposTeste = [
    'analise_macrografica',
    'analise_metalografica',
    'analise_quimica',
    'impacto_charpy',
    'ensaio_achatamento',
    'ensaio_achatamento_reverso',
    'ensaio_dobramento_face_raiz_asme',
    'ensaio_dobramento_face_raiz_awsd1',
    'ensaio_dobramento_lateral_ASME',
    'ensaio_dobramento_lateral_AWSD1',
    'ensaio_durezaHRC',
    'ensaio_durezaHB',
    'ensaio_durezaHV',
    'ensaio_expansao',
    'ensaio_flangamento',
    'ensaio_tracao',
    'ensaio_tracao_solda_ASME_IX',
    'analise_falhas',
    'macrografia_ASMED1',
    'macrografica_ASME_IX',
    'camada_endurecida',
    'ensaio_corrosao_G36',
    'ensaio_corrosão_G48',
    'ensaio_desgaste',
    'ensaio_dureza_N133_HV',
    'ensaio_nick_breack',
    'ensaio_tracao_solda_AWSD1',
    'teste_de_fratura_ASME_IX',
    'teste_fratura_AWS1',
    'tratamento_térmico_CPS',
    'medicao_camada_endurecimento',
    'qualificação',
    'especificacao',
];

// Inicializar o array de dados
$data = array_fill_keys($tiposTeste, null);

// Definir explicitamente a chave 'versao'
$data['versao'] = $versao;

// Loop para obter os valores de cada teste
foreach ($tiposTeste as $tipoTeste) {
    // Executa a consulta SQL para obter o valor do teste atual
    $sql = "SELECT {$tipoTeste} FROM {$tipoTeste} WHERE id = '{$ordem_servico}' ORDER BY versao DESC LIMIT 1";
    $result = $ronn->query($sql);

    // Verifica se a consulta foi bem-sucedida
    if ($result) {
        $row = $result->fetch_assoc();
        // Verifica se a coluna está presente no resultado da consulta antes de atribuir o valor
        if (isset($row[$tipoTeste])) {
            $data[$tipoTeste] = $row[$tipoTeste];
            
        }}}
if (array_key_exists('versao', $data)) {
    $versao = $data['versao'];
} 
// Função para exibir o estado do teste
function exibirTeste($tipoTeste, $ordem_servico, $data, $ronn) {
    // Obter o valor do teste
    $valorTeste = isset($data[$tipoTeste]) ? $data[$tipoTeste] : null;

    // Verificar se o teste foi realizado e o valor é maior que 1
    if ($valorTeste !== null && $valorTeste > 0) {
        // Obter o estado do teste
        $sql = "SELECT estadoSql FROM {$tipoTeste} WHERE id = $ordem_servico ORDER BY versao DESC LIMIT 1";
        $result = $ronn->query($sql);

        // Verifica se a consulta foi bem-sucedida
        if ($result) {
            $rowEstado = $result->fetch_assoc();
            $estado = isset($rowEstado['estadoSql']) ? $rowEstado['estadoSql'] : null;

            // Define a classe com base no estado
            switch ($estado) {
                case 0:
                    $class = "recem-gerado";
                    break;
                case 1:
                    $class = "estado-pendente";
                    break;
                case 2:
                    $class = "estado-finalizada";
                    break;
                default:
                    $class = "";
                    break;
            }
            // Exibir o teste com o estado e a classe correspondente como um botão
            echo "<tr>
                    <td>{$tipoTeste}</td>
                    <td><a href='relatorio_edits.php?ordem_servico={$ordem_servico}&tipo_teste={$tipoTeste}' class='button-highlight'>{$estado}</a></td>
                  </tr>";
        }
    }
}

$tiposTesteDestacados = [ 
    'analise_macrografica',
    'analise_metalografica',
    'analise_quimica',
    'impacto_charpy',
    'ensaio_achatamento',
    'ensaio_achatamento_reverso',
    'ensaio_dobramento_face_raiz_asme',
    'ensaio_dobramento_face_raiz_awsd1',
    'ensaio_dobramento_lateral_ASME',
    'ensaio_dobramento_lateral_AWSD1',
    'ensaio_durezaHRC',
    'ensaio_durezaHB',
    'ensaio_durezaHV',
    'ensaio_expansao',
    'ensaio_flangamento',
    'ensaio_tracao',
    'ensaio_tracao_solda_ASME_IX',
    
];

foreach ($tiposTesteDestacados as $tipoTeste) {
    exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);
}
?>
</table>
</body>
</html>