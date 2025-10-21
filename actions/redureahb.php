<?php
session_start();
ini_set('default_charset', 'UTF-8');

require_once '../config.php';

$ordem_servico = $_SESSION['ordem_servico'] ?? 0;
$COD = $_SESSION['cliente'] ?? '';
$versao = $_SESSION['versao'] ?? '';

$conn = connectToDatabase('relatorios');

$sql_revisao = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia, ensaio_durezahb  
                FROM ensaio_durezahb 
                WHERE id = ?";

$stmt = $conn->prepare($sql_revisao);
$stmt->bind_param("i", $ordem_servico);
$stmt->execute();
$result_revisao = $stmt->get_result();

$revisao = 0;
$sequencia = 1;
$ensaio_durezahb = '';

if ($row = $result_revisao->fetch_assoc()) {
    $ensaio_durezahb = $row['ensaio_durezahb'];
    $revisao = ($row['max_revisao'] <= 1) ? 0 : 0;
    $sequencia = ($row['max_sequencia'] !== null) ? $row['max_sequencia'] + 1 : 1;
}

$ano = date("y");
$cliente_id = str_pad($_SESSION['cliente_id'] ?? '0', 4, "0", STR_PAD_LEFT);
$os = str_pad($_SESSION['id'] ?? '0', 4, "0", STR_PAD_LEFT);
$cod_teste = "10";
$num_relatorio = "$ano.$cliente_id.$os.$cod_teste.R0$revisao";

$responsavel = $_POST['responsavel'] ?? '';
$nucleo1 = $_POST['nucleo1'] ?? '';
$nucleo2 = $_POST['nucleo2'] ?? '';
$nucleo3 = $_POST['nucleo3'] ?? '';
$nucleom = $_POST['nucleom'] ?? '';
$nponton = $_POST['nponton'] ?? '';
$sponton = $_POST['sponton'] ?? '';
$endereco = $_SESSION['END_EMPRESA'] ?? '';
$conclusao = $_POST['conclusao'] ?? '';
$superficie1 = $_POST['superficie1'] ?? '';
$superficie2 = $_POST['superficie2'] ?? '';
$superficie3 = $_POST['superficie3'] ?? '';
$superficiem = $_POST['superficiem'] ?? '';
$comentarios = $_POST['comentarios'] ?? '';
$procediment = $_POST['procediment'] ?? '';
$prioridade1 = $_POST['prioridade1'] ?? '';
$prioridade2 = $_POST['prioridade2'] ?? '';
$prioridade3 = $_POST['prioridade3'] ?? '';
$prioridade4 = $_POST['prioridade4'] ?? '';

$procediment_ = '';
$prioridade_1 = '';
$prioridade_2 = '';
$prioridade_3 = '';
$prioridade_4 = '';

// Your switch logic here...

$estadoSql = 1;
$id = $_SESSION['id'] ?? 0;

$sql_insert = "INSERT INTO ensaio_durezahb (sequencia, responsavel, COD, conclusao, comentarios, estadoSql, versao, id, ensaio_durezahb, revisao, id_cod, num_relatorio, procediment, prioridade1, prioridade2, prioridade3, prioridade4, endereco, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4, nucleo1, nucleo2, nucleo3, nucleom, nponton, superficie1, superficie3, superficiem, sponton, superficie2)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt_insert = $conn->prepare($sql_insert);
$stmt_insert->bind_param("issssisiiisssssssssssssssssssss", 
    $sequencia, $responsavel, $COD, $conclusao, $comentarios, $estadoSql, $versao, $id, $ensaio_durezahb, $revisao, $cliente_id, $num_relatorio, $procediment, $prioridade1, $prioridade2, $prioridade3, $prioridade4, $endereco, $procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4, $nucleo1, $nucleo2, $nucleo3, $nucleom, $nponton, $superficie1, $superficie3, $superficiem, $sponton, $superficie2
);

if (!$stmt_insert->execute()) {
    error_log("Erro ao inserir dados em ensaio_durezahb: " . $stmt_insert->error);
}

// ... (rest of your machine data fetching logic) ...

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gerar PDF Dureza HB</title>
</head>
<body>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
        var doc = new jsPDF();
        // ... (Your full jsPDF generation logic here)
        var num_relatorio = <?php echo json_encode($num_relatorio); ?>;
        doc.save(num_relatorio + '.pdf');
    });
  </script>
</body>
</html>