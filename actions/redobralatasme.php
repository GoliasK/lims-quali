<?php
session_start();
ini_set('default_charset', 'UTF-8');

require_once '../config.php';

// --- Data Retrieval and Preparation ---

function s($value) {
    return empty($value) ? '-' : $value;
}

// Fetch session variables
$ordem_servico = $_SESSION['ordem_servico'] ?? 0;

$conn = connectToDatabase('relatorios');

// Get latest revision and sequence for the report
$sql_revisao = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia, ensaio_dobramento_lateral_ASME  
                FROM ensaio_dobramento_lateral_ASME 
                WHERE id = ?";
$stmt = $conn->prepare($sql_revisao);
$stmt->bind_param("i", $ordem_servico);
$stmt->execute();
$result_revisao = $stmt->get_result();

$revisao = 0;
$sequencia = 1;
$ensaio_dobramento_lateral_ASME = '';

if ($row = $result_revisao->fetch_assoc()) {
    $ensaio_dobramento_lateral_ASME = $row['ensaio_dobramento_lateral_ASME'];
    $revisao = ($row['max_revisao'] <= 1) ? 0 : 0;
    $sequencia = ($row['max_sequencia'] !== null) ? $row['max_sequencia'] + 1 : 1;
}
$stmt->close();

// Generate report number
$ano = date("y");
$cliente_id = str_pad($_SESSION['cliente_id'] ?? '0', 4, "0", STR_PAD_LEFT);
$os = str_pad($_SESSION['id'] ?? '0', 4, "0", STR_PAD_LEFT);
$cod_teste = "08";
$num_relatorio = "$ano.$cliente_id.$os.$cod_teste.R0$revisao";

// Handle POST data
$responsavel = s($_POST['responsavel'] ?? '');
$tipo_dobramento1 = s($_POST['tipo_dobramento1'] ?? '');
$tipo_dobramento2 = s($_POST['tipo_dobramento2'] ?? '');
$tipo_dobramento3 = s($_POST['tipo_dobramento3'] ?? '');
$tipo_dobramento4 = s($_POST['tipo_dobramento4'] ?? '');
$dlc1 = s($_POST['dlc1'] ?? '-');
$dlc2 = s($_POST['dlc2'] ?? '-');
$dlc3 = s($_POST['dlc3'] ?? '-');
$dlc4 = s($_POST['dlc4'] ?? '-');
$identificacao1 = s($_POST['identificação1'] ?? '');
$identificacao2 = s($_POST['identificação2'] ?? '');
$identificacao3 = s($_POST['identificação3'] ?? '');
$identificacao4 = s($_POST['identificação4'] ?? '');
$conclusao = s($_POST['conclusao'] ?? '');
$comentarios = s($_POST['comentarios'] ?? '');
$procediment = s($_POST['procediment'] ?? '');
$prioridade1 = s($_POST['prioridade1'] ?? '');
$prioridade2 = s($_POST['prioridade2'] ?? '');
$prioridade3 = s($_POST['prioridade3'] ?? '');
$prioridade4 = s($_POST['prioridade4'] ?? '');
$nota = s($_POST['nota'] ?? '');
$metal_solda = s($_POST['metal_solda'] ?? '');

$procediment_ = '';
$prioridade_1 = '';
$prioridade_2 = '';
$prioridade_3 = '';
$prioridade_4 = '';

switch ($procediment) {
    case 1: $procediment_ = "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09;"; break;
    case 2: $procediment_ = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09;"; break;
    case 3: $procediment_ = "Procedimento interno IT 002"; break;
}
switch ($prioridade1) {
    case 1: $prioridade_1 = "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09;"; break;
    case 2: $prioridade_1 = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09;"; break;
    case 3: $prioridade_1 = "Procedimento interno IT 002"; break;
}
switch ($prioridade2) {
    case 1: $prioridade_2 = "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09;"; break;
    case 2: $prioridade_2 = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09;"; break;
    case 3: $prioridade_2 = "Procedimento interno IT 002"; break;
}
switch ($prioridade3) {
    case 1: $prioridade_3 = "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09;"; break;
    case 2: $prioridade_3 = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09;"; break;
    case 3: $prioridade_3 = "Procedimento interno IT 002"; break;
}
switch ($prioridade4) {
    case 1: $prioridade_4 = "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09;"; break;
    case 2: $prioridade_4 = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09;"; break;
    case 3: $prioridade_4 = "Procedimento interno IT 002"; break;
}

// Insert data into the database
$id = $_SESSION['id'] ?? 0;
$estadoSql = 1;
$cliente_session = $_SESSION['cliente'] ?? '';
$versao_session = $_SESSION['versao'] ?? '';
$endereco_session = $_SESSION['END_EMPRESA'] ?? '';

$sql_insert = "INSERT INTO ensaio_dobramento_lateral_ASME (sequencia, responsavel, COD, conclusao, comentarios, estadoSql, versao, id, ensaio_dobramento_lateral_ASME, revisao, id_cod, num_relatorio, procediment, prioridade1, prioridade2, prioridade3, prioridade4, endereco, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4, nota, metal_solda, tipo_dobramento1, tipo_dobramento2, tipo_dobramento3, tipo_dobramento4, dlc1, dlc2, dlc3, dlc4, identificação1, identificação2, identificação3, identificação4)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt_insert = $conn->prepare($sql_insert);
$types = "issssisiiisssssssssssssssssssssssssss";
$stmt_insert->bind_param($types, 
    $sequencia, $responsavel, $cliente_session, $conclusao, $comentarios, $estadoSql, $versao_session, $id, $ensaio_dobramento_lateral_ASME, $revisao, $cliente_id, $num_relatorio, $procediment, $prioridade1, $prioridade2, $prioridade3, $prioridade4, $endereco_session, $procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4, $nota, $metal_solda, $tipo_dobramento1, $tipo_dobramento2, $tipo_dobramento3, $tipo_dobramento4, $dlc1, $dlc2, $dlc3, $dlc4, $identificacao1, $identificacao2, $identificacao3, $identificacao4
);

if (!$stmt_insert->execute()) {
    error_log("Erro ao inserir dados em ensaio_dobramento_lateral_ASME: " . $stmt_insert->error);
}
$stmt_insert->close();

// Fetch machine data
$dbMaquinas = connectToDatabase('maquinas');
$sql_maquina = "SELECT maquina_de_ensaio_universal_ensaio_dobramento_lateral_asme, modelo_maquina_de_ensaio, certificado_de_calibracao_maquina_de_ensaio, paquimetro_universal, certificado_de_calibracao_paquimetro_universal, termohigrometro, certificado_de_calibracao_termohigrometro FROM ensaio_dobramento_lateral_asme ORDER BY CODM DESC LIMIT 1";
$result_maquina = $dbMaquinas->query($sql_maquina);
$maquina_data = $result_maquina->fetch_assoc() ?? [];
$dbMaquinas->close();
$conn->close();

// Prepare data for PDF
$pdf_data = [
    'cliente' => $_SESSION['cliente'] ?? '',
    'endereco' => $_SESSION['END_EMPRESA'] ?? '',
    'amostra' => $_SESSION['amostra'] ?? '',
    'material' => $_SESSION['material'] ?? '',
    'fornecedor' => $_SESSION['fornecedor'] ?? '',
    'num_relatorio' => $num_relatorio,
    'revisao' => $revisao,
    'data_entrada' => $_SESSION['data_entrada'] ?? date('Y-m-d'),
    'conclusao' => $conclusao,
    'comentarios' => $comentarios,
    'nota' => $nota,
    'metal_solda' => $metal_solda,
    'procedimentos' => array_values(array_filter([$procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4])),
    'dobramento_data' => array_values(array_filter([
        ($tipo_dobramento1 && $tipo_dobramento1 != '-') ? ['cp' => 'CP-01', 'tipo' => $tipo_dobramento1, 'identificacao' => $identificacao1, 'dimensoes' => $dlc1] : null,
        ($tipo_dobramento2 && $tipo_dobramento2 != '-') ? ['cp' => 'CP-02', 'tipo' => $tipo_dobramento2, 'identificacao' => $identificacao2, 'dimensoes' => $dlc2] : null,
        ($tipo_dobramento3 && $tipo_dobramento3 != '-') ? ['cp' => 'CP-03', 'tipo' => $tipo_dobramento3, 'identificacao' => $identificacao3, 'dimensoes' => $dlc3] : null,
        ($tipo_dobramento4 && $tipo_dobramento4 != '-') ? ['cp' => 'CP-04', 'tipo' => $tipo_dobramento4, 'identificacao' => $identificacao4, 'dimensoes' => $dlc4] : null,
    ])),
    'equipamentos' => [
        'text1' => 'Equipamentos utilizados na realização dos ensaios',
        'text2' => 'Condições ambientais dos ensaios',
        'text3' => '   ' . ($maquina_data['maquina_de_ensaio_universal_ensaio_dobramento_lateral_asme'] ?? '') . ' ' . ($maquina_data['modelo_maquina_de_ensaio'] ?? ''),
        'text4' => 'Temperatura de realização do ensaio/análise',
        'text5' => 'Certificado Calibração n°:       ' . ($maquina_data['certificado_de_calibracao_maquina_de_ensaio'] ?? ''),
        'text6' => 'Condições Ambientais',
        'text7' => '   ' . ($maquina_data['paquimetro_universal'] ?? ''),
        'text8' => 'Temperatura          22°C',
        'text10' => 'Umidade		50%',
        'text12' => 'Certificado Calibração n°:       ' . ($maquina_data['certificado_de_calibracao_paquimetro_universal'] ?? ''),
        'text13' => '   ' . ($maquina_data['termohigrometro'] ?? ''),
        'text14' => 'Certificado Calibração n°:       ' . ($maquina_data['certificado_de_calibracao_termohigrometro'] ?? ''),
    ]
];

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerar PDF - Ensaio de Dobramento Lateral</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js"></script>
</head>
<body>
    <div id="header" style="display:none;">
        <img src="../img/logo.png" alt="Logo da Empresa" id="imagem_logo">
        <img src="../img/QRcode.jpg" alt="QRcode" id="imagem_QRcode">
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pdfData = <?php echo json_encode($pdf_data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;
            gerarPDF(pdfData);
        });

        function gerarPDF(pdfData) {
            var doc = new jsPDF();
            var ypagina = 37;
            var maxWidth = 200;

            // Funções auxiliares
            function addTextWithLineBreak(text, x, y, maxWidth, v_space) {
                if (!text) return y;
                var textLines = doc.splitTextToSize(text, maxWidth);
                doc.text(textLines, x, y);
                return y + (textLines.length * (v_space || 4.5));
            }

            function addTextWithLineBreakAndStyle(text, x, y, maxWidth, maxLines) {
                if (!text) return y;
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
                return y + (linesToAdd * 4.5);
            }

            // Cabeçalho do Relatório
            doc.setFontSize(10);
            ypagina = addTextWithLineBreakAndStyle('Solicitante: ' + pdfData.cliente, 10, ypagina, maxWidth, 1);
            ypagina = addTextWithLineBreakAndStyle('Endereço: ' + pdfData.endereco, 10, ypagina, maxWidth, 2);
            doc.setFontStyle('bold');
            ypagina += 2;
            ypagina = addTextWithLineBreak('Identificação Fornecida Pelo Solicitante', 10, ypagina, maxWidth);
            doc.setFontStyle('normal');
            ypagina = addTextWithLineBreakAndStyle('Amostra: ' + pdfData.amostra, 10, ypagina, 180, 1);
            ypagina = addTextWithLineBreakAndStyle('Material: ' + pdfData.material, 10, ypagina, maxWidth, 1);
            ypagina = addTextWithLineBreakAndStyle('Fornecedor: ' + pdfData.fornecedor, 10, ypagina, maxWidth, 1);
            ypagina = addTextWithLineBreakAndStyle('Ensaio(s) / Análise(s) Solicitado(s): ' + '    Ensaio de Dobramento Lateral – Conforme norma ASME IX.', 10, ypagina, maxWidth, 2);
            
            if (ypagina < 70) ypagina = 70;

            // Resultados
            doc.setFontSize(12);
            doc.setFontStyle('bold');
            ypagina += 5;
            ypagina = addTextWithLineBreak('RESULTADO OBTIDOS', 80, ypagina, maxWidth);
            doc.setFontSize(9);

            function drawDobramentoTable(data) {
                const startX = 10;
                const startY = ypagina;
                const rowHeight = 8;
                const colWidths = [20, 60, 55, 55];

                // Cabeçalho
                doc.setFillColor(192, 192, 192);
                doc.rect(startX, startY, colWidths.reduce((a, b) => a + b), rowHeight, 'F');
                doc.setFontStyle('bold');
                doc.setTextColor(0, 0, 0);
                let currentX = startX;
                const headers = ['CP','Identificação', 'Tipo de Dobramento', 'Dimensões (mm)'];
                headers.forEach((header, i) => {
                    doc.text(header, currentX + colWidths[i] / 2, startY + rowHeight / 2, { align: 'center', baseline: 'middle' });
                    currentX += colWidths[i];
                });

                ypagina += rowHeight;

                // Corpo da Tabela
                doc.setFontStyle('normal');
                data.forEach(rowData => {
                    currentX = startX;
                    const row = [rowData.cp, rowData.dimensoes, rowData.tipo, rowData.identificacao];
                    row.forEach((cell, i) => {
                        doc.rect(currentX, ypagina, colWidths[i], rowHeight);
                        doc.text(String(cell), currentX + colWidths[i] / 2, ypagina + rowHeight / 2, { align: 'center', baseline: 'middle' });
                        currentX += colWidths[i];
                    });
                    ypagina += rowHeight;
                });
            }

            if (pdfData.dobramento_data && pdfData.dobramento_data.length > 0) {
                drawDobramentoTable(pdfData.dobramento_data);
            } else {
                ypagina = addTextWithLineBreak('Nenhum resultado de dobramento para exibir.', 10, ypagina, maxWidth);
            }
            
            ypagina = addTextWithLineBreakAndStyle('Nota: ' + pdfData.nota, 9, ypagina +4, maxWidth, 4);
            ypagina = addTextWithLineBreakAndStyle('Metal de Solda: ' + pdfData.metal_solda, 9, ypagina, maxWidth, 4);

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
            doc.setFontStyle('normal');
            ypagina = addTextWithLineBreakAndStyle('Conclusão: ' + pdfData.conclusao, 9, ypagina, maxWidth, 4);
            ypagina = addTextWithLineBreakAndStyle('Comentarios: ' + pdfData.comentarios, 9, ypagina, maxWidth, 4);

            if(ypagina < 199) ypagina = 199;

            // Equipamentos
            function drawEquipamentosRow(leftText, rightText) {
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
            drawEquipamentosRow(pdfData.equipamentos.text3, pdfData.equipamentos.text4);
            drawEquipamentosRow(pdfData.equipamentos.text5, pdfData.equipamentos.text6);
            
            doc.rect(9, ypagina - 1 - tamanhoQuadradinho / 2, tamanhoQuadradinho, tamanhoQuadradinho, 'F');
            drawEquipamentosRow(pdfData.equipamentos.text7, pdfData.equipamentos.text8);
            drawEquipamentosRow(pdfData.equipamentos.text12, pdfData.equipamentos.text10);

            doc.rect(9, ypagina - 1 - tamanhoQuadradinho / 2, tamanhoQuadradinho, tamanhoQuadradinho, 'F');
            drawEquipamentosRow(pdfData.equipamentos.text13, '');
            drawEquipamentosRow(pdfData.equipamentos.text14, '');

            if(ypagina < 238) ypagina = 238;

            // Procedimentos
            doc.setFontSize(9);
            doc.setFontStyle('bold');
            ypagina = addTextWithLineBreak('Procedimentos / Métodos / Normas de referêcias:', 9, ypagina, maxWidth);
            doc.setFontStyle('normal');
            pdfData.procedimentos.forEach(proc => {
                ypagina = addTextWithLineBreak(proc, 9, ypagina, maxWidth);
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
            doc.text('   Data de Recepção', 9, ypagina);
            doc.text('Data de Conclusão', 60, ypagina);
            doc.text('Responsáveis Técnicos', 130, ypagina);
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
            doc.text('Leonardo Martins T.\nTécnico de Laboratório', 110, ypagina);
            doc.text('Johnny A. Pereira\nTécnico Responsável\nCREA SP 5063009411', 150, ypagina);
            doc.line(9, ypagina + 8, 200, ypagina + 8);
            doc.setFontSize(8);
            ypagina += 12;
            doc.text('Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita da QualyService.', 22, ypagina, { maxWidth: 120 });
            doc.text('Formulário n° QS-LAB-002 Rev.: 0' + pdfData.revisao + ';', 150, ypagina, { maxWidth: 50 });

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
    </script>
</body>
</html>