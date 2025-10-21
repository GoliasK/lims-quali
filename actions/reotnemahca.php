<?php
session_start();
ini_set('default_charset', 'UTF-8');

require_once '../config.php';

$ordem_servico = $_SESSION['ordem_servico'] ?? 0;
$COD = $_SESSION['cliente'] ?? '';
$versao = $_SESSION['versao'] ?? '';

$dbRelatorios = connectToDatabase('relatorios');

$sql_revisao = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia, 
                       ensaio_achatamento_reverso, image_path 
                FROM ensaio_achatamento_reverso 
                WHERE id = ?";

$stmt = $dbRelatorios->prepare($sql_revisao);
$stmt->bind_param("i", $ordem_servico);
$stmt->execute();
$result_revisao = $stmt->get_result();

$revisao = 0;
$sequencia = 1;
$ensaio_achatamento_reverso = '';
$image_path = '';

if ($row = $result_revisao->fetch_assoc()) {
    $ensaio_achatamento_reverso = $row['ensaio_achatamento_reverso'];
    $image_path = $row['image_path'];
    $revisao = ($row['max_revisao'] <= 1) ? 0 : 0;
    $sequencia = ($row['max_sequencia'] !== null) ? $row['max_sequencia'] + 1 : 1;
}

$target_dir = "../image-app/uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$ano = date("y");
$cliente_id = str_pad($_SESSION['cliente_id'] ?? '0', 4, "0", STR_PAD_LEFT);
$os = str_pad($_SESSION['id'] ?? '0', 4, "0", STR_PAD_LEFT);
$cod_teste = "06";
$num_relatorio = "$ano.$cliente_id.$os.$cod_teste.R0$revisao";

$responsavel = $_POST['responsavel'] ?? '';
$conclusao = $_POST['conclusao'] ?? '';
$comentarios = $_POST['comentarios'] ?? '';
$procediment = $_POST['procediment'] ?? '';
$prioridade1 = $_POST['prioridade1'] ?? '';
$prioridade2 = $_POST['prioridade2'] ?? '';
$prioridade3 = $_POST['prioridade3'] ?? '';
$prioridade4 = $_POST['prioridade4'] ?? '';
$endereco = $_SESSION['END_EMPRESA'] ?? '';

$procediment_ = '';
$prioridade_1 = '';
$prioridade_2 = '';
$prioridade_3 = '';
$prioridade_4 = '';

// Your switch logic here...

if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
    $tmp_name = $_FILES["image"]["tmp_name"];
    $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . $num_relatorio . "-01." . $imageFileType;
    if (move_uploaded_file($tmp_name, $target_file)) {
        $image_path = $target_file;
    }
}

$image1_date = '';
if (!empty($image_path) && file_exists($image_path)) {
    $image1_date = base64_encode(file_get_contents($image_path));
}

$id = $_SESSION['id'] ?? 0;
$estadoSql = 1;

$sql_insert = "INSERT INTO ensaio_achatamento_reverso (sequencia, responsavel, COD, conclusao, comentarios, image_path, estadoSql, versao, id, ensaio_achatamento_reverso, revisao, id_cod, num_relatorio, procediment, prioridade1, prioridade2, prioridade3, prioridade4, endereco, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt_insert = $dbRelatorios->prepare($sql_insert);
$stmt_insert->bind_param("issssssisiiissssssssssss", $sequencia, $responsavel, $COD, $conclusao, $comentarios, $image_path, $estadoSql, $versao, $id, $ensaio_achatamento_reverso, $revisao, $cliente_id, $num_relatorio, $procediment, $prioridade1, $prioridade2, $prioridade3, $prioridade4, $endereco, $procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4);

if (!$stmt_insert->execute()) {
    error_log("Erro ao inserir dados em ensaio_achatamento_reverso: " . $stmt_insert->error);
}

// ... (rest of your machine data fetching logic) ...

$dbRelatorios->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gerar PDF Achatamento Reverso</title>
</head>
<body>
  <div id="header" style="display:none;">
    <img src="../img/logo.png" alt="Logo da Empresa" id="imagem_logo">
    <img src="../img/QRcode.jpg" alt="QRcode" id="imagem_QRcode">
  </div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
  <script>
    function gerarPDF(imagemData) {
        var doc = new jsPDF();
        // ... (Your full jsPDF generation logic here, using imagemData)
        doc.setFontSize(9);
        doc.addImage(imagemData, 'JPEG', 55, 100, 90, 75);
        // ... (rest of the logic)
        var num_relatorio = <?php echo json_encode($num_relatorio); ?>;
        doc.save(num_relatorio + '.pdf');
    }

    document.addEventListener('DOMContentLoaded', function() {
        var image1_date = '<?php echo $image1_date; ?>';
        if (image1_date) {
            gerarPDF('data:image/jpeg;base64,' + image1_date);
        }
    });
  </script>
</body>
</html>