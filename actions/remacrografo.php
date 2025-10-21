<?php
session_start();
ini_set('default_charset', 'UTF-8');

require_once '../config.php';

$ordem_servico = $_SESSION['ordem_servico'] ?? 0;
$COD = $_SESSION['cliente'] ?? '';
$versao = $_SESSION['versao'] ?? '';

$conn = connectToDatabase('relatorios');

$sql_revisao = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao, analise_macrografica, MAX(sequencia) AS max_sequencia, image_path 
                FROM analise_macrografica 
                WHERE id = ?";

$stmt = $conn->prepare($sql_revisao);
$stmt->bind_param("i", $ordem_servico);
$stmt->execute();
$result_revisao = $stmt->get_result();

$revisao = 0;
$sequencia = 1;
$analise_macrografica = '';
$image_path = '';

if ($result_revisao && $row = $result_revisao->fetch_assoc()) {
    $analise_macrografica = $row['analise_macrografica'];
    $image_path = $row['image_path'];
    $revisao = ($row['max_revisao'] <= 1) ? 0 : 0; // Logic seems to always result in 0, keeping as is.
    $sequencia = ($row['max_sequencia'] !== null) ? $row['max_sequencia'] + 1 : 1;
} else {
    error_log("Erro ao executar a consulta de revisão: " . $conn->error);
}

$target_dir = "../image-app/uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$ano = date("y");
$cliente_id = str_pad($_SESSION['cliente_id'] ?? '0', 4, "0", STR_PAD_LEFT);
$os = str_pad($_SESSION['id'] ?? '0', 4, "0", STR_PAD_LEFT);
$cod_teste = "01";
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";

$reagente_químico = $_POST['reagente_químico'] ?? '';
$responsavel  = $_POST['responsavel'] ?? '';
$observacao  = $_POST['observacao'] ?? '';
$conclusao  = $_POST['conclusao'] ?? '';
$comentarios = $_POST['comentarios'] ?? '';
$procediment = $_POST['procediment'] ?? '';
$prioridade1 = $_POST['prioridade1'] ?? '';
$prioridade2 = $_POST['prioridade2'] ?? '';
$prioridade3 = $_POST['prioridade3'] ?? '';
$endereco    = $_SESSION['END_EMPRESA'] ?? '';
$laudo       = $_POST['laudo'] ?? '';

$estadoSql = 1;
$procediment_ = '';
$prioridade_1 = '';
$prioridade_2 = '';
$prioridade_3 = '';
$prioridade_4 = '';

// Switch statements for procedures
switch ($procediment) {
    case 1: $procediment_ = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005."; break;
    case 2: $procediment_ = "ASTM E 3 e ASTM E 112."; break;
    case 3: $procediment_ = "3"; break;
    case 4: $procediment_ = "4"; break;
    case 5: $procediment_ = "5"; break;
}
switch ($prioridade1) {
    case 1: $prioridade_1 = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005."; break;
    case 2: $prioridade_1 = "ASTM E 3 e ASTM E 112."; break;
    case 3: $prioridade_1 = "3"; break;
    case 4: $prioridade_1 = "4"; break;
    case 5: $prioridade_1 = "5"; break;
}
switch ($prioridade2) {
    case 1: $prioridade_2 = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005."; break;
    case 2: $prioridade_2 = "ASTM E 3 e ASTM E 112."; break;
    case 3: $prioridade_2 = "3"; break;
    case 4: $prioridade_2 = "4"; break;
    case 5: $prioridade_2 = "5"; break;
}
switch ($prioridade3) {
    case 1: $prioridade_3 = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005."; break;
    case 2: $prioridade_3 = "ASTM E 3 e ASTM E 112."; break;
    case 3: $prioridade_3 = "3"; break;
    case 4: $prioridade_3 = "4"; break;
    case 5: $prioridade_3 = "5"; break;
}

if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
    $tmp_name = $_FILES["image"]["tmp_name"];
    $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . $num_relatorio . "." . $imageFileType;
    if (move_uploaded_file($tmp_name, $target_file)) {
        $image_path = $target_file;
    } else {
        error_log("Error uploading file.");
    }
}

$image_date = '';
if (file_exists($image_path)) {
    $image_date = base64_encode(file_get_contents($image_path));
}

$id = $_SESSION['id'] ?? 0;
$sql_insert = "INSERT INTO analise_macrografica (sequencia, responsavel, COD, laudo, image_path, observacao, conclusao, comentarios, estadoSql, versao, id, analise_macrografica, revisao, id_cod, num_relatorio, reagente_químico, procediment, prioridade1, prioridade2, prioridade3, endereco, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt_insert = $conn->prepare($sql_insert);
$stmt_insert->bind_param("isssssssisiiisssssssssssss", 
    $sequencia, $responsavel, $COD, $laudo, $image_path, $observacao, $conclusao, $comentarios, $estadoSql, $versao, $id, $analise_macrografica, $revisao, $cliente_id, $num_relatorio, $reagente_químico, $procediment, $prioridade1, $prioridade2, $prioridade3, $endereco, $procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4
);

if (!$stmt_insert->execute()) {
    error_log("Erro ao inserir dados: " . $stmt_insert->error);
}

$ronn = connectToDatabase('maquinas');
$sql_maquinas = "SELECT CODM, versao_maquina, maquina_de_ensaio_universal, modelo_maquina_de_ensaio, certificado_de_calibracao_maquina_de_ensaio, paquimetro_universal, certificado_de_calibracao_paquimetro_universal, maquina_auxiliar, termohigrometro, certificado_de_calibracao_termohigrometro
                 FROM analise_macrografica
                 ORDER BY CODM DESC
                 LIMIT 1";

$result_maquinas = $ronn->query($sql_maquinas);

if ($result_maquinas && $result_maquinas->num_rows > 0) {
    $row_maquinas = $result_maquinas->fetch_assoc();
    $modelo_maquina_de_ensaio = $row_maquinas['modelo_maquina_de_ensaio'];
    $maquina_de_ensaio_universal = $row_maquinas['maquina_de_ensaio_universal'];
    $certificado_de_calibracao_maquina_de_ensaio = $row_maquinas['certificado_de_calibracao_maquina_de_ensaio'];
    $paquimetro_universal = $row_maquinas['paquimetro_universal'];
    $certificado_de_calibracao_paquimetro_universal = $row_maquinas['certificado_de_calibracao_paquimetro_universal'];
    $maquina_auxiliar = $row_maquinas['maquina_auxiliar'];
    $termohigrometro = $row_maquinas['termohigrometro'];
    $certificado_de_calibracao_termohigrometro = $row_maquinas['certificado_de_calibracao_termohigrometro'];
} else {
    $modelo_maquina_de_ensaio = $maquina_de_ensaio_universal = $certificado_de_calibracao_maquina_de_ensaio = $paquimetro_universal = $certificado_de_calibracao_paquimetro_universal = $maquina_auxiliar = $termohigrometro = $certificado_de_calibracao_termohigrometro = "";
}

$cert1 = 'Modelo: ' . $modelo_maquina_de_ensaio;
$cert3 = $certificado_de_calibracao_maquina_de_ensaio;
$cert5 = $certificado_de_calibracao_paquimetro_universal;
$cert6 = $certificado_de_calibracao_termohigrometro;

$text1 = 'Equipamentos utilizados na realização dos ensaios';
$text2 = 'Condições ambientais dos ensaios';
$text3 = '   ' . $maquina_de_ensaio_universal . $cert1;
$text4 = 'Temperatura de realização do ensaio/análise';
$text5 = 'Certificado Calibração n°:       '. $cert3;
$text6 = 'Condições Ambientais';
$text7 = '   ' . $paquimetro_universal;
$text8 = 'Temperatura          22°C';
$text9 = 'Certificado Calibração n°:       '.$cert5;
$text10 = 'Umidade		50%';
$text11 = '   ' . $termohigrometro;
$text12 = 'Certificado Calibração n°:       '.$cert6;
$text13 = '   '.$maquina_auxiliar;

$conn->close();
$ronn->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gerar PDF</title>
</head>
<body>
  <div id="header">
    <img src="../img/logo.png" alt="Logo da Empresa" id="imagem_logo" style="display:none;">
    <img src="../img/QRcode.jpg" alt="QRcode" id="imagem_QRcode" style="display:none;">
    <h1>Gerar PDF</h1>
  </div>
  <input type="file" id="imagem_usuario" onchange="converterImagem()">
  <div id="apresentar-imagem"></div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
  <script>
function converterImagem(){
    function tratarValor(valor) {
        return (valor === "-") ? valor : valor.toString();
    }
    var ypagina =37;
    var maxWidth = 200;
    var receberArquivo = document.getElementById("imagem_usuario").files;
    if (receberArquivo.length === 0) {
        <?php if(!empty($image_date)): ?>
        var imagemBase64 = 'data:image/jpeg;base64,<?php echo $image_date; ?>';
        gerarPDF(imagemBase64);
        <?php else: ?>
        console.error("No image selected and no existing image found.");
        return;
        <?php endif; ?>
    } else {
        var carregarImagem = receberArquivo[0];
        var lerArquivo = new FileReader();
        lerArquivo.onloadend = function(arquivoCarregado){
            var imagemBase64 = arquivoCarregado.target.result;
            gerarPDF(imagemBase64);
        }
        lerArquivo.readAsDataURL(carregarImagem);
    }

    function gerarPDF(imagemBase64) {
        var doc = new jsPDF();
        doc.setFontSize(10);

        function addTextWithLineBreakAndStyle1(text, x, y, maxWidth) {
            var parts = text.split(':');
            doc.setFontStyle('bold');
            doc.text(parts[0] + ':', x, y);
            doc.setFontStyle('normal');
            var secondPartX = x + doc.getTextWidth(parts[0]);
            var textLines = doc.splitTextToSize(parts[1], maxWidth-secondPartX);
            for (var i = 0; i < textLines.length; i++) {
                if (i > 0) {
                    ypagina +=4.5;
                    y += 4.5;
                }
                doc.text(textLines[i], secondPartX, y);
            }
            ypagina += 4.5;
        }

        function addTextWithLineBreak1(text, x, y, maxWidth) {
            var textLines = doc.splitTextToSize(text, maxWidth);
            for (var i = 0; i < textLines.length; i++) {
                doc.text(textLines[i], x, ypagina);
                ypagina += 4;
            }
        }

        function addTextWithLineBreakAndStyle(text, x, y, maxWidth, maxLines) {
            var parts = text.split(/:(.+)/);
            if (parts.length < 2) {
                parts.push('');
            }
            doc.setFontStyle('bold');
            doc.text(parts[0] + ':', x, y);
            doc.setFontStyle('normal');
            var secondPartX = x + doc.getStringUnitWidth(parts[0] + ':') + 15;
            var textLines = doc.splitTextToSize(parts[1], maxWidth - secondPartX);
            var linesToAdd = Math.min(textLines.length, maxLines);
            for (var i = 0; i < linesToAdd; i++) {
                if (i > 0) {
                    y +=4.5;
                    x = 10;
                }
                doc.text(textLines[i], secondPartX, y);
                secondPartX = x;
            }
            ypagina += (4.5 * linesToAdd);
        }

        function addTextWithLineBreak(text, x, y, maxWidth) {
            var textLines = doc.splitTextToSize(text, maxWidth);
            for (var i = 0; i < textLines.length; i++) {
                doc.text(textLines[i], x, ypagina);
                ypagina += 4.5;
            }
        }

        function addNTextWithLineBreak(text, x, y, maxWidth) {
            var textLines = doc.splitTextToSize(text, maxWidth);
            for (var i = 0; i < textLines.length; i++) {
                doc.text(textLines[i], x, ypagina);
            }
        }

        function addTextWithLineBreakAndStyleLimited(text, x, y, maxWidth, maxLines) {
            var parts = text.split(/:(.+)/);
            if (parts.length < 2) {
                parts.push('');
            }
            doc.setFontStyle('bold');
            var title = parts[0] + ':';
            doc.text(title, x, y);
            doc.setFontStyle('normal');
            var titleWidth = doc.getTextWidth(title);
            var secondPartX = x + titleWidth + 2;
            var availableWidth = maxWidth - secondPartX;
            var textLines = doc.splitTextToSize(parts[1], availableWidth);
            var linesToAdd = Math.min(textLines.length, maxLines);
            for (var i = 0; i < linesToAdd; i++) {
                if (i === 0) {
                    doc.text(textLines[i], secondPartX, y);
                } else {
                    y += 4.5;
                    doc.text(textLines[i], x, y);
                }
            }
            ypagina += (4.5 * linesToAdd);
        }

        function addText2WithLineBreakAndStyleLimited(text, x, y, maxWidth, maxLines) {
            var parts = text.split(/:(.+)/);
            if (parts.length < 2) {
                parts.push('');
            }
            doc.setFontStyle('bold');
            doc.text(parts[0] + ':', x, y);
            doc.setFontStyle('normal');
            var secondPartX = x + doc.getStringUnitWidth(parts[0] + ':') + 13;
            var textLines = doc.splitTextToSize(parts[1], maxWidth - secondPartX);
            var linesToAdd = Math.min(textLines.length, maxLines);
            for (var i = 0; i < linesToAdd; i++) {
                if (i > 0) {
                    y += 4.5;
                    x = 10;
                }
                doc.text(textLines[i], secondPartX, y);
            }
            ypagina += (4.5 * linesToAdd);
        }

        function addTextWithLineBreakLimited(text, x, y, maxWidth, maxLines) {
            var textLines = doc.splitTextToSize(text, maxWidth);
            var linesToAdd = Math.min(textLines.length, maxLines);
            for (var i = 0; i < linesToAdd; i++) {
                doc.text(textLines[i], x, ypagina);
                ypagina += 4.5;
            }
        }

        var marginTop = 2;
        var yStart = ypagina;
        addTextWithLineBreakAndStyleLimited('Solicitante:' + <?php echo json_encode(htmlspecialchars($_SESSION['cliente'])); ?>, 10, ypagina, maxWidth, 1);
        addTextWithLineBreakAndStyleLimited('Endereço:' + <?php echo json_encode(htmlspecialchars($endereco)); ?>, 10, ypagina, maxWidth, 2);
        doc.setFontStyle('bold');
        addTextWithLineBreakLimited('Identificação Fornecida Pelo Solicitante', 10, ypagina, maxWidth, 3);
        doc.setFontStyle('normal');
        addTextWithLineBreakAndStyleLimited('Amostra: ' + <?php echo json_encode(htmlspecialchars($_SESSION['amostra'])); ?>, 10, ypagina, 180, 1);
        addTextWithLineBreakAndStyleLimited('Material: ' + <?php echo json_encode(htmlspecialchars($_SESSION['material'])); ?>, 10, ypagina, maxWidth, 1);
        addTextWithLineBreakAndStyleLimited('Fornecedor: ' + <?php echo json_encode(htmlspecialchars($_SESSION['fornecedor'])); ?>, 10, ypagina, maxWidth, 1);
        addTextWithLineBreakAndStyleLimited('Ensaio(s) / Análise(s) Solicitado(s): '+'  Análise Macrográfica', 10, ypagina, maxWidth, 1);
        if (ypagina < 70) {
            ypagina = 70;
        }
        doc.setFontSize(12);
        doc.setFontStyle('bold');
        ypagina += 5;
        addTextWithLineBreak('RESULTADO OBTIDOS', 80, ypagina, maxWidth);
        doc.setFontSize(9);
        ytabela = 130;
        ypagina -= 1;
        doc.setFillColor(192, 192, 192);
        doc.rect(9, ypagina, 191, 5.5, 'F');
        doc.line(9, ypagina, 200, ypagina);
        ypag = (ypagina+4);
        addTextWithLineBreakAndStyleLimited('Reagente Químico:' + <?php echo json_encode(htmlspecialchars($reagente_químico)); ?>, 145, ypag, maxWidth, 1);
        yTcima = ypagina;
        ypagina -= 1;
        ypagina +=2;
        doc.line(9, ypagina, 200, ypagina);
        ypagina += 1;
        doc.addImage(imagemBase64, 'JPEG', 55, ypagina, 90, 75);
        yTbaixo =ypagina +76;
        doc.line(9, yTbaixo, 200, yTbaixo);
        ypagina = yTbaixo-5.4;
        ypagina +=3.5;
        ypagina += 6;
        doc.setFontSize(9);
        doc.setFontStyle('normal');
        addTextWithLineBreakAndStyleLimited('Laudo: ' + <?php echo json_encode(htmlspecialchars($laudo)); ?>, 10, ypagina, maxWidth, 2);
        addTextWithLineBreakAndStyleLimited('Observação: ' + <?php echo json_encode(htmlspecialchars($observacao)); ?>, 10, ypagina, maxWidth, 2);
        if(ypagina<140){
            ypagina = 140;
        }
        doc.line(9, ypagina, 200, ypagina);
        ypagina += 4;
        ypag = ypagina + 2;
        doc.setFontSize(12);
        doc.setFontStyle('bold');
        var conclu = 'CONCLUSÃO / OBSERVAÇÃO	'
        doc.text(conclu,70, ypag);
        doc.setFontSize(9);
        ypagina += 5;
        doc.line(9, ypagina, 200, ypagina);
        ypagina += 4;
        addTextWithLineBreakAndStyleLimited('Conclusão: ' + <?php echo json_encode($conclusao ?? ''); ?>,9,ypagina, maxWidth, 2);
        addTextWithLineBreakAndStyleLimited('Comentarios: ' + <?php echo json_encode($comentarios ?? ''); ?>,9,ypagina, maxWidth, 2);
        if(ypagina+6 < 179){
            ypagina = 179;
        }
        const tamanhoQuadradinho = 1;
        ypagina += 1;
        doc.setFontSize(10);
        doc.setFontStyle('bold');
        addNTextWithLineBreak('<?php echo $text1 ?>',9, ypagina,maxWidth);
        addTextWithLineBreak1('<?php echo $text2 ?>',118, ypagina, maxWidth);
        doc.setFontSize(9);
        doc.setFontStyle('normal');
        addNTextWithLineBreak('<?php echo $text3 ?>',9, ypagina,maxWidth);
        doc.rect(9, ypagina-1 - tamanhoQuadradinho / 2, tamanhoQuadradinho, tamanhoQuadradinho, 'F');
        addTextWithLineBreak1('<?php echo $text4 ?>',118, ypagina, maxWidth);
        addNTextWithLineBreak('<?php echo $text5 ?>',9, ypagina, maxWidth);
        addTextWithLineBreak1('<?php echo $text6 ?>',118, ypagina,maxWidth);
        doc.rect(9, ypagina-1 - tamanhoQuadradinho / 2, tamanhoQuadradinho, tamanhoQuadradinho, 'F');
        addNTextWithLineBreak('<?php echo $text7 ?>',9, ypagina, maxWidth);
        addTextWithLineBreak1('<?php echo $text8 ?>',118, ypagina, maxWidth);
        addNTextWithLineBreak('<?php echo $text9 ?>',9,  ypagina, maxWidth);
        addTextWithLineBreak1('<?php echo $text10 ?>',118, ypagina, maxWidth);
        doc.rect(9, ypagina-1 - tamanhoQuadradinho / 2, tamanhoQuadradinho, tamanhoQuadradinho, 'F');
        addTextWithLineBreak1('<?php echo $text13 ?>',9, ypagina, maxWidth);
        doc.rect(9, ypagina-1 - tamanhoQuadradinho / 2, tamanhoQuadradinho, tamanhoQuadradinho, 'F');
        addTextWithLineBreak1('<?php echo $text11 ?>',9,  ypagina, maxWidth);
        addTextWithLineBreak1('<?php echo $text12 ?>',9,  ypagina, maxWidth);
        if(ypagina+6<218){
            ypagina=218;
        }
        doc.setFontSize(9);
        doc.setFontStyle('bold');
        addTextWithLineBreak1('Procedimentos / Métodos / Normas de referêcias:' ,9, ypagina, maxWidth);
        doc.setFontStyle('normal');
        <?php if (!empty($procediment_)): ?>
            addTextWithLineBreak1('<?php echo $procediment_; ?>', 9, ypagina, maxWidth);
        <?php endif; ?>
        <?php if (!empty($prioridade_1)): ?>
            addTextWithLineBreak1('<?php echo $prioridade_1; ?>', 9, ypagina, maxWidth);
        <?php endif; ?>
        <?php if (!empty($prioridade_2)): ?>
            addTextWithLineBreak1('<?php echo $prioridade_2; ?>', 9, ypagina, maxWidth);
        <?php endif; ?>
        <?php if (!empty($prioridade_3)): ?>
            addTextWithLineBreak1('<?php echo $prioridade_3; ?>', 9, ypagina, maxWidth);
        <?php endif; ?>
        <?php if (!empty($prioridade_4)): ?>
            addTextWithLineBreak1('<?php echo $prioridade_4; ?>', 9, ypagina, maxWidth);
        <?php endif; ?>

        if(ypagina <272){
            ypagina = 272;
        }
        ypagina +=1;
        doc.setFillColor(192, 192, 192);
        ypagina -=4;
        doc.rect(9,ypagina , 191, 5, 'F');
        doc.line(9, ypagina, 200, ypagina);
        ypagina +=4;
        doc.setFontSize(10);
        doc.setFontStyle('bold');

        if (ypagina >= 272){
            doc.line(9, ypagina-5, 200, ypagina-5);
        }else{
            doc.line(9, ypagina-10, 200, ypagina-10);
        }
        addNTextWithLineBreak('   Data de Recepção',9,  ypagina, maxWidth);
        addNTextWithLineBreak('Data de Conclusão',60,  ypagina, maxWidth);
        addNTextWithLineBreak('Responsáveis Técnicos',130,  ypagina, maxWidth);
        doc.line(9, ypagina+1, 200, ypagina+1);
        doc.setFontSize(9);
        doc.setFontStyle('normal');
        var hoje = new Date();
        var dia = hoje.getDate();
        var mes = hoje.getMonth() + 1;
        var ano = hoje.getFullYear();
        var dataFormatada = (dia < 10 ? '0' : '') + dia + '/' + (mes < 10 ? '0' : '') + mes + '/' + ano;
        ypagina +=6;
        console.log(dataFormatada);
        doc.text(dataFormatada,67,ypagina+3);
        var dataRe ='<?php echo $_SESSION['data_entrada']; ?>';
        var dataReFormatada = dataRe.split('-').reverse().join('/');
        doc.text(dataReFormatada, 20, ypagina+3);
        var tecnicos = '   Leonardo Martins T.\nTecnico de Laboratório ';
        doc.text(tecnicos,110, ypagina);
        var assinatura = '   Johnny A. Pereira\n Técnico Responsável\n CREA SP 5063009411'	;
        doc.text(assinatura,150, ypagina);
        doc.line(9, ypagina+8, 200, ypagina+8);
        doc.setFontSize(8);
        ypagina +=12;
        addTextWithLineBreak1('Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita da QualyService.',22,ypagina, maxWidth);
        addNTextWithLineBreak('Formulário n° QS-LAB-002 Rev.: 0<?php echo $revisao ?>;',150,ypagina, maxWidth);
        doc.setFontSize(10);
        doc.setFontStyle('bold');
        var rela = '\n            Relatório de Análise(s)/Ensaio(s) n°.: <?php echo $num_relatorio; ?>';
        doc.setFontStyle('bold');
        doc.setFontSize(9);
        doc.setFillColor(192, 192, 192);
        doc.rect(68, 25, 108, 5, 'F');
        doc.text(rela, 68, 25);
        doc.setFontSize(11);
        var cabecalhoTexto = 'Laboratório de Análise e Ensaios de Materiais e Inspeções';
        doc.setTextColor(0, 0, 255);
        doc.text(cabecalhoTexto, 68, 13);
        doc.setFontSize(9);
        doc.setFontStyle('normal');
        var retocabeçalho ='\nQualyService Soluções em Soldagem Teste e Controle Ltda - ME.\nRua: Barão do Rio Branco, 2.175 Centro, CEP 14160-570 Sertãozinho-SP\nFone (16) 3041-2819 e-mail: comercial@qualyservice.ind.br';
        doc.setTextColor(0, 0, 0);
        doc.text(retocabeçalho, 68, 13);
        var imagem_logo = document.getElementById('imagem_logo');
        var imagem_QRcode = document.getElementById('imagem_QRcode');
        doc.addImage(imagem_logo, 'JPEG', 10, 10, 54, 18);
        doc.addImage(imagem_QRcode, 'JPEG', 182, 9, 20, 20);
        var num_relatorio = '<?php echo $num_relatorio; ?>';
        doc.save(num_relatorio + '.pdf');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // This will trigger the PDF generation on page load if an image was processed by PHP
    <?php if(!empty($image_date)): ?>
    converterImagem();
    <?php endif; ?>
});
  </script>
</body>
</html>
