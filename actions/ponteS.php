<?php
session_start();
require_once '../config.php';

// Conexão com o banco de dados 'solda'
$conn_solda = connectToDatabase('solda');

// Conexão com o banco de dados 'cadastro'
$conn_cadastro = connectToDatabase('cadastro');

// Get the current year using the date function
$ano = date('Y');

// Assuming that the form has been submitted and the data is available in the $_POST superglobal array
$amostra = $_POST['amostra'];
$cliente_id = $_POST['cliente_id']; // cliente_id no banco de dado cliente
$prioridade = $_POST['prioridade'];
$tecnico_responsavel = $_POST['tecnico_responsavel'];
$qualificacaoSoldadorInput = $_POST['qualificacaoSoldadorInput'];
$especificacaoProcedimentoInput = $_POST['especificacaoProcedimentoInput'];
$cliente = $_POST['cliente'];


// Consulta para obter o número do relatório de outro banco de dados
$query_numero_relatorio = "SELECT id FROM amostra ORDER BY id DESC LIMIT 1";
$stmt_relatorio = $conn_cadastro->prepare($query_numero_relatorio);
$stmt_relatorio->execute();
$result_relatorio = $stmt_relatorio->get_result();


if ($result_relatorio && $result_relatorio->num_rows > 0) {
    $row = $result_relatorio->fetch_assoc();
    $numero_relatorio = $row['id']; // Assuming that the column name is 'id'

    // Query SQL para inserir os dados na tabela solda
    $sql = "INSERT INTO solda (Ano, cliente_id, RQS, EPS, amostra, Sequencia, Cliente, TecnicoResponsavel)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt_solda = $conn_solda->prepare($sql);
    $stmt_solda->bind_param("sissssss", $ano, $cliente_id, $qualificacaoSoldadorInput, $especificacaoProcedimentoInput, $amostra, $numero_relatorio, $cliente, $tecnico_responsavel);

    if ($stmt_solda->execute()) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $stmt_solda->error;
    }
    $stmt_solda->close();
} else {
    echo "Erro ao obter o número do relatório do outro banco de dados";
}

$stmt_relatorio->close();
$conn_solda->close();
$conn_cadastro->close();
?>