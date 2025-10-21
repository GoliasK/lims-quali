<?php
session_start();
ini_set('default_charset', 'UTF-8');

require_once '../config.php';

// Fetch session variables
$ordem_servico = $_SESSION['ordem_servico'] ?? 0;
$COD = $_SESSION['cliente'] ?? '';
$versao = $_SESSION['versao'] ?? '';
$endereco = $_SESSION['END_EMPRESA'] ?? '';
$cliente_id = str_pad($_SESSION['cliente_id'] ?? '0', 4, "0", STR_PAD_LEFT);
$os = str_pad($_SESSION['id'] ?? '0', 4, "0", STR_PAD_LEFT);

$conn = connectToDatabase('relatorios');

// Get latest revision and sequence for the report
$sql_revisao = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia, analise_metalografica, image_path 
                FROM analise_metalografica 
                WHERE id = ?";
$stmt = $conn->prepare($sql_revisao);
$stmt->bind_param("i", $ordem_servico);
$stmt->execute();
$result_revisao = $stmt->get_result();

$revisao = 0;
$sequencia = 1;
$analise_metalografica = '';
$image_path = '';

if ($result_revisao && $row = $result_revisao->fetch_assoc()) {
    $analise_metalografica = $row['analise_metalografica'];
    $image_path = $row['image_path'];
    $revisao = ($row['max_revisao'] <= 1) ? 0 : 0;
    $sequencia = ($row['max_sequencia'] !== null) ? $row['max_sequencia'] + 1 : 1;
}

// Generate report number
$ano = date("y");
$cod_teste = "02"; // Metalografia code
$num_relatorio = "$ano.$cliente_id.$os.$cod_teste.R0$revisao";

// Handle POST data
$responsavel = $_POST['responsavel'] ?? '';
$matrix = $_POST['matrix'] ?? '';
$particularidades = $_POST['particularidades'] ?? '';
$caracteristicas = $_POST['caracteristicas'] ?? '';
$reagente_químico = $_POST['reagente_químico'] ?? '';
$observacao = $_POST['observacao'] ?? '';
$conclusao = $_POST['conclusao'] ?? '';
$comentarios = $_POST['comentarios'] ?? '';
$procediment = $_POST['procediment'] ?? '';
$prioridade1 = $_POST['prioridade1'] ?? '';
$prioridade2 = $_POST['prioridade2'] ?? '';
$prioridade3 = $_POST['prioridade3'] ?? '';

$procediment_ = '';
$prioridade_1 = '';
$prioridade_2 = '';
$prioridade_3 = '';
$prioridade_4 = ''; // This seems unused but kept for consistency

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

// Handle file upload
$target_dir = "../image-app/uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
    $tmp_name = $_FILES["image"]["tmp_name"];
    $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . $num_relatorio . "." . $imageFileType;
    if (move_uploaded_file($tmp_name, $target_file)) {
        $image_path = $target_file;
    }
}

// Base64 encode image for PDF
$image_date = '';
if (!empty($image_path) && file_exists($image_path)) {
    $image_date = base64_encode(file_get_contents($image_path));
}

// Insert data into the database
$id = $_SESSION['id'] ?? 0;
$estadoSql = 1;
$sql_insert = "INSERT INTO analise_metalografica (sequencia, responsavel, COD, image_path, observacao, conclusao, comentarios, estadoSql, versao, id, analise_metalografica, particularidades, caracteristicas, matrix, revisao, id_cod, num_relatorio, reagente_químico, procediment, prioridade1, prioridade2, prioridade3, endereco, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt_insert = $conn->prepare($sql_insert);
// Note: Added 'sss' for the new fields particularidades, caracteristicas, matrix
$stmt_insert->bind_param("isssssssisssssisssssssssssss", 
    $sequencia, $responsavel, $COD, $image_path, $observacao, $conclusao, $comentarios, $estadoSql, $versao, $id, 
    $analise_metalografica, $particularidades, $caracteristicas, $matrix, $revisao, $cliente_id, $num_relatorio, $reagente_químico,
    $procediment, $prioridade1, $prioridade2, $prioridade3, $endereco, $procediment_, 
    $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4
);

if (!$stmt_insert->execute()) {
    error_log("Erro ao inserir dados em analise_metalografica: " . $stmt_insert->error);
}

// Fetch machine data
$ronn = connectToDatabase('maquinas');
$sql_maquinas = "SELECT maquina_de_ensaio_universal_analise_metalografica, modelo_maquina_de_ensaio, certificado_de_calibracao_maquina_de_ensaio, paquimetro_universal, certificado_de_calibracao_paquimetro_universal, maquina_auxiliar, termohigrometro, certificado_de_calibracao_termohigrometro
                 FROM analise_metalografica
                 ORDER BY CODM DESC
                 LIMIT 1";
$result_maquinas = $ronn->query($sql_maquinas);

if ($result_maquinas && $result_maquinas->num_rows > 0) {
    $row_maquinas = $result_maquinas->fetch_assoc();
    $maquina_de_ensaio_universal = $row_maquinas['maquina_de_ensaio_universal_analise_metalografica'];
    $modelo_maquina_de_ensaio = $row_maquinas['modelo_maquina_de_ensaio'];
    $certificado_de_calibracao_maquina_de_ensaio = $row_maquinas['certificado_de_calibracao_maquina_de_ensaio'];
    $paquimetro_universal = $row_maquinas['paquimetro_universal'];
    $certificado_de_calibracao_paquimetro_universal = $row_maquinas['certificado_de_calibracao_paquimetro_universal'];
    $maquina_auxiliar = $row_maquinas['maquina_auxiliar'];
    $termohigrometro = $row_maquinas['termohigrometro'];
    $certificado_de_calibracao_termohigrometro = $row_maquinas['certificado_de_calibracao_termohigrometro'];
} else {
    $maquina_de_ensaio_universal = $modelo_maquina_de_ensaio = $certificado_de_calibracao_maquina_de_ensaio = $paquimetro_universal = $certificado_de_calibracao_paquimetro_universal = $maquina_auxiliar = $termohigrometro = $certificado_de_calibracao_termohigrometro = "";
}


// Prepare data for PDF
$pdf_data = [
    'cliente' => $_SESSION['cliente'] ?? '',
    'endereco' => $endereco,
    'amostra' => $_SESSION['amostra'] ?? '',
    'material' => $_SESSION['material'] ?? '',
    'fornecedor' => $_SESSION['fornecedor'] ?? '',
    'num_relatorio' => $num_relatorio,
    'revisao' => $revisao,
    'data_entrada' => $_SESSION['data_entrada'] ?? date('Y-m-d'),
    'matrix' => $matrix,
    'particularidades' => $particularidades,
    'caracteristicas' => $caracteristicas,
    'observacao' => $observacao,
    'reagente_químico' => $reagente_químico,
    'conclusao' => $conclusao,
    'comentarios' => $comentarios,
    'image_date' => $image_date,
    'procedimentos' => array_values(array_filter([$procediment_, $prioridade_1, $prioridade_2, $prioridade_3])),
    'equipamentos' => [
        'text1' => 'Equipamentos utilizados na realização dos ensaios',
        'text2' => 'Condições ambientais dos ensaios',
        'text3' => '   ' . $maquina_de_ensaio_universal . ' Modelo: ' . $modelo_maquina_de_ensaio,
        'text4' => 'Temperatura de realização do ensaio/análise',
        'text5' => 'Certificado Calibração n°:       '. $certificado_de_calibracao_maquina_de_ensaio,
        'text6' => 'Condições Ambientais',
        'text7' => '   ' . $paquimetro_universal,
        'text8' => 'Temperatura          22°C',
        'text9' => 'Certificado Calibração n°:       '.$certificado_de_calibracao_paquimetro_universal,
        'text10' => 'Umidade: 50%',
        'text11' => '   ' . $termohigrometro,
        'text12' => 'Certificado Calibração n°:       '.$certificado_de_calibracao_termohigrometro,
        'text13' => '   '.$maquina_auxiliar,
    ]
];

$conn->close();
$ronn->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerar PDF - Análise Metalográfica</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js"></script>
</head>
<body>
  <div id="header" style="display:none;">
    <img src="../img/logo.png" alt="Logo da Empresa" id="imagem_logo">
    <img src="../img/QRcode.jpg" alt="QRcode" id="imagem_QRcode">
  </div>
  <input type="file" id="imagem_usuario" onchange="handleImageUpload(event)" style="display:none;">

  <script>
    function handleImageUpload(event) {
        if (event.target.files.length > 0) {
            converterImagem(event.target.files[0]);
        }
    }

    function converterImagem(userImage) {
        const pdfData = <?php echo json_encode($pdf_data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;
        
        let imagemBase64 = '';
        if (userImage) {
            const reader = new FileReader();
            reader.onloadend = function(e) {
                imagemBase64 = e.target.result;
                gerarPDF(imagemBase64, pdfData);
            };
            reader.readAsDataURL(userImage);
        } else if (pdfData.image_date) {
            imagemBase64 = 'data:image/jpeg;base64,' + pdfData.image_date;
            gerarPDF(imagemBase64, pdfData);
        } else {
            gerarPDF(null, pdfData);
        }
    }

    function gerarPDF(imagemBase64, pdfData) {
        var doc = new jsPDF();
        var ypagina = 37;
        var maxWidth = 200;

        // Funções auxiliares padronizadas
        function addTextWithLineBreak(text, x, y, maxWidth) {
            if (!text) return;
            var textLines = doc.splitTextToSize(text, maxWidth);
            for (var i = 0; i < textLines.length; i++) {
                doc.text(textLines[i], x, ypagina);
                ypagina += 4.5;
            }
        }

        function addNTextWithLineBreak(text, x, y, maxWidth) {
            if (!text) return;
            var textLines = doc.splitTextToSize(text, maxWidth);
            doc.text(textLines, x, y);
        }

        function addTextWithLineBreakAndStyleLimited(text, x, y, maxWidth, maxLines) {
            if (!text) return;
            var parts = text.split(/:(.+)/);
            if (parts.length < 2) parts.push('');
            doc.setFontStyle('bold');
            var title = parts[0] + ':';
            doc.text(title, x, y);
            doc.setFontStyle('normal');
            var titleWidth = doc.getTextWidth(title);
            var secondPartX = x + titleWidth + 2;
            var availableWidth = maxWidth - (secondPartX - x);
            var textLines = doc.splitTextToSize(parts[1], availableWidth);
            var linesToAdd = Math.min(textLines.length, maxLines);
            for (var i = 0; i < linesToAdd; i++) {
                let currentY = y + (i * 4.5);
                if (i === 0) doc.text(textLines[i], secondPartX, currentY);
                else doc.text(textLines[i], x, currentY);
            }
            ypagina += (4.5 * linesToAdd);
        }

        // Início da geração do PDF
        doc.setFontSize(10);

        // Cabeçalho do Relatório
        addTextWithLineBreakAndStyleLimited('Solicitante: ' + pdfData.cliente, 10, ypagina, maxWidth, 1);
        addTextWithLineBreakAndStyleLimited('Endereço: ' + pdfData.endereco, 10, ypagina, maxWidth, 2);
        doc.setFontStyle('bold');
        ypagina += 2;
        addTextWithLineBreak('Identificação Fornecida Pelo Solicitante', 10, ypagina, maxWidth);
        doc.setFontStyle('normal');
        addTextWithLineBreakAndStyleLimited('Amostra: ' + pdfData.amostra, 10, ypagina, 180, 1);
        addTextWithLineBreakAndStyleLimited('Material: ' + pdfData.material, 10, ypagina, maxWidth, 1);
        addTextWithLineBreakAndStyleLimited('Fornecedor: ' + pdfData.fornecedor, 10, ypagina, maxWidth, 1);
        addTextWithLineBreakAndStyleLimited('Ensaio(s) / Análise(s) Solicitado(s): ' + '   Análise Metalográfica', 10, ypagina, maxWidth, 1);
        
        if (ypagina < 70) ypagina = 70;

        // Resultados
        doc.setFontSize(12);
        doc.setFontStyle('bold');
        ypagina += 5;
        addNTextWithLineBreak('RESULTADO OBTIDOS', 80, ypagina, maxWidth);
        doc.setFontSize(9);
        
        if (imagemBase64) {
            ypagina += 5;
            doc.addImage(imagemBase64, 'JPEG', 55, ypagina, 90, 75);
            ypagina += 80;
        }

        doc.setFontStyle('normal');
        addTextWithLineBreakAndStyleLimited('Matriz: ' + pdfData.matrix, 10, ypagina, maxWidth, 2);
        addTextWithLineBreakAndStyleLimited('Particularidades: ' + pdfData.particularidades, 10, ypagina, maxWidth, 2);
        addTextWithLineBreakAndStyleLimited('Características: ' + pdfData.caracteristicas, 10, ypagina, maxWidth, 2);
        addTextWithLineBreakAndStyleLimited('Observação: ' + pdfData.observacao, 10, ypagina, maxWidth, 2);
        addTextWithLineBreakAndStyleLimited('Reagente Químico: ' + pdfData.reagente_químico, 10, ypagina, maxWidth, 1);

        if(ypagina < 170) ypagina = 170;

        // Conclusão
        doc.line(9, ypagina, 200, ypagina);
        ypagina += 4;
        doc.setFontSize(12);
        doc.setFontStyle('bold');
        doc.text('CONCLUSÃO / OBSERVAÇÃO', 70, ypagina);
        ypagina += 5;
        doc.line(9, ypagina, 200, ypagina);
        ypagina += 4;
        doc.setFontSize(9);
        addTextWithLineBreakAndStyleLimited('Conclusão: ' + pdfData.conclusao, 9, ypagina, maxWidth, 2);
        addTextWithLineBreakAndStyleLimited('Comentarios: ' + pdfData.comentarios, 9, ypagina, maxWidth, 2);

        if(ypagina < 199) ypagina = 199;

        // Equipamentos
        function drawRow(leftText, rightText) {
            let yStart = ypagina;
            let leftLines = doc.splitTextToSize(leftText, 100);
            doc.text(leftLines, 10, yStart);
            
            if (rightText) {
                let rightLines = doc.splitTextToSize(rightText, 80);
                doc.text(rightLines, 118, yStart);
                let leftHeight = leftLines.length * 4.5;
                let rightHeight = rightLines.length * 4.5;
                ypagina = yStart + Math.max(leftHeight, rightHeight) + 1;
            } else {
                ypagina = yStart + (leftLines.length * 4.5) + 1;
            }
        }

        const tamanhoQuadradinho = 1;
        ypagina += 1;
        doc.setFontSize(10);
        doc.setFontStyle('bold');
        doc.text(pdfData.equipamentos.text1, 9, ypagina);
        doc.text(pdfData.equipamentos.text2, 118, ypagina);
        ypagina += 4.5;
        doc.setFontSize(9);
        doc.setFontStyle('normal');
        
        doc.rect(9, ypagina - 1 - tamanhoQuadradinho / 2, tamanhoQuadradinho, tamanhoQuadradinho, 'F');
        drawRow(pdfData.equipamentos.text3, pdfData.equipamentos.text4);
        drawRow(pdfData.equipamentos.text5, pdfData.equipamentos.text6);
        
        doc.rect(9, ypagina - 1 - tamanhoQuadradinho / 2, tamanhoQuadradinho, tamanhoQuadradinho, 'F');
        drawRow(pdfData.equipamentos.text7, pdfData.equipamentos.text8);
        drawRow(pdfData.equipamentos.text9, pdfData.equipamentos.text10);

        doc.rect(9, ypagina - 1 - tamanhoQuadradinho / 2, tamanhoQuadradinho, tamanhoQuadradinho, 'F');
        drawRow(pdfData.equipamentos.text11, '');
        drawRow(pdfData.equipamentos.text12, '');
        drawRow(pdfData.equipamentos.text13, '');

        if(ypagina < 238) ypagina = 238;

        // Procedimentos
        doc.setFontSize(9);
        doc.setFontStyle('bold');
        addTextWithLineBreak('Procedimentos / Métodos / Normas de referências:', 9, ypagina, maxWidth);
        doc.setFontStyle('normal');
        pdfData.procedimentos.forEach(proc => {
            addTextWithLineBreak(proc, 9, ypagina, maxWidth);
        });

        // Rodapé
        if(ypagina < 272) ypagina = 272;
        ypagina += 1;
        doc.setFillColor(192, 192, 192);
        ypagina -= 4;
        doc.rect(9, ypagina, 191, 5, 'F');
        doc.line(9, ypagina, 200, ypagina);
        ypagina += 4;
        doc.setFontSize(10);
        doc.setFontStyle('bold');
        doc.line(9, ypagina - 5, 200, ypagina - 5);
        addNTextWithLineBreak('   Data de Recepção', 9, ypagina, maxWidth);
        addNTextWithLineBreak('Data de Conclusão', 60, ypagina, maxWidth);
        addNTextWithLineBreak('Responsáveis Técnicos', 130, ypagina, maxWidth);
        doc.line(9, ypagina + 1, 200, ypagina + 1);
        doc.setFontSize(9);
        doc.setFontStyle('normal');
        var hoje = new Date();
        var dia = hoje.getDate().toString().padStart(2, '0');
        var mes = (hoje.getMonth() + 1).toString().padStart(2, '0');
        var ano = hoje.getFullYear();
        var dataFormatada = dia + '/' + mes + '/' + ano;
        ypagina += 6;
        doc.text(dataFormatada, 67, ypagina + 3);
        var dataRe = pdfData.data_entrada.split('-').reverse().join('/');
        doc.text(dataRe, 20, ypagina + 3);
        doc.text('Leonardo Martins T.\nTecnico de Laboratório', 110, ypagina);
        doc.text('Johnny A. Pereira\nTécnico Responsável\nCREA SP 5063009411', 150, ypagina);
        doc.line(9, ypagina + 8, 200, ypagina + 8);
        doc.setFontSize(8);
        ypagina += 12;
        doc.text('Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita da QualyService.', 22, ypagina, { maxWidth: 120 });
        addNTextWithLineBreak('Formulário n° QS-LAB-002 Rev.: 0' + pdfData.revisao + ';', 150, ypagina, 50);

        // Cabeçalho Final
        var imagem_logo = document.getElementById('imagem_logo');
        var imagem_QRcode = document.getElementById('imagem_QRcode');
        doc.addImage(imagem_logo, 'JPEG', 10, 10, 54, 18);
        doc.addImage(imagem_QRcode, 'JPEG', 182, 9, 20, 20);
        doc.setFontSize(11);
        doc.setTextColor(0, 0, 255);
        doc.text('Laboratório de Análise e Ensaios de Materiais e Inspeções', 68, 13);
        doc.setFontSize(9);
        doc.setTextColor(0, 0, 0);
        doc.setFontStyle('normal');
        doc.text('QualyService Soluções em Soldagem Teste e Controle Ltda - ME.\nRua: Barão do Rio Branco, 2.175 Centro, CEP 14160-570 Sertãozinho-SP\nFone (16) 3041-2819 e-mail: comercial@qualyservice.ind.br', 68, 17);
        doc.setFillColor(192, 192, 192);
        doc.rect(68, 25, 108, 5, 'F');
        doc.setFontStyle('bold');
        doc.text('Relatório de Análise(s)/Ensaio(s) n°.: ' + pdfData.num_relatorio, 69, 28.5);

        // Salvar o PDF
        doc.save(pdfData.num_relatorio + '.pdf');
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('imagem_usuario').addEventListener('change', handleImageUpload);
        converterImagem(null);
    });
  </script>
</body>
</html>
   