<?php
session_start();
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

require_once '../config.php';

// Função para sanitizar e obter valores numéricos seguros
function safe_num_val($val) {
    return $val !== null && is_numeric($val) ? $val : 0;
}

// Coleta de dados da sessão e POST
$ordem_servico = $_SESSION['ordem_servico'] ?? 0;
$cliente_cod = $_SESSION['cliente'] ?? '';
$versao = $_SESSION['versao'] ?? 0;
$cliente_id = $_SESSION['cliente_id'] ?? 0;
$os_id = $_SESSION['id'] ?? 0;
$endereco_empresa = $_SESSION['END_EMPRESA'] ?? '';
$amostra = $_SESSION['amostra'] ?? '';
$material = $_SESSION['material'] ?? '';
$fornecedor = $_SESSION['fornecedor'] ?? '';
$data_entrada = $_SESSION['data_entrada'] ?? date('Y-m-d');

$responsavel = $_POST['responsavel'] ?? '';
$conclusao = $_POST['conclusao'] ?? '';
$comentarios = $_POST['comentarios'] ?? '';
$procediment_val = $_POST['procediment'] ?? 0;
$prioridade1_val = $_POST['prioridade1'] ?? 0;
$prioridade2_val = $_POST['prioridade2'] ?? 0;
$prioridade3_val = $_POST['prioridade3'] ?? 0;
$prioridade4_val = $_POST['prioridade4'] ?? 0;

// Conexão com o banco de dados de relatórios
$conn = connectToDatabase('relatorios');

// Busca a última revisão e sequência
$revisao = 0;
$sequencia = 1;
$ensaio_expansao = '';
$image1_path_db = '';
$image2_path_db = '';

$sql_revisao = "SELECT MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia, ensaio_expansao, image1_path, image2_path FROM ensaio_expansao WHERE id = ?";
$stmt_revisao = $conn->prepare($sql_revisao);
$stmt_revisao->bind_param("i", $ordem_servico);
$stmt_revisao->execute();
$result_revisao = $stmt_revisao->get_result();

if ($row = $result_revisao->fetch_assoc()) {
    $revisao = safe_num_val($row['max_revisao']);
    $sequencia = safe_num_val($row['max_sequencia']) + 1;
    $ensaio_expansao = $row['ensaio_expansao'] ?? '';
    $image1_path_db = $row['image1_path'];
    $image2_path_db = $row['image2_path'];
}
$stmt_revisao->close();

// Definição de textos com base nos valores de POST
$procediment_ = '';
switch ($procediment_val) {
    case 1: $procediment_ = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005."; break;
    case 2: $procediment_ = "ASTM A 370, ASTM A 450 e ASTM 530."; break;
    case 3: $procediment_ = "Opção 3"; break;
    case 4: $procediment_ = "Opção 4"; break;
    default: $procediment_ = ""; break;
}

$prioridade_1 = '';
switch ($prioridade1_val) {
    case 1: $prioridade_1 = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005."; break;
    case 2: $prioridade_1 = "ASTM A 370, ASTM A 450 e ASTM 530"; break;
    case 3: $prioridade_1 = "Opção 3"; break;
    case 4: $prioridade_1 = "Opção 4"; break;
    default: $prioridade_1 = ""; break;
}

$prioridade_2 = '';
switch ($prioridade2_val) {
    case 1: $prioridade_2 = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005."; break;
    case 2: $prioridade_2 = "ASTM A 370, ASTM A 450 e ASTM 530"; break;
    case 3: $prioridade_2 = "Opção 3"; break;
    case 4: $prioridade_2 = "Opção 4"; break;
    default: $prioridade_2 = ""; break;
}

$prioridade_3 = '';
switch ($prioridade3_val) {
    case 1: $prioridade_3 = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005."; break;
    case 2: $prioridade_3 = "ASTM A 370, ASTM A 450 e ASTM 530"; break;
    case 3: $prioridade_3 = "Opção 3"; break;
    case 4: $prioridade_3 = "Opção 4"; break;
    default: $prioridade_3 = ""; break;
}

$prioridade_4 = '';
switch ($prioridade4_val) {
    case 1: $prioridade_4 = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005."; break;
    case 2: $prioridade_4 = "ASTM A 370, ASTM A 450 e ASTM 530"; break;
    case 3: $prioridade_4 = "Opção 3"; break;
    case 4: $prioridade_4 = "Opção 4"; break;
    default: $prioridade_4 = ""; break;
}

// Geração do número do relatório
$ano = date("y");
$cliente_id_padded = str_pad($cliente_id, 4, "0", STR_PAD_LEFT);
$os_padded = str_pad($os_id, 4, "0", STR_PAD_LEFT);
$cod_teste = "12";
$num_relatorio = "$ano.$cliente_id_padded.$os_padded.$cod_teste.R" . str_pad($revisao, 2, "0", STR_PAD_LEFT);

// Processamento de Upload de Imagens
$target_dir = "../image-app/uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$image1_path = '';
$image1_data = '';
if (isset($_FILES["image1"]) && $_FILES["image1"]["error"] == 0) {
    $image1FileType = strtolower(pathinfo($_FILES["image1"]["name"], PATHINFO_EXTENSION));
    $image1_path = $target_dir . $num_relatorio . "-01." . $image1FileType;
    if (move_uploaded_file($_FILES["image1"]["tmp_name"], $image1_path)) {
        if (file_exists($image1_path)) {
            $image1_data = base64_encode(file_get_contents($image1_path));
        }
    }
}

$image2_path = '';
$image2_data = '';
if (isset($_FILES["image2"]) && $_FILES["image2"]["error"] == 0) {
    $image2FileType = strtolower(pathinfo($_FILES["image2"]["name"], PATHINFO_EXTENSION));
    $image2_path = $target_dir . $num_relatorio . "-02." . $image2FileType;
    if (move_uploaded_file($_FILES["image2"]["tmp_name"], $image2_path)) {
        if (file_exists($image2_path)) {
            $image2_data = base64_encode(file_get_contents($image2_path));
        }
    }
}

// Inserção dos dados no banco
$estadoSql = 1;
$sql_insert = "INSERT INTO ensaio_expansao (sequencia, responsavel, COD, conclusao, comentarios, image1_path, image2_path, estadoSql, versao, id, ensaio_expansao, revisao, id_cod, num_relatorio, procediment, prioridade1, prioridade2, prioridade3, prioridade4, endereco, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt_insert = $conn->prepare($sql_insert);
$stmt_insert->bind_param("issssssiisisisiiiiiisssss", $sequencia, $responsavel, $cliente_cod, $conclusao, $comentarios, $image1_path, $image2_path, $estadoSql, $versao, $os_id, $ensaio_expansao, $revisao, $cliente_id, $num_relatorio, $procediment_val, $prioridade1_val, $prioridade2_val, $prioridade3_val, $prioridade4_val, $endereco_empresa, $procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4);
$stmt_insert->execute();
$stmt_insert->close();

// Conexão com o banco de dados de máquinas
$ronn = connectToDatabase('maquinas');
$machine_data = [];

// Usando a última entrada como fallback, mas idealmente deveria ter um seletor
$sql_machine = "SELECT CODM, versao_maquina, maquina_de_ensaio_universal_de_ensaio_de_expansao, modelo_maquina_de_ensaio, certificado_de_calibracao_maquina_de_ensaio, paquimetro_universal, certificado_de_calibracao_paquimetro_universal, termohigrometro, certificado_de_calibracao_termohigrometro FROM ensaio_expansao ORDER BY CODM DESC LIMIT 1";
$result_machine = $ronn->query($sql_machine); // Corrigido para usar $ronn

if ($result_machine && $result_machine->num_rows > 0) {
    $machine_data = $result_machine->fetch_assoc();
} else {
    // Preenche com valores vazios se não encontrar
    $machine_data = [
        'maquina_de_ensaio_universal_de_ensaio_de_expansao' => '',
        'modelo_maquina_de_ensaio' => '',
        'certificado_de_calibracao_maquina_de_ensaio' => '',
        'paquimetro_universal' => '',
        'certificado_de_calibracao_paquimetro_universal' => '',
        'termohigrometro' => '',
        'certificado_de_calibracao_termohigrometro' => ''
    ];
}
$ronn->close();
$conn->close();

// Preparar dados para o PDF
$pdf_data = [
    'cliente' => $cliente_cod,
    'endereco' => $endereco_empresa,
    'amostra' => $amostra,
    'material' => $material,
    'fornecedor' => $fornecedor,
    'num_relatorio' => $num_relatorio,
    'revisao' => $revisao,
    'data_entrada' => $data_entrada,
    'conclusao' => $conclusao,
    'comentarios' => $comentarios,
    'image1_data' => $image1_data,
    'image2_data' => $image2_data,
    'procedimentos' => array_values(array_filter([$procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4])),
    'equipamentos' => [
        'text1' => 'Equipamentos utilizados na realização dos ensaios',
        'text2' => 'Condições ambientais dos ensaios',
        'text3' => '   ' . ($machine_data['maquina_de_ensaio_universal_de_ensaio_de_expansao'] ?? '') . ' ' . ($machine_data['modelo_maquina_de_ensaio'] ?? ''),
        'text4' => 'Temperatura de realização do ensaio/análise',
        'text5' => 'Certificado Calibração n°:           '. ($machine_data['certificado_de_calibracao_maquina_de_ensaio'] ?? ''),
        'text6' => 'Condições Ambientais',
        'text7' => '   ' . ($machine_data['paquimetro_universal'] ?? ''),
        'text8' => 'Temperatura          22°C',
        'text9' => 'Certificado Calibração n°:       ' . ($machine_data['certificado_de_calibracao_paquimetro_universal'] ?? ''),
        'text10' => 'Umidade		50%',
        'text11' => '   ' . ($machine_data['termohigrometro'] ?? ''),
        'text12' => 'Certificado Calibração n°:       ' . ($machine_data['certificado_de_calibracao_termohigrometro'] ?? '')
    ]
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerar PDF - Ensaio de Expansão</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
</head>
<body>
  <div id="header" style="display:none;">
    <img src="../img/logo.png" alt="Logo da Empresa" id="imagem_logo">
    <img src="../img/QRcode.jpg" alt="QRcode" id="imagem_QRcode">
  </div>

  <script>
    // Função para auto-invocar a geração do PDF
    (function() {
        // Objeto com todos os dados vindos do PHP
        const pdfData = <?php echo json_encode($pdf_data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;

        var doc = new jsPDF();
        var ypagina = 37;
        var maxWidth = 200;

        // Funções auxiliares para adicionar texto no PDF (do remacrografo.php)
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
                doc.text(textLines[i], x, y);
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
            var availableWidth = maxWidth - (secondPartX - x);
            var textLines = doc.splitTextToSize(parts[1], availableWidth);
            var linesToAdd = Math.min(textLines.length, maxLines);
            for (var i = 0; i < linesToAdd; i++) {
                if (i === 0) {
                    doc.text(textLines[i], secondPartX, y + (i * 4.5));
                } else {
                    doc.text(textLines[i], x, y + (i * 4.5));
                }
            }
            ypagina += (4.5 * linesToAdd);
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

        // Início da geração do PDF
        doc.setFontSize(10);

        // Seção de Cabeçalho do Relatório
        addTextWithLineBreakAndStyleLimited('Solicitante: ' + pdfData.cliente, 10, ypagina, maxWidth, 1);
        addTextWithLineBreakAndStyleLimited('Endereço: ' + pdfData.endereco, 10, ypagina, maxWidth, 2);
        doc.setFontStyle('bold');
        addTextWithLineBreak('Identificação Fornecida Pelo Solicitante', 10, ypagina, maxWidth, 3);
        doc.setFontStyle('normal');
        addTextWithLineBreakAndStyleLimited('Amostra: ' + pdfData.amostra, 10, ypagina, 180, 1);
        addTextWithLineBreakAndStyleLimited('Material: ' + pdfData.material, 10, ypagina, maxWidth, 1);
        addTextWithLineBreakAndStyleLimited('Fornecedor: ' + pdfData.fornecedor, 10, ypagina, maxWidth, 1);
        addTextWithLineBreakAndStyleLimited('Ensaio(s) / Análise(s) Solicitado(s): ' + '    Ensaio de Expansão', 10, ypagina, maxWidth, 3);

        if (ypagina < 70) ypagina = 70;

        // Seção de Resultados
        doc.setFontSize(12);
        doc.setFontStyle('bold');
        ypagina += 5;
        addNTextWithLineBreak('RESULTADO OBTIDOS', 80, ypagina, maxWidth);
        doc.setFontSize(9);
        ypagina += 1;
        doc.setFillColor(192, 192, 192);
        doc.rect(9, ypagina, 191, 5.5, 'F');
        ypagina += 6;
        doc.line(9, ypagina, 200, ypagina);
        ypagina += 1;

        // Imagens
        if (pdfData.image1_data) {
            doc.addImage('data:image/jpeg;base64,' + pdfData.image1_data, 'JPEG', 15, ypagina, 85, 75);
        }
        if (pdfData.image2_data) {
            doc.addImage('data:image/jpeg;base64,' + pdfData.image2_data, 'JPEG', 110, ypagina, 85, 75);
        }
        
        let yTbaixo = ypagina + 76;
        doc.line(9, yTbaixo, 200, yTbaixo);
        ypagina = yTbaixo + 3.5;
        
        doc.setFontSize(9);
       doc.setFontStyle('normal');
        let yCaptions = yTbaixo + 4.5; // Position captions below the line under images
        
        let caption1 = 'Foto 01: Aspectos visual do corpo de prova após o ensaio de achatamento (1ª Etapa)';
        let caption1Lines = doc.splitTextToSize(caption1, 90); // 90 is width of the column
        doc.text(caption1Lines, 15, yCaptions);

        let caption2 = 'Foto 02: Aspectos visual do corpo de prova após o ensaio de achatamento (2ª Etapa)';
        let caption2Lines = doc.splitTextToSize(caption2, 90); // 90 is width of the column
        doc.text(caption2Lines, 110, yCaptions);

        // Update ypagina to be below the tallest caption
        ypagina = yCaptions + (Math.max(caption1Lines.length, caption2Lines.length) * 4.5);

        if(ypagina < 140) ypagina = 140;

        // Seção Conclusão
        doc.line(9, ypagina, 200, ypagina);
        ypagina += 4;
        doc.setFontSize(12);
        doc.setFontStyle('bold');
        doc.text('CONCLUSÃO / OBSERVAÇÃO', 70, ypagina);
        doc.setFontSize(9);
        ypagina += 5;
        doc.line(9, ypagina, 200, ypagina);
        ypagina += 4;
        addTextWithLineBreakAndStyleLimited('Conclusão: ' + pdfData.conclusao, 9, ypagina, maxWidth, 2);
        addTextWithLineBreakAndStyleLimited('Comentarios: ' + pdfData.comentarios, 9, ypagina, maxWidth, 2);

        if(ypagina < 179) ypagina = 179;

        // Seção Equipamentos
        function drawRow(leftText, rightText) {
            let yStart = ypagina;
            let leftLines = doc.splitTextToSize(leftText, 100);
            doc.text(leftLines, 10, yStart);
            
            if (rightText) {
                let rightLines = doc.splitTextToSize(rightText, 80);
                doc.text(rightLines, 118, yStart);
                let leftHeight = leftLines.length * 4.5;
                let rightHeight = rightLines.length * 4.5;
                ypagina = yStart + Math.max(leftHeight, rightHeight) + 1; // Add a little padding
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
        drawRow(pdfData.equipamentos.text11, ''); // text11 is on its own line in the left
        drawRow(pdfData.equipamentos.text12, ''); // text12 is on its own line in the left

        if(ypagina < 218) ypagina = 218;

        // Seção Procedimentos
        doc.setFontSize(9);
        doc.setFontStyle('bold');
        addTextWithLineBreak1('Procedimentos / Métodos / Normas de referêcias:', 9, ypagina, maxWidth);
        doc.setFontStyle('normal');
        pdfData.procedimentos.forEach(proc => {
            addTextWithLineBreak1(proc, 9, ypagina, maxWidth);
        });

        if(ypagina < 272) ypagina = 272;

        // Seção Rodapé
        ypagina += 1;
        doc.setFillColor(192, 192, 192);
        ypagina -= 4;
        doc.rect(9, ypagina, 191, 5, 'F');
        doc.line(9, ypagina, 200, ypagina);
        ypagina += 4;
        doc.setFontSize(10);
        doc.setFontStyle('bold');

        if (ypagina >= 272) {
            doc.line(9, ypagina - 5, 200, ypagina - 5);
        } else {
            doc.line(9, ypagina - 10, 200, ypagina - 10);
        }
        addNTextWithLineBreak('   Data de Recepção', 9, ypagina, maxWidth);
        addNTextWithLineBreak('Data de Conclusão', 60, ypagina, maxWidth);
        addNTextWithLineBreak('Responsáveis Técnicos', 130, ypagina, maxWidth);
        doc.line(9, ypagina + 1, 200, ypagina + 1);
        doc.setFontSize(9);
        doc.setFontStyle('normal');
        var hoje = new Date();
        var dia = hoje.getDate();
        var mes = hoje.getMonth() + 1;
        var ano = hoje.getFullYear();
        var dataFormatada = (dia < 10 ? '0' : '') + dia + '/' + (mes < 10 ? '0' : '') + mes + '/' + ano;
        ypagina += 6;
        doc.text(dataFormatada, 67, ypagina + 3);
        var dataRe = pdfData.data_entrada;
        var dataReFormatada = dataRe.split('-').reverse().join('/');
        doc.text(dataReFormatada, 20, ypagina + 3);
        var tecnicos = '   Leonardo Martins T.\nTecnico de Laboratório ';
        doc.text(tecnicos, 110, ypagina);
        var assinatura = '   Johnny A. Pereira\n Técnico Responsável\n CREA SP 5063009411';
        doc.text(assinatura, 150, ypagina);
        doc.line(9, ypagina + 8, 200, ypagina + 8);
        doc.setFontSize(8);
        ypagina += 12;
        addTextWithLineBreak1('Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita da QualyService.', 22, ypagina, 120);
        addNTextWithLineBreak('Formulário n° QS-LAB-002 Rev.: 0' + pdfData.revisao + ';', 150, ypagina, 50);

        // Cabeçalho Final
        doc.setFontSize(10);
        doc.setFontStyle('bold');
        var rela = '\n            Relatório de Análise(s)/Ensaio(s) n°.: ' + pdfData.num_relatorio;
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
        var retocabeçalho = '\nQualyService Soluções em Soldagem Teste e Controle Ltda - ME.\nRua: Barão do Rio Branco, 2.175 Centro, CEP 14160-570 Sertãozinho-SP\nFone (16) 3041-2819 e-mail: comercial@qualyservice.ind.br';
        doc.setTextColor(0, 0, 0);
        doc.text(retocabeçalho, 68, 13);
        var imagem_logo = document.getElementById('imagem_logo');
        var imagem_QRcode = document.getElementById('imagem_QRcode');
        doc.addImage(imagem_logo, 'JPEG', 10, 10, 54, 18);
        doc.addImage(imagem_QRcode, 'JPEG', 182, 9, 20, 20);

        // Salvar o PDF
        doc.save(pdfData.num_relatorio + '.pdf');
    })();
  </script>
</body>
</html>