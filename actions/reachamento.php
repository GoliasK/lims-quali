<?php
session_start();
ini_set('default_charset', 'UTF-8');

require_once '../config.php';

$ordem_servico = $_SESSION['ordem_servico'] ?? 0;
$COD = $_SESSION['cliente'] ?? '';
$versao = $_SESSION['versao'] ?? '';

$conn = connectToDatabase('relatorios');

$sql_revisao = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia, ensaio_achatamento, image1_path, image2_path 
                FROM ensaio_achatamento 
                WHERE id = ?";

$stmt = $conn->prepare($sql_revisao);
$stmt->bind_param("i", $ordem_servico);
$stmt->execute();
$result_revisao = $stmt->get_result();

$revisao = 0;
$sequencia = 1;
$ensaio_achatamento = '';
$image1_path = '';
$image2_path = '';

if ($result_revisao && $row = $result_revisao->fetch_assoc()) {
    $ensaio_achatamento = $row['ensaio_achatamento'];
    $image1_path = $row['image1_path'];
    $image2_path = $row['image2_path'];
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
$cod_teste = "05";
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

// Switch statements for procedures
// ... (Your switch logic remains the same)

// Handle file uploads
function upload_image($file_key, $target_dir, $num_relatorio, $suffix) {
    if (isset($_FILES[$file_key]) && $_FILES[$file_key]["error"] == 0) {
        $tmp_name = $_FILES[$file_key]["tmp_name"];
        $imageFileType = strtolower(pathinfo($_FILES[$file_key]["name"], PATHINFO_EXTENSION));
        $target_file = $target_dir . $num_relatorio . $suffix . "." . $imageFileType;
        if (move_uploaded_file($tmp_name, $target_file)) {
            return $target_file;
        }
    }
    return null;
}

$new_image1_path = upload_image('image1', $target_dir, $num_relatorio, "-01");
if ($new_image1_path) $image1_path = $new_image1_path;

$new_image2_path = upload_image('image2', $target_dir, $num_relatorio, "-02");
if ($new_image2_path) $image2_path = $new_image2_path;

$image1_date = '';
if (!empty($image1_path) && file_exists($image1_path)) {
    $image1_date = base64_encode(file_get_contents($image1_path));
}

$image2_date = '';
if (!empty($image2_path) && file_exists($image2_path)) {
    $image2_date = base64_encode(file_get_contents($image2_path));
}

$id = $_SESSION['id'] ?? 0;
$estadoSql = 1;

$sql_insert = "INSERT INTO ensaio_achatamento (sequencia, responsavel, COD, conclusao, comentarios, image1_path, image2_path, estadoSql, versao, id, ensaio_achatamento, revisao, id_cod, num_relatorio, procediment, prioridade1, prioridade2, prioridade3, endereco, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt_insert = $conn->prepare($sql_insert);
$stmt_insert->bind_param("issssssiisiiisssssssss", 
    $sequencia, $responsavel, $COD, $conclusao, $comentarios, $image1_path, $image2_path, $estadoSql, $versao, $id, $ensaio_achatamento, $revisao, $cliente_id, $num_relatorio, $procediment, $prioridade1, $prioridade2, $prioridade3, $endereco, $procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4
);

if (!$stmt_insert->execute()) {
    error_log("Erro ao inserir dados em ensaio_achatamento: " . $stmt_insert->error);
}

// ... (rest of the machine data fetching logic) ...

$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gerar PDF Achatamento</title>
</head>
<body>
  <div id="header" style="display:none;">
    <img src="../img/logo.png" alt="Logo da Empresa" id="imagem_logo">
    <img src="../img/QRcode.jpg" alt="QRcode" id="imagem_QRcode">
  </div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
  <script>
    function gerarPDF(imagem1Data, imagem2Data) {
        var doc = new jsPDF();
        // ... (Your full jsPDF generation logic here, using imagem1Data and imagem2Data)
        doc.setFontSize(9);
        doc.addImage(imagem1Data, 'JPEG', 15, 100, 85, 75);
        doc.addImage(imagem2Data, 'JPEG', 110, 100, 85, 75);
        // ... (rest of the logic)
        var num_relatorio = <?php echo json_encode($num_relatorio); ?>;
        doc.save(num_relatorio + '.pdf');
    }

    document.addEventListener('DOMContentLoaded', function() {
        var image1_date = '<?php echo $image1_date; ?>';
        var image2_date = '<?php echo $image2_date; ?>';
        if (image1_date && image2_date) {
            gerarPDF('data:image/jpeg;base64,' + image1_date, 'data:image/jpeg;base64,' + image2_date);
        }
    });
  </script>
</body>
</html>