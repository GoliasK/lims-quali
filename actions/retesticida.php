<?php
session_start();
ini_set('default_charset', 'UTF-8');

require_once '../config.php';

// --- Helper Functions ---
function s($value) {
    return empty($value) ? '-' : $value;
}

// --- Database and Session Data ---
$ordem_servico = $_SESSION['ordem_servico'] ?? 0;
$id = $_SESSION['id'] ?? 0;
$cliente_id_sess = $_SESSION['cliente_id'] ?? '0';
$os_sess = $_SESSION['id'] ?? '0';
$materialName = $_SESSION['material'] ?? '';

$conn = connectToDatabase('relatorios');
$dbMaterial = connectToDatabase('material');

// --- Fetch Material Specification ---
$Limite_Resistencia_min = '-';
$Limite_Escoamento_min = '-';
$Alongamento_min = '-';
$Reducao_Area_min = '-';
$Limite_Resistencia_max = '-';
$Limite_Escoamento_max = '-';
$Alongamento_max = '-';
$Reducao_Area_max = '-';

if (!empty($materialName)) {
    try {
        $stmtSpec = $dbMaterial->prepare(
            "SELECT Limite_Resistencia_min, Limite_Escoamento_min, Alongamento_min, Reducao_Area_min,
                    Limite_Resistencia_max, Limite_Escoamento_max, Alongamento_max, Reducao_Area_max
             FROM especificacao
             WHERE amostra = ?
               AND versao = (SELECT MAX(versao) FROM especificacao WHERE amostra = ?)"
        );
        $stmtSpec->bind_param('ss', $materialName, $materialName);
        $stmtSpec->execute();
        $resSpec = $stmtSpec->get_result();
        if ($r = $resSpec->fetch_assoc()) {
            $Limite_Resistencia_min = $r['Limite_Resistencia_min'] ?? '-';
            $Limite_Escoamento_min  = $r['Limite_Escoamento_min'] ?? '-';
            $Alongamento_min        = $r['Alongamento_min'] ?? '-';
            $Reducao_Area_min       = $r['Reducao_Area_min'] ?? '-';
            $Limite_Resistencia_max = $r['Limite_Resistencia_max'] ?? '-';
            $Limite_Escoamento_max  = $r['Limite_Escoamento_max'] ?? '-';
            $Alongamento_max        = $r['Alongamento_max'] ?? '-';
            $Reducao_Area_max       = $r['Reducao_Area_max'] ?? '-';
        }
    } catch (Throwable $e) {
        // silent error
    }
}

// --- Revision and Sequence Calculation ---
$sql_revisao = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia, ensaio_tracao 
                FROM ensaio_tracao 
                WHERE id = ?";
$stmt = $conn->prepare($sql_revisao);
$stmt->bind_param("i", $ordem_servico);
$stmt->execute();
$result_revisao = $stmt->get_result();

$revisao = 0;
$sequencia = 1;
$ensaio_tracao = '';

if ($row = $result_revisao->fetch_assoc()) {
    $ensaio_tracao = $row['ensaio_tracao'];
    $revisao = ($row['max_revisao'] <= 1) ? 0 : 0;
    $sequencia = ($row['max_sequencia'] !== null) ? $row['max_sequencia'] + 1 : 1;
}
$stmt->close();

// --- Report Number Generation ---
$ano = date("y");
$cliente_id = str_pad($cliente_id_sess, 4, "0", STR_PAD_LEFT);
$os = str_pad($os_sess, 4, "0", STR_PAD_LEFT);
$cod_teste = "14";
$num_relatorio = "$ano.$cliente_id.$os.$cod_teste.R0$revisao";

// --- POST Data Handling ---
$responsavel = s($_POST['responsavel'] ?? '');
$conclusao = s($_POST['conclusao'] ?? '');
$comentarios = s($_POST['comentarios'] ?? '');
$procediment = s($_POST['procediment'] ?? '');
$prioridade1 = s($_POST['prioridade1'] ?? '');
$prioridade2 = s($_POST['prioridade2'] ?? '');
$prioridade3 = s($_POST['prioridade3'] ?? '');
$prioridade4 = s($_POST['prioridade4'] ?? '');

$limite_resistencia = s($_POST['Limite_Resistencia'] ?? '');
$limite_escoamento = s($_POST['Limite_Escoamento'] ?? '');
$alongamento = s($_POST['Alongamento'] ?? '');
$reducao_area = s($_POST['Reducao_Area'] ?? '');

// --- Procedure Text Generation ---
$procediment_ = '';
$prioridade_1 = '';
$prioridade_2 = '';
$prioridade_3 = '';
$prioridade_4 = '';

switch ($procediment) {
    case 1: $procediment_ = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021."; break;
    case 2: $procediment_ = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023."; break;
    case 3: $procediment_ = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)."; break;
    case 4: $procediment_ = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente."; break;
    case 5: $procediment_ = "Procedimento interno IT 001."; break;
}
switch ($prioridade1) {
    case 1: $prioridade_1 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021."; break;
    case 2: $prioridade_1 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023."; break;
    case 3: $prioridade_1 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)."; break;
    case 4: $prioridade_1 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente."; break;
    case 5: $prioridade_1 = "Procedimento interno IT 001."; break;
}
switch ($prioridade2) {
    case 1: $prioridade_2 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021."; break;
    case 2: $prioridade_2 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023."; break;
    case 3: $prioridade_2 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)."; break;
    case 4: $prioridade_2 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente."; break;
    case 5: $prioridade_2 = "Procedimento interno IT 001."; break;
}
switch ($prioridade3) {
    case 1: $prioridade_3 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021."; break;
    case 2: $prioridade_3 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023."; break;
    case 3: $prioridade_3 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)."; break;
    case 4: $prioridade_3 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente."; break;
    case 5: $prioridade_3 = "Procedimento interno IT 001."; break;
}
switch ($prioridade4) {
    case 1: $prioridade_4 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021."; break;
    case 2: $prioridade_4 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023."; break;
    case 3: $prioridade_4 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)."; break;
    case 4: $prioridade_4 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente."; break;
    case 5: $prioridade_4 = "Procedimento interno IT 001."; break;
}

// --- Database Insertion ---
$estadoSql = 1;
$cliente_session = $_SESSION['cliente'] ?? '';
$versao_session = $_SESSION['versao'] ?? '';
$endereco_session = $_SESSION['END_EMPRESA'] ?? '';

$sql_insert = "INSERT INTO ensaio_tracao (id_cod, num_relatorio, Limite_Resistencia, Limite_Escoamento, Alongamento, Reducao_Area, conclusao, comentarios, procediment, sequencia, responsavel, COD, revisao, versao, id, estadoSql, ensaio_tracao, prioridade1, prioridade2, prioridade3, prioridade4, endereco, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt_insert = $conn->prepare($sql_insert);
$types = "isssssssisssdisisssssssssss";
$stmt_insert->bind_param($types, 
    $cliente_id, $num_relatorio, $limite_resistencia, $limite_escoamento, $alongamento, $reducao_area, $conclusao, $comentarios, $procediment, $sequencia, $responsavel, $cliente_session, $revisao, $versao_session, $id, $estadoSql, $ensaio_tracao, $prioridade1, $prioridade2, $prioridade3, $prioridade4, $endereco_session, $procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4
);
if (!$stmt_insert->execute()) {
    error_log("Erro ao inserir dados em ensaio_tracao: " . $stmt_insert->error);
}
$stmt_insert->close();

// --- Machine Data Fetching ---
$dbMaquinas = connectToDatabase('maquinas');
$sql_maquina = "SELECT maquina_de_ensaio_universal_ensaio_tracao, modelo_maquina_de_ensaio, certificado_de_calibracao_maquina_de_ensaio, paquimetro_universal, certificado_de_calibracao_paquimetro_universal, termohigrometro, certificado_de_calibracao_termohigrometro FROM ensaio_tracao ORDER BY CODM DESC LIMIT 1";
$result_maquina = $dbMaquinas->query($sql_maquina);
$maquina_data = $result_maquina->fetch_assoc() ?? [];
$dbMaquinas->close();
$conn->close();

// --- Prepare Data for PDF ---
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
    'procedimentos' => array_values(array_filter([$procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4])),
    'tracao_data' => [
        'especificado' => [
            'min' => [
                'resistencia' => $Limite_Resistencia_min,
                'escoamento' => $Limite_Escoamento_min,
                'alongamento' => $Alongamento_min,
                'reducao' => $Reducao_Area_min
            ],
            'max' => [
                'resistencia' => $Limite_Resistencia_max,
                'escoamento' => $Limite_Escoamento_max,
                'alongamento' => $Alongamento_max,
                'reducao' => $Reducao_Area_max
            ]
        ],
        'obtido' => [
            'resistencia' => $limite_resistencia,
            'escoamento' => $limite_escoamento,
            'alongamento' => $alongamento,
            'reducao' => $reducao_area
        ]
    ],
    'equipamentos' => [
        'text1' => 'Equipamentos utilizados na realização dos ensaios',
        'text2' => 'Condições ambientais dos ensaios',
        'text3' => '   ' . ($maquina_data['maquina_de_ensaio_universal_ensaio_tracao'] ?? '') . ' ' . ($maquina_data['modelo_maquina_de_ensaio'] ?? ''),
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
    <title>Gerar PDF - Ensaio de Tração</title>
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
                if (!text || text.trim() === '') return y;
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
                var linesToAdd = Math.min(textLines.length, maxLines || textLines.length);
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
            ypagina = addTextWithLineBreakAndStyle('Ensaio(s) / Análise(s) Solicitado(s): ' + '    Ensaio de Tração', 10, ypagina, maxWidth, 2);
            
            if (ypagina < 87) ypagina = 87;

            // Resultados
            doc.setFontSize(12);
            doc.setFontStyle('bold');
            ypagina += 5;
            ypagina = addTextWithLineBreak('RESULTADO OBTIDOS', 80, ypagina, maxWidth);
            doc.setFontSize(9);

            function drawTracaoTable(data) {
                const startX = 9;
                const startY = ypagina;
                const rowHeight = 8;
                const colWidths = [50, 35, 35, 35, 36];

                // Cabeçalho
                doc.setFillColor(192, 192, 192);
                doc.rect(startX, startY, colWidths.reduce((a, b) => a + b), rowHeight * 2, 'F');
                doc.setFontStyle('bold');
                doc.setTextColor(0, 0, 0);
                
                function drawCenteredText(text, x, y, width, height) {
                    var textLines = doc.splitTextToSize(text, width - 2);
                    var textY = y + (height - (textLines.length * 4)) / 2 + 3;
                    doc.text(textLines, x + width / 2, textY, { align: 'center' });
                }

                drawCenteredText('Limite de Resistência (MPa)', startX + colWidths[0], startY, colWidths[1], rowHeight * 2);
                drawCenteredText('Limite de Escoamento (MPa)', startX + colWidths[0] + colWidths[1], startY, colWidths[2], rowHeight * 2);
                drawCenteredText('Alongamento (%)', startX + colWidths[0] + colWidths[1] + colWidths[2], startY, colWidths[3], rowHeight * 2);
                drawCenteredText('Redução de Área (%)', startX + colWidths[0] + colWidths[1] + colWidths[2] + colWidths[3], startY, colWidths[4], rowHeight * 2);

                ypagina += rowHeight * 2;

                // Corpo da Tabela
                doc.setFontStyle('normal');
                const rows = [
                    { title: 'Especificado Mínimo', values: data.especificado.min },
                    { title: 'Especificado Máximo', values: data.especificado.max },
                    { title: 'Obtido', values: data.obtido }
                ];

                rows.forEach(rowData => {
                    let currentX = startX;
                    doc.rect(currentX, ypagina, colWidths[0], rowHeight);
                    doc.text(rowData.title, currentX + 2, ypagina + rowHeight / 2 + 2);
                    currentX += colWidths[0];

                    const values = [rowData.values.resistencia, rowData.values.escoamento, rowData.values.alongamento, rowData.values.reducao];
                    values.forEach((cell, i) => {
                        doc.rect(currentX, ypagina, colWidths[i+1], rowHeight);
                        doc.text(String(cell), currentX + colWidths[i+1] / 2, ypagina + rowHeight / 2 + 2, { align: 'center' });
                        currentX += colWidths[i+1];
                    });
                    ypagina += rowHeight;
                });
            }

            if (pdfData.tracao_data) {
                drawTracaoTable(pdfData.tracao_data);
            }

            if(ypagina < 140) ypagina = 140;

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
