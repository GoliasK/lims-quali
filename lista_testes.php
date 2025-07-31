<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste de Destacar Opções</title>
    <link rel="stylesheet" href="././css/stylec.css">
    <link rel='stylesheet' href='style.css'>
</head>
<body>
<?php
session_start();

echo "<header class='cabecalho'>";
            echo "<nav class='cabecalho__menu'>";
                echo "<a class='cabecalho__menu__link' href='index.html'>Home</a>";
                echo "<a class='cabecalho__menu__link' href='cadastro.html'>Cadastro</a>";
                echo "<a class='cabecalho__menu__link' href='banco-de-dados.html'>Banco de dados</a>";
                echo "<a class='cabecalho__menu__link' href='editar.html'> Editar Amostras</a>";
                echo "<a class='cabecalho__menu__link btn' href='selecionaros.html'>Relatórios</a>";

            echo "</nav>";
echo "</header>";   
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

// Primeira conexão e consulta à tabela 'amostra'
$stmtc = $conn->prepare("SELECT id, cliente, amostra, material, fornecedor, cliente_id, data_entrada, data_prevista FROM amostra WHERE id=? ORDER BY versao DESC LIMIT 1");
$stmtc->bind_param("i", $ordem_servico);
$stmtc->execute();
$stmtc->bind_result($id, $cliente, $amostra, $material, $fornecedor, $cliente_id, $data_entrada, $data_prevista);
$stmtc->fetch();
$stmtc->close();

// Conectar ao banco de dados 'cliente'
$database = "cliente";
$gonn = new mysqli($servername, $username, $password, $database);
if ($gonn->connect_error) {
    die("Falha na conexão com o banco de dados 'cliente': " . $gonn->connect_error);
}

// Segunda consulta para buscar o endereço do cliente usando o cliente_id
   $stmt2 = $gonn->prepare("
        SELECT * FROM clientes 
        WHERE COD_CLIENTE = ? 
          AND versao = (
              SELECT MAX(versao) FROM clientes WHERE COD_CLIENTE = ?
          )
    ");
    $stmt2->bind_param("ss", $cliente_id, $cliente_id);

    $stmt2->execute();
    $result = $stmt2->get_result();
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $endereco = $row['END_EMPRESA'];
} else {
    $endereco = "Endereço não encontrado";
    }

// Armazenar os dados na sessão
$_SESSION['id'] = $id;
$_SESSION['versao'] = $versao;
$_SESSION['cliente'] = $cliente;
$_SESSION['amostra'] = $amostra;
$_SESSION['fornecedor'] = $fornecedor;
$_SESSION['material'] = $material;
$_SESSION['cliente_id'] = $cliente_id;
$_SESSION['data_entrada'] = $data_entrada;
$_SESSION['data_prevista'] = $data_prevista;
$_SESSION['END_EMPRESA'] = $endereco;

echo " Esse é o endereço   " . $_SESSION['END_EMPRESA'];
// COD_CLIENTE
// Endereco
// versao
// COD
// TELEFONE_1
// TELEFONE_2
// TELEFONE_3
// TELEFONE_4
// CNPJ
// IE
// EMAIL
// END_EMPRESA 
// END_CORRESPONDENCIA


// Definir os tipos de teste em um array
$tiposTeste = [
    'analise_macrografica',
    'analise_metalografica',
    'analise_quimica',
    'impacto_charpy',
    'ensaio_achatamento',
    'ensaio_achatamento_reverso',
    'ensaio_dobramento_face_raiz_asme',
    'ensaio_dobramento_lateral_ASME',
    'ensaio_durezaHRC',
    'ensaio_durezaHB',
    'ensaio_durezaHV',
    'ensaio_expansao',
    'ensaio_flangamento',
    'ensaio_tracao',
    'ensaio_tracao_solda_ASME_IX',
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
echo "<tr><th>Lista de testes</th><th>Estado</th></tr>";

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



// Fechar conexões

$conn->close();
$ronn->close();
?>
</body>
</html>
