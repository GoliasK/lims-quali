<?php
session_start();

$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "maquinas";

// Conectar ao banco de dados
$ronn = new mysqli($servername, $username, $password, $database);
if ($ronn->connect_error) {
    die("Falha na conexão com o banco de dados: " . $ronn->connect_error);
}

// Array com os nomes válidos (deve ser em minúsculas, conforme seus nomes de tabela)
$tabelasValidas = [
    'analise_macrografica',
    'analise_metalografica',
    'analise_quimica',
    'ensaio_achatamento_reverso',
    'ensaio_dobramento_face_raiz_asme',
    'ensaio_dobramento_lateral_asme',
    'ensaio_durezahb',
    'ensaio_durezahrc',
    'ensaio_durezahv',
    'ensaio_expansao',
    'ensaio_flangamento',
    'ensaio_tracao',
    'ensaio_tracao_solda_asme_ix',
    'impacto_charpy'
];

// Verifica se o usuário escolheu uma tabela válida
if (!isset($_GET['tabela']) || !in_array($_GET['tabela'], $tabelasValidas)) {
    die("Erro: Tabela inválida ou não especificada.");
}

// Recebe e sanitiza o nome da tabela
$tabela = $_GET['tabela'];
$tabelaSeguro = preg_replace('/[^a-zA-Z0-9_]/', '', $tabela);

// Consulta SQL para buscar o estado na tabela escolhida
$sql = "SELECT estadoSql FROM $tabelaSeguro LIMIT 1";
$result = $ronn->query($sql);

if ($result === false) {
    die("Erro na consulta SQL: " . $ronn->error);
}

$estadoSql = "N/A";
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $estadoSql = isset($row['estadoSql']) ? $row['estadoSql'] : "N/A";
}

// Exibe os dados em uma tabela
echo "<table border='1'>";
echo "<tr><th>Teste</th><th>Estado</th></tr>";
echo "<tr><td><a href='maquina_teste.php?tipo_teste={$tabelaSeguro}&tabela={$tabelaSeguro}'>{$tabelaSeguro}</a></td><td>{$estadoSql}</td></tr>";
echo "</table>";

// Fechar conexão
$ronn->close();
?>
