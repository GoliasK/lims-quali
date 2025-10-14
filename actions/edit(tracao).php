<?php
session_start();
$ordem_servico = $_SESSION['ordem_servico'];

require_once '../config.php';
$conn = connectToDatabase('cadastro');
echo '1';
$ronn = connectToDatabase('relatorios');

$monn = connectToDatabase('material');
echo '2';

    // Conexão com o banco de dados (já estabelecida como $ronn)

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
$stmt = $ronn->prepare($sql);
// Bind do parâmetro
// Bind do parâmetro
$stmt->bind_param('i', $ordem_servico); // Using mysqli bind_param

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
