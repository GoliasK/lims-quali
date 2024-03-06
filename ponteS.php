<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<!-- <?php
require_once 'conectorS.php';

// Get the current year using the date function
$ano = date('Y');

// Assuming that the form has been submitted and the data is available in the $_POST superglobal array
$amostra = $_POST['amostra'];
$COD_CLIENTE = $_POST['COD_CLIENTE']; // COD_Cliente no banco de dado cliente
$prioridade = $_POST['prioridade'];
$tecnico_responsavel = $_POST['tecnico_responsavel'];

// Consulta para obter o número do relatório de outro banco de dados
$query_numero_relatorio = "SELECT id FROM cadastro.amostra ORDER BY id DESC LIMIT 1";
$resultado_numero_relatorio = mysqli_query($conn, $query_numero_relatorio);

if ($resultado_numero_relatorio && mysqli_num_rows($resultado_numero_relatorio) > 0) {
    $row = mysqli_fetch_assoc($resultado_numero_relatorio);
    $numero_relatorio = $row['id']; // Assuming that the column name is 'id'

    // Query SQL para inserir os dados na tabela solda
    $sql = "INSERT INTO solda (Ano, COD_CLIENTE, qualificacaoSoldadorInput, especificacaoProcedimentoInput, amostra, NumeroRelatorioLaboratorio, Cliente, TecnicoResponsavel)
            VALUES ('$ano', '$COD_CLIENTE', '$qualificacaoSoldadorInput', '$especificacaoProcedimentoInput', '$amostra', '$numero_relatorio', '$cliente', '$tecnico_responsavel')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    echo "Erro ao obter o número do relatório do outro banco de dados";
}

mysqli_close($conn);
?> -->