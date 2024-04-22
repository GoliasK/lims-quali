<?php
session_start();
$ordem_servico = $_SESSION['ordem_servico'];

$servername = "localhost";
$username = "root";
$password = "";
$database = "cadastro";
$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo '1';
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
echo '2';

    // Conexão com o banco de dados
    $pdo = new PDO('mysql:host=localhost;dbname=relatorios', 'root', '');

    // Configura para lançar uma exceção em caso de erro
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Variável para armazenar a versão atual
    $versao = htmlspecialchars($_SESSION['versao']);
echo '3';

// Consulta SQL
$sql = "SELECT Limite_Resistencia, Limite_Escoamento, Alongamento, Reducao_Area, conclusao, comentarios, procediment, prioridade 
FROM ensaio_tracao 
WHERE ordem_servico = id 
ORDER BY versao DESC 
LIMIT 1";

// Preparar a consulta
$stmt = $pdo->prepare($sql);
// Bind do parâmetro
// Bind do parâmetro
$stmt->bindParam(':ordem_servico', $ordem_servico, PDO::PARAM_INT); // Corrigido o nome do parâmetro e adicionado ':' antes do nome do placeholder

echo '4';
// ta seguinte pra dar continuidade nisso eu vou precisar antes terminar de organizer o relatório em si, então é necessário terminar e finalizar o relatório inicial 








// // Executa a consulta
// $stmt->execute();

//     // Armazena o resultado da consulta em uma variável
//     $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
//     echo '4';
//     // Verifica se há resultados
//     if ($resultado) {
//         // Armazena o resultado na variável de sessão
//         $_SESSION['resultados_ensaio_tracao'] = $resultado;
//     } else {
//         echo "Nenhum resultado encontrado.";
//     }
//     echo '4';
// } catch(PDOException $e) {
//     echo "Erro ao executar a consulta: " . $e->getMessage();
//     // Encerra a conexão
//     $pdo = null;
// }

echo $versao;

// // Seção de saída dos resultados
// if ($resultado) {
//     foreach ($resultado as $row) {
//         echo $row['Limite_Resistencia'];
//         echo $row['Limite_Escoamento'];
//         echo $row['Alongamento'];
//         echo $row['Reducao_Area'];
//         echo $row['conclusao'];
//         echo $row['comentarios'];
//         echo $row['procediment'];
//         echo $row['prioridade'];
//     }
// } else {
//     echo "Nenhum resultado encontrado.";
// }
?>
