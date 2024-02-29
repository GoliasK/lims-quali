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

// // Get form data
if (isset($_POST['cliente'])) {
    $cliente = $_POST['cliente'];
} else {
    echo "Error: 'cliente' key not found in the POST data";
    exit;
}
$ano = date('Y');
$amostra = $_POST['amostra'];
$material = $_POST['material'];
$COD_CLIENTE = $_POST['COD_CLIENTE']; // COD_Cliente no banco de dado cliente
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
$qualificacao_soldador = $_POST['qualificacao_soldador']; // RQS
$especificacao_procedimento = $_POST['especificacao_procedimento']; // EPS
$tratamento_termico = $_POST['tratamento_termico'];
$analise_falhas = $_POST['analise_falhas'];
$prioridade = $_POST['prioridade'];
$tecnico_responsavel = $_POST['tecnico_responsavel'];

// Insert data into database
$sql = "INSERT INTO amostra (cliente, amostra, material, COD_CLIENTE, analise_metalografica, analise_quimica, ensaio_tracao, dureza_superficie, dureza_nucleo, microdureza, impacto_charpy_20, impacto_charpy_menos_20, analise_macrografica, ensaio_achatamento, ensaio_expansao, ensaio_flangamento, profundidade_camada, ensaio_corrosao, ensaio_dobramento, qualificacao_soldador, especificacao_procedimento, tratamento_termico, analise_falhas, prioridade, tecnico_responsavel) 
VALUES ('$cliente', '$amostra', '$material', '$COD_CLIENTE', '$analise_metalografica', '$analise_quimica', '$ensaio_tracao', '$dureza_superficie', '$dureza_nucleo', '$microdureza', '$impacto_charpy_20', '$impacto_charpy_menos_20', '$analise_macrografica', '$ensaio_achatamento', '$ensaio_expansao', '$ensaio_flangamento', '$profundidade_camada', '$ensaio_corrosao', '$ensaio_dobramento', '$qualificacao_soldador', '$especificacao_procedimento', '$tratamento_termico', '$analise_falhas', '$prioridade', '$tecnico_responsavel')";


    // Check if either qualificacao_soldador or especificacao_procedimento has a value greater than or equal to 1
    if ($qualificacao_soldador >= 1 || $especificacao_procedimento >= 1) {
        // Insert data into another table based on condition
        $other_sql = "INSERT INTO solda (ano, COD_CLIENTE, amostra, TecnicoResponsavel, qualificacao_soldador, especificacao_procedimento)
        VALUES ('$ano', '$COD_CLIENTE', '$amostra', '$tecnico_responsavel', $qualificacao_soldador, $especificacao_procedimento)";    echo "Data inserted into other table successfully";
      } elseif ($conn->errno) { // If there was an error during the insertion into the solda table
        echo "Error inserting data into other table: " . $conn->error;
    } else {
        echo "New record SQL created successfully";
    }

// Close database connection
$conn->close();


?>
