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
$endereco = isset($_SESSION['END_EMPRESA']) ? $_SESSION['END_EMPRESA'] : '';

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
<table>
                    <th>CP's</th>
                    <th>Tipo de Dobramento</th>
                    <th>Dimensões (mm)</th>
                    <th>Diâmetro do cutelo (mm)</th>
                    <th>Distáncia entre apoios (mm) </th>
                    <th>Ángulo de Dobramento (°) </th>
                    <th>Comentários</th>
                </tr>
                <tr>
        <tr>
        <th>CP<input type="number"  id="dlc1"     name="dlc1"        maxlength="6" placeholder="-" step="0.001"    max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th><input   type="text"    id="tipo_dobramento1" name="tipo_dobramento1" maxlength="10" placeholder="-" step="0.001"        ></td>
        <th>
        <input type="number" style="width: 20%; margin-right: 5px;" id="nlargcp1" name="largcp1" placeholder="larg"   maxlength="7" step="0.001"    max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> X
        <input type="number" style="width: 20%; margin: 5px;"       id="ncompcp1" name="compcp1" placeholder="comp"   maxlength="7" step="0.001"    max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> X
        <input type="number" style="width: 20%; margin-left:  5px;" id="naltcp1"  name="altcp1"  placeholder="altura" maxlength="7" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        
        </th> 
        <th><input type="number" id="diamecut1"   name="diamecut1"   maxlength="7"      placeholder="mm" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th><input type="number" id="distapoio1"  name="distapoio1"  maxlength="7"      placeholder="mm" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th><input type="number" id="Angapoio1"   name="Angapoio1"   maxlength="7"      placeholder="mm" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th>Apresenta descontinuidades:<input type="text" id="comentarios1"   name="comentarios1"  maxlength="20" placeholder="-" step="0.001"></td>
    </tr>

    <tr>
        <th>CP<input type="number" id="dlc2"      name="dlc2"        maxlength="6"      placeholder="-" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th><input   type="text"   id="tipo_dobramento2" name="tipo_dobramento2" maxlength="10"  placeholder="-" step="0.001"></td>
        <th>
        <input type="number" style="width: 20%; margin-right: 5px;" id="nlargcp2" name="largcp2" maxlength="7"  placeholder="larg" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> X
        <input type="number" style="width: 20%; margin: 5px;"       id="ncompcp2" name="compcp2" maxlength="7"  placeholder="comp" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> X
        <input type="number" style="width: 20%; margin-left:  5px;" id="naltcp2"  name="altcp2"  maxlength="7"  placeholder="altura" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        </th> 
        <th><input type="number" id="diamecut2"   name="diamecut2"   maxlength="7"  placeholder="-" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th><input type="number" id="distapoio2"  name="distapoio2"  maxlength="7"  placeholder="-" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th><input type="number" id="Angapoio2"   name="Angapoio2"   maxlength="7"  placeholder="-" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th>Apresenta descontinuidades:<input type="text" id="comentarios2"   name="comentarios2"   maxlength="20"   placeholder="-" step="0.001"></td>
    </tr>
    <tr>
        <th>CP<input type="number" id="dlc3"      name="dlc3"        maxlength="6"  placeholder="-" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th><input   type="text"   id="tipo_dobramento3" name="tipo_dobramento3" maxlength="10"  placeholder="-" step="0.001" ></td>
        <th>
        <input type="number" style="width: 20%; margin-right: 5px;" id="nlargcp3" name="largcp3" maxlength="7"  placeholder="larg" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> X
        <input type="number" style="width: 20%; margin: 5px;"       id="ncompcp3" name="compcp3" maxlength="7"  placeholder="comp" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> X
        <input type="number" style="width: 20%; margin-left:  5px;" id="naltcp3"  name="altcp3"  maxlength="7"  placeholder="altura" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        </th> 
        <th><input type="number" id="diamecut3"   name="diamecut3"   maxlength="7"  placeholder="-" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th><input type="number" id="distapoio3"  name="distapoio3"  maxlength="7"  placeholder="-" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th><input type="number" id="Angapoio3"   name="Angapoio3"   maxlength="7"  placeholder="-" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th>Apresenta descontinuidades:<input type="text" id="comentarios3"   name="comentarios3"   maxlength="20"   placeholder="-" step="0.001"></td>
    </tr>
    <tr>
        <th>CP<input type="number" id="dlc4"      name="dlc4"        maxlength="6"   placeholder="-" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th><input   type="text"   id="tipo_dobramento4" name="tipo_dobramento4" maxlength="10"   placeholder="-" step="0.001" ></td>
        <th>
        <input type="number" style="width: 20%; margin-right: 5px;" id="nlargcp4" name="largcp4" maxlength="7"  placeholder="larg" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> X
        <input type="number" style="width: 20%; margin: 5px;"       id="ncompcp4" name="compcp4" maxlength="7"  placeholder="comp" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> X
        <input type="number" style="width: 20%; margin-left:  5px;" id="naltcp4"  name="altcp4"  maxlength="7"  placeholder="altura" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        </th> 
        <th><input type="number" id="diamecut4"   name="diamecut4"   maxlength="7"   placeholder="-" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th><input type="number" id="distapoio4"  name="distapoio4"  maxlength="7"   placeholder="-" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th><input type="number" id="Angapoio4"   name="Angapoio4"   maxlength="7"   placeholder="-" step="0.001"max="9999.99" 
        oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>
        <th>Apresenta descontinuidades:<input type="text" id="comentarios4"   name="comentarios4"   maxlength="20"   placeholder="-" step="0.001"></th>
    </tr>
</table>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
<script>
    function converterImagem() {
        // JavaScript code for image conversion
    }
</script>
</body>
</html>

function drawCenteredText(doc, text, xCenter, y) {
    const textWidth = doc.getTextWidth(text);
    const startX = xCenter - (textWidth / 2);
    doc.text(text, startX, y);
}
<?php if (is_filled($dlc1) || is_filled($tipo_dobramento1) || is_filled($largcp1) || is_filled($compcp1) || is_filled($altcp1) || is_filled($diamecut1) || is_filled($distapoio1) || is_filled($Angapoio1) || is_filled($descontinuidade1)): ?>
    drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($dlc1)); ?>, 13, y+2);
    drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($tipo_dobramento1)); ?>, 31.96, y+2);
    drawCenteredText(doc, 
            <?php echo json_encode(htmlspecialchars($largcp1)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($compcp1)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($altcp1)); ?>,64.96,y+2);
    drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($diamecut1));  ?>,  93.94, y+2);
    drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($distapoio1)); ?>, 123.92, y+2);
    drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Angapoio1));  ?>,  157.9, y+2);
    drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($comentarios1)); ?>, 186.88, y+2);
        y +=8;
    <?php endif; ?>

    <?php if (is_filled($dlc2) || is_filled($tipo_dobramento2) || is_filled($largcp2) || is_filled($compcp2) || is_filled($altcp2) || is_filled($diamecut2) || is_filled($distapoio2) || is_filled($Angapoio2) || is_filled($descontinuidade2)): ?>
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($dlc2)); ?>, 13, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($tipo_dobramento2)); ?>, 31.96, y+2);
        drawCenteredText(doc, 
            <?php echo json_encode(htmlspecialchars($largcp2)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($compcp2)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($altcp2)); ?>,64.96,y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($diamecut2));  ?>,  93.94, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($distapoio2)); ?>, 123.92, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Angapoio2));  ?>,  157.9, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($comentarios2)); ?>, 186.88, y+2);
        y +=8;
    <?php endif; ?>

    <?php if (is_filled($dlc3) || is_filled($tipo_dobramento3) || is_filled($largcp3) || is_filled($compcp3) || is_filled($altcp3) || is_filled($diamecut3) || is_filled($distapoio3) || is_filled($Angapoio3) || is_filled($descontinuidade3)): ?>
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($dlc3)); ?>, 13, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($tipo_dobramento3)); ?>, 31.96 , y+2);
        drawCenteredText(doc, 
            <?php echo json_encode(htmlspecialchars($largcp3)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($compcp3)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($altcp3)); ?>,64.96,y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($diamecut3));  ?>,  93.94, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($distapoio3)); ?>, 123.92, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Angapoio3));  ?>,  157.9, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($comentarios3)); ?>, 186.88, y+2,);
        y +=8;
    <?php endif; ?>

    <?php if (is_filled($dlc4) || is_filled($tipo_dobramento4) || is_filled($largcp4) || is_filled($compcp4) || is_filled($altcp4) || is_filled($diamecut4) || is_filled($distapoio4) || is_filled($Angapoio4) || is_filled($descontinuidade4)): ?>
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($dlc4)); ?>, 13, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($tipo_dobramento4)); ?>, 31.96 , y+2);
        drawCenteredText(doc, 
            <?php echo json_encode(htmlspecialchars($largcp4)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($compcp4)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($altcp4)); ?>,64.96,y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($diamecut4));  ?>,  93.94, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($distapoio4)); ?>, 123.92, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Angapoio4));  ?>,  157.9, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($comentarios4)); ?>, 186.88, y+2);
        y +=8;
    <?php endif; ?>
ypagina += 15;
yLinha = y;
doc.line(9, yLinha, 200, yLinha); // Linha inferior 
ypagina += 4;
