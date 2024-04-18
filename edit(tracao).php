<?php
session_start();
$ordem_servico = $_POST['ordem_servico'];

$servername = "localhost";
$username = "root";
$password = "";
$database = "cadastro";
$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$database_relatorios = "relatorios";
$ronn = new mysqli($servername, $username, $password, $database_relatorios);

if ($ronn->connect_error) {
    die("Falha na conexão com o banco de dados 'relatorios': " . $ronn->connect_error);
}

$database_material = "material";
$port = 3306;
$monn = new mysqli($servername, $username, $password, $database_material, $port);

if ($monn->connect_error) {
    die("Falha na conexão com o banco de dados 'material': " . $monn->connect_error);
}

try {
    // Conexão com o banco de dados
    $pdo = new PDO('mysql:host=localhost;dbname=relatorios', 'root', '');

    // Configura para lançar uma exceção em caso de erro
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Variável para armazenar a versão atual
    $versao = htmlspecialchars($_SESSION['versao']);

    // Consulta SQL
    $sql = "SELECT Limite_Resistencia, Limite_Escoamento, Alongamento, Reducao_Area, conclusao, comentarios, procediment, prioridade FROM ensaio_tracao WHERE ordem_servico = :ordem_servico AND versao = :versao ORDER BY versao DESC LIMIT 1";

    // Preparar a consulta
    $stmt = $pdo->prepare($sql);

    // Bind dos parâmetros
    $stmt->bindParam(':ordem_servico', $ordem_servico);
    $stmt->bindParam(':versao', $versao);

    // Executa a consulta
    $stmt->execute();

    // Armazena o resultado da consulta em uma variável
    $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Verifica se há resultados
    if ($resultado) {
        // Armazena o resultado na variável de sessão
        $_SESSION['resultados_ensaio_tracao'] = $resultado;
    } else {
        echo "Nenhum resultado encontrado.";
    }
} catch(PDOException $e) {
    echo "Erro ao executar a consulta: " . $e->getMessage();
}

echo $versao;
// o probla agora está sendo definido como nessa lunh, porpvavlenre se vc não =
// Seção de saída dos resultados
if ($resultado) {
    foreach ($resultado as $row) {
        echo $row['Limite_Resistencia'];
        echo $row['Limite_Escoamento'];
        echo $row['Alongamento'];
        echo $row['Reducao_Area'];
        echo $row['conclusao'];
        echo $row['comentarios'];
        echo $row['procediment'];
        echo $row['prioridade'];
    }
} else {
    echo "Nenhum resultado encontrado.";
}
?>
