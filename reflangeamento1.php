<!-- esse php é voltado para gerar o pdf, de preferencia que ele funcione como uma coisa necessária para o php, pois ele é um php, e não um html.
já que considerando que esse site está funcionando, e ainda recebendo variavel de php mesmo assim  -->

<?php
session_start();
$ordem_servico = isset($_SESSION['ordem_servico']) ? $_SESSION['ordem_servico'] : null;
ini_set('default_charset', 'UTF-8');
$COD = isset($_SESSION['cliente']) ? $_SESSION['cliente'] : null; 
$versao = isset($_SESSION['versao']) ? $_SESSION['versao'] : null;

if (!$ordem_servico || !$COD) {
    die("Erro: Variáveis de sessão não estão definidas.");
}

echo 'cliente ' . htmlspecialchars($COD) . '<br>';
echo htmlspecialchars($versao) . '<br>';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "relatorios";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

$sql_revisao = "SELECT MAX(revisao) AS max_revisao, ensaio_flangamento, image1_path, image2_path FROM ensaio_flangamento WHERE id = ?";
$stmt = $conn->prepare($sql_revisao);
$stmt->bind_param("s", $ordem_servico);
$stmt->execute();
$result_revisao = $stmt->get_result();

if ($result_revisao) {
    $row = $result_revisao->fetch_assoc();
    $max_revisao = $row['max_revisao'] !== null ? $row['max_revisao'] + 1 : 1;
    $ensaio_flangamento = $row['ensaio_flangamento'];
    $image1_path = isset($row['image1_path']) ? $row['image1_path'] : '';
    $image2_path = isset($row['image2_path']) ? $row['image2_path'] : '';
    $revisao = $max_revisao;
} else {
    echo "Erro ao executar a consulta: " . $conn->error;
}

echo "se houver um caminho :" . htmlspecialchars($image1_path) . '<br>';

$target_dir = 'image-app/uploads/';
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
    echo "The uploads directory was created.";
} else {
    echo "The uploads directory already exists.";
}

if (!is_writable($target_dir)) {
    die("The uploads directory is not writable.");
} else {
    echo "The uploads directory is writable.";
}

$ano = date("y");
$cliente_id = str_pad($_SESSION['cliente_id'], 4, "0", STR_PAD_LEFT);
$os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT);
$cod_teste = "13";
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";

$conclusao = isset($_POST['conclusao']) ? $_POST['conclusao'] : '';
$comentarios = isset($_POST['comentarios']) ? $_POST['comentarios'] : '';
$procediment = isset($_POST['procediment']) ? $_POST['procediment'] : '';
$prioridade1 = isset($_POST['prioridade1']) ? $_POST['prioridade1'] : '';
$prioridade2 = isset($_POST['prioridade2']) ? $_POST['prioridade2'] : '';
$prioridade3 = isset($_POST['prioridade3']) ? $_POST['prioridade3'] : '';
$prioridade4 = isset($_POST['prioridade4']) ? $_POST['prioridade4'] : '';
$endereco = isset($_POST['endereco']) ? $_POST['endereco'] : '';

echo $num_relatorio . '<br>';
echo "conclusao: " . htmlspecialchars($conclusao) . "<br>";
echo "comentarios: " . htmlspecialchars($comentarios) . "<br>";
echo "procedimento: " . htmlspecialchars($procediment) . "<br>";
echo "ensaio_flangamento: " . htmlspecialchars($ensaio_flangamento) . "<br>";
echo "Codigo: " . htmlspecialchars($cliente_id) . "<br>";

$estadoSql = 1;
$procediment_ = '';
$prioridade_1 = '';
$prioridade_2 = '';
$prioridade_3 = '';
$prioridade_4 = '';

switch ($procediment) {
    case 1:
        $procediment_ = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.";
        break;
    case 2:
        $procediment_ = "ASTM E 3 e ASTM E 112.";
        break;
    case 3:
        $procediment_ = "3";
        break;
    case 4:
        $procediment_ = "4";
        break;
    case 5:
        $procediment_ = "5";
        break;
    default:
        echo " ";
        break;
}

function handleFileUpload($file, $num_relatorio, $index) {
    global $target_dir;
    $tmp_name = $file["tmp_name"];
    $fileType = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . $num_relatorio . "-0" . $index . "." . $fileType;

    if (!move_uploaded_file($tmp_name, $target_file)) {
        echo "Sorry, there was an error uploading your file.";
        return null;
    }
    return $target_file;
}

$image1_path = handleFileUpload($_FILES["image1"], $num_relatorio, 1);
$image2_path = handleFileUpload($_FILES["image2"], $num_relatorio, 2);

$image1_date = base64_encode(file_get_contents($image1_path));
$image2_date = base64_encode(file_get_contents($image2_path));

$sql_insert = "INSERT INTO ensaio_flangamento (COD, conclusao, comentarios, image1_path, image2_path, estadoSql, versao, id, ensaio_flangamento, revisao, id_cod, num_relatorio, procediment, prioridade1, prioridade2, prioridade3, prioridade4, endereco, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt_insert = $conn->prepare($sql_insert);
$stmt_insert->bind_param("sssssssssssssssssssss", $COD, $conclusao, $comentarios, $image1_path, $image2_path, $estadoSql, $versao, $_SESSION['id'], $ensaio_flangamento, $revisao, $cliente_id, $num_relatorio, $procediment, $prioridade1, $prioridade2, $prioridade3, $prioridade4, $endereco, $procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4);

if ($stmt_insert->execute()) {
    echo "Dados inseridos com sucesso!";
} else {
    echo "Erro ao inserir dados: " . $conn->error;
}

$conn->close();
?>
<div id="header">
    <img src="http://localhost/img/logo.png" alt="Logo da Empresa" id="imagem_logo" style="display:none;">
    <img src="http://localhost/img/QRcode.jpg" alt="QRcode" id="imagem_QRcode" style="display:none;">
    <h1>Gerar PDF</h1>
</div>
<input type="file" id="imagem_usuario" onchange="converterImagem()">
<div id="apresentar-imagem"></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
<script>
    function converterImagem() {
        // JavaScript code for image conversion
    }
</script>
</body>
</html>
