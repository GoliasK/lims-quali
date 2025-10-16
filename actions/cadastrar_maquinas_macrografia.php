<?php
// Inclua o arquivo de conexão com o banco de dados
require_once '../config.php';
$conn = connectToDatabase('maquinas');

// Consulta SQL para obter o máximo da coluna 'versao'
$query_numero_relatorio ="SELECT CODM FROM analise_macrografica ORDER BY versao_maquina DESC LIMIT 1;";
$result = $conn->query($query_numero_relatorio);
$row = $result->fetch_assoc();

function substituir_php_por_hifen($string) {
    return empty($string) ? '-' : $string;
}

// Exemplo de uso
$versao = $row['CODM']+1;
$Id = $row['CODM']+1;
$maquina_de_ensaio_universal = substituir_php_por_hifen($_POST['maquina_de_ensaio_universal']);
$modelo_maquina_de_ensaio = $_POST['modelo_maquina_de_ensaio'];
$certificado_de_calibracao_maquina_de_ensaio =  substituir_php_por_hifen($_POST['certificado_de_calibracao_maquina_de_ensaio']);
$paquimetro_universal =  substituir_php_por_hifen($_POST['paquimetro_universal']);
$certificado_de_calibracao_paquimetro_universal =  substituir_php_por_hifen($_POST['certificado_de_calibracao_paquimetro_universal']);
$termohigrometro =  substituir_php_por_hifen($_POST['termohigrometro']);
$certificado_de_calibracao_termohigrometro =  substituir_php_por_hifen($_POST['certificado_de_calibracao_termohigrometro']);

// Prepare a declaração SQL para inserir os dados no banco de dados
$campos = "CODM, versao_maquina, maquina_de_ensaio_universal, modelo_maquina_de_ensaio, certificado_de_calibracao_maquina_de_ensaio, paquimetro_universal, certificado_de_calibracao_paquimetro_universal, termohigrometro, certificado_de_calibracao_termohigrometro";
// Montando os placeholders para a instrução preparada
$placeholders = rtrim(str_repeat('?, ', substr_count($campos, ',') + 1), ', ');

// Preparando a instrução SQL
$stmt = $conn->prepare("INSERT INTO analise_macrografica ($campos) VALUES ($placeholders)");

// Vincule os parâmetros à declaração preparada
$stmt->bind_param(str_repeat('s', substr_count($campos, ',') + 1), 
    $Id, $versao, $maquina_de_ensaio_universal, $modelo_maquina_de_ensaio, $certificado_de_calibracao_maquina_de_ensaio, $paquimetro_universal, $certificado_de_calibracao_paquimetro_universal, $termohigrometro, $certificado_de_calibracao_termohigrometro);

// Execute a declaração preparada
if ($stmt->execute()) {
    echo "Dados inseridos com sucesso.";
} else {
    echo "Erro ao inserir os dados: " . $stmt->error;
}

// Feche a declaração preparada
$stmt->close();

$conn->close();

// Redirecione o usuário de volta para o formulário
// header("Location: cadastro_material.html");
exit();

?>
