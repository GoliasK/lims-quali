<?php
session_start();
ini_set('default_charset', 'UTF-8');

require_once '../config.php';

// --- Funções Auxiliares ---
function s($value) {
    return empty($value) ? '-' : $value;
}

function safe_num_val($value) {
    return is_numeric($value) ? $value : 0;
}

// --- Dados da Sessão e Conexão com o Banco ---
$ordem_servico = $_SESSION['ordem_servico'] ?? 0;
$id = $_SESSION['id'] ?? 0;
$cliente_id_sess = $_SESSION['cliente_id'] ?? '0';
$os_sess = $_SESSION['id'] ?? '0';
$materialName = $_SESSION['material'] ?? '';
$codCliente = $_SESSION['cliente'] ?? '';
$versaoCliente = $_SESSION['versao'] ?? '';
$enderecoCliente = $_SESSION['END_EMPRESA'] ?? '';

$conn = connectToDatabase('relatorios');
$dbMaterial = connectToDatabase('material');

// --- Busca Especificação do Material ---
$limiteTracaoMin = '-';
if (!empty($materialName)) {
    try {
        $stmtSpec = $dbMaterial->prepare(
            "SELECT Limite_de_Tracao FROM especificacao WHERE amostra = ? AND versao = (SELECT MAX(versao) FROM especificacao WHERE amostra = ?)"
        );
        $stmtSpec->bind_param('ss', $materialName, $materialName);
        $stmtSpec->execute();
        $resSpec = $stmtSpec->get_result();
        if ($r = $resSpec->fetch_assoc()) {
            $limiteTracaoMin = $r['Limite_de_Tracao'] ?? '-';
        }
        $stmtSpec->close();
    } catch (Throwable $e) {
        // Erro silencioso
    }
}
$dbMaterial->close();

// --- Cálculo de Revisão e Sequência ---
$revisao = 0;
$sequencia = 1;
$stmt_rev = $conn->prepare("SELECT MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia FROM ensaio_tracao_solda_ASME_IX WHERE id = ?");
$stmt_rev->bind_param("i", $ordem_servico);
$stmt_rev->execute();
$result_rev = $stmt_rev->get_result();
if ($row_rev = $result_rev->fetch_assoc()) {
    $revisao = ($_POST['edic'] == 1) ? ($row_rev['max_revisao'] ?? 0) + 1 : 0;
    $sequencia = ($row_rev['max_sequencia'] ?? 0) + 1;
}
$stmt_rev->close();

// --- Geração do Número do Relatório ---
$ano = date("y");
$cliente_id_str = str_pad($cliente_id_sess, 4, "0", STR_PAD_LEFT);
$os_str = str_pad($os_sess, 4, "0", STR_PAD_LEFT);
$cod_teste = "15";
$num_relatorio = "$ano.$cliente_id_str.$os_str.$cod_teste.R0$revisao";

// --- Tratamento dos Dados do POST ---
$responsavel = s($_POST['responsavel'] ?? '');
$conclusao = s($_POST['conclusao'] ?? '');
$comentarios = s($_POST['comentarios'] ?? '');
$procediment = s($_POST['procediment'] ?? '');
$prioridade1 = s($_POST['prioridade1'] ?? '');
$prioridade2 = s($_POST['prioridade2'] ?? '');
$prioridade3 = s($_POST['prioridade3'] ?? '');
$prioridade4 = s($_POST['prioridade4'] ?? '');

$cp_data = [];
for ($i = 1; $i <= 4; $i++) {
    if (!empty($_POST["dlc$i"]) || !empty($_POST["limtresis$i"])) {
        $cp_data[] = [
            'dlc' => s($_POST["dlc$i"] ?? ''),
            'largcp' => s($_POST["largcp$i"] ?? ''),
            'especp' => s($_POST["especp$i"] ?? ''),
            'area' => s($_POST["area$i"] ?? ''),
            'formax' => s($_POST["formax$i"] ?? ''),
            'limtresis' => s($_POST["limtresis$i"] ?? ''),
            'localfrat' => s($_POST["localfrat$i"] ?? '')
        ];
    }
}

// --- Geração do Texto dos Procedimentos ---
function descricaoProcedimento($p) {
    switch ($p) {
        case 1: return "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
        case 2: return "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(a)";
        case 3: return "Procedimento interno IT 001";
        case 4: return "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente";
        default: return "";
    }
}
$procediment_ = descricaoProcedimento($procediment);
$prioridade_1 = descricaoProcedimento($prioridade1);
$prioridade_2 = descricaoProcedimento($prioridade2);
$prioridade_3 = descricaoProcedimento($prioridade3);
$prioridade_4 = descricaoProcedimento($prioridade4);

// --- Inserção no Banco de Dados ---
$estadoSql = 1;

// Variáveis temporárias para bind_param
$largcp1 = $cp_data[0]['largcp'] ?? '-';
$especp1 = $cp_data[0]['especp'] ?? '-';
$area1 = $cp_data[0]['area'] ?? '-';
$formax1 = $cp_data[0]['formax'] ?? '-';
$limtresis1 = $cp_data[0]['limtresis'] ?? '-';
$localfrat1 = $cp_data[0]['localfrat'] ?? '-';
$dlc1 = $cp_data[0]['dlc'] ?? '-';

$largcp2 = $cp_data[1]['largcp'] ?? '-';
$especp2 = $cp_data[1]['especp'] ?? '-';
$area2 = $cp_data[1]['area'] ?? '-';
$formax2 = $cp_data[1]['formax'] ?? '-';
$limtresis2 = $cp_data[1]['limtresis'] ?? '-';
$localfrat2 = $cp_data[1]['localfrat'] ?? '-';
$dlc2 = $cp_data[1]['dlc'] ?? '-';

$largcp3 = $cp_data[2]['largcp'] ?? '-';
$especp3 = $cp_data[2]['especp'] ?? '-';
$area3 = $cp_data[2]['area'] ?? '-';
$formax3 = $cp_data[2]['formax'] ?? '-';
$limtresis3 = $cp_data[2]['limtresis'] ?? '-';
$localfrat3 = $cp_data[2]['localfrat'] ?? '-';
$dlc3 = $cp_data[2]['dlc'] ?? '-';

$largcp4 = $cp_data[3]['largcp'] ?? '-';
$especp4 = $cp_data[3]['especp'] ?? '-';
$area4 = $cp_data[3]['area'] ?? '-';
$formax4 = $cp_data[3]['formax'] ?? '-';
$limtresis4 = $cp_data[3]['limtresis'] ?? '-';
$localfrat4 = $cp_data[3]['localfrat'] ?? '-';
$dlc4 = $cp_data[3]['dlc'] ?? '-';

$sql_insert = "INSERT INTO ensaio_tracao_solda_ASME_IX (sequencia, responsavel, COD, conclusao, comentarios, estadoSql, versao, id, revisao, id_cod, num_relatorio, procediment, prioridade1, prioridade2, prioridade3, prioridade4, endereco, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4, largcp1, especp1, area1, formax1, limtresis1, localfrat1, dlc1, largcp2, especp2, area2, formax2, limtresis2, localfrat2, dlc2, largcp3, especp3, area3, formax3, limtresis3, localfrat3, dlc3, largcp4, especp4, area4, formax4, limtresis4, localfrat4, dlc4)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt_insert = $conn->prepare($sql_insert);
$types = "issssisdisssssssssssssssssssssssssssssssssssssssss";
$stmt_insert->bind_param($types,
    $sequencia, $responsavel, $codCliente, $conclusao, $comentarios, $estadoSql, $versaoCliente, $id, $revisao, $cliente_id_str, $num_relatorio, $procediment, $prioridade1, $prioridade2, $prioridade3, $prioridade4, $enderecoCliente, $procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4,
    $largcp1, $especp1, $area1, $formax1, $limtresis1, $localfrat1, $dlc1,
    $largcp2, $especp2, $area2, $formax2, $limtresis2, $localfrat2, $dlc2,
    $largcp3, $especp3, $area3, $formax3, $limtresis3, $localfrat3, $dlc3,
    $largcp4, $especp4, $area4, $formax4, $limtresis4, $localfrat4, $dlc4
);

if (!$stmt_insert->execute()) {
    error_log("Erro ao inserir dados em ensaio_tracao_solda_ASME_IX: " . $stmt_insert->error);
}
$stmt_insert->close();
$conn->close();

// --- Busca de Dados das Máquinas ---
$dbMaquinas = connectToDatabase('maquinas');
$sql_maquina = "SELECT maquina_de_ensaio_universal_ensaio_tracao_solda_asme_ix AS maquina, modelo_maquina_de_ensaio AS modelo, certificado_de_calibracao_maquina_de_ensaio AS cert_maquina, paquimetro_universal, certificado_de_calibracao_paquimetro_universal AS cert_paq, termohigrometro, certificado_de_calibracao_termohigrometro AS cert_termo FROM ensaio_tracao_solda_asme_ix ORDER BY CODM DESC LIMIT 1";
$result_maquina = $dbMaquinas->query($sql_maquina);
$maquina_data = $result_maquina->fetch_assoc() ?? [];
$dbMaquinas->close();

// --- Preparação dos Dados para o PDF ---
$pdf_data = [
    'cliente' => $_SESSION['cliente'] ?? '',
    'endereco' => $enderecoCliente,
    'amostra' => $_SESSION['amostra'] ?? '',
    'material' => $_SESSION['material'] ?? '',
    'fornecedor' => $_SESSION['fornecedor'] ?? '',
    'num_relatorio' => $num_relatorio,
    'revisao' => $revisao,
    'data_entrada' => $_SESSION['data_entrada'] ?? date('Y-m-d'),
    'solicitado' => 'Ensaio de Tração de Solda - Conforme norma ASME IX.',
    'conclusao' => $conclusao,
    'comentarios' => $comentarios,
    'procedimentos' => array_values(array_filter([$procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4])),
    'resultados' => [
        'requisito' => $limiteTracaoMin,
        'cps' => $cp_data
    ],
    'equipamentos' => [
        'text1' => 'Equipamentos utilizados na realização dos ensaios',
        'text2' => 'Condições ambientais dos ensaios',
        'text3' => '   ' . s($maquina_data['maquina'] ?? '') . ' ' . s($maquina_data['modelo'] ?? ''),
        'text4' => 'Temperatura de realização do ensaio/análise',
        'text5' => 'Certificado Calibração n°:       ' . s($maquina_data['cert_maquina'] ?? ''),
        'text6' => 'Condições Ambientais',
        'text7' => '   ' . s($maquina_data['paquimetro_universal'] ?? ''),
        'text8' => 'Temperatura          22°C',
        'text10' => 'Umidade		50%',
        'text12' => 'Certificado Calibração n°:       ' . s($maquina_data['cert_paq'] ?? ''),
        'text13' => '   ' . s($maquina_data['termohigrometro'] ?? ''),
        'text14' => 'Certificado Calibração n°:       ' . s($maquina_data['cert_termo'] ?? ''),
    ]
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Gerar PDF - Ensaio de Tração de Solda ASME IX</title>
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

            // Funções auxiliares de renderização
            function addTextWithLineBreak(text, x, y, maxWidth, v_space) {
                if (!text || text.trim() === '') return y;
                var textLines = doc.splitTextToSize(text, maxWidth);
                doc.text(textLines, x, y);
                return y + (textLines.length * (v_space || 4.5));
            }

            function addTextWithLineBreakAndStyle(text, x, y, maxWidth, maxLines, v_space_line, v_space_total) {
                let y_i = y;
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
                var textLines = doc.splitTextToSize(parts[1].trim(), availableWidth);
                var linesToAdd = maxLines ? Math.min(textLines.length, maxLines) : textLines.length;

                for (var i = 0; i < linesToAdd; i++) {
                    let currentY = y + (i * (v_space_line || 4.5));
                    if (i === 0) doc.text(textLines[i], secondPartX, currentY);
                    else doc.text(textLines[i], x, currentY);
                }
                return y_i + (linesToAdd * (v_space_total || 4.5));
            }

            // Cabeçalho do Relatório
            doc.setFontSize(10);
            ypagina = addTextWithLineBreakAndStyle('Solicitante: ' + pdfData.cliente, 10, ypagina, maxWidth, 1);
            ypagina = addTextWithLineBreakAndStyle('Endereço: ' + pdfData.endereco, 10, ypagina, maxWidth, 2);
            doc.setFontStyle('bold');
            ypagina += 2;
            ypagina = addTextWithLineBreak('Identificação Fornecida Pelo Solicitante', 10, ypagina, maxWidth, 4.5);
            doc.setFontStyle('normal');
            ypagina = addTextWithLineBreakAndStyle('Amostra: ' + pdfData.amostra, 10, ypagina, 180, 1);
            ypagina = addTextWithLineBreakAndStyle('Material: ' + pdfData.material, 10, ypagina, maxWidth, 1);
            ypagina = addTextWithLineBreakAndStyle('Fornecedor: ' + pdfData.fornecedor, 10, ypagina, maxWidth, 1);
            ypagina = addTextWithLineBreakAndStyle('Solicitado(s): ' + pdfData.solicitado, 10, ypagina, maxWidth, 2);

            if (ypagina < 87) ypagina = 87;

            // Resultados
            doc.setFontSize(12);
            doc.setFontStyle('bold');
            ypagina += 5;
            doc.text('RESULTADO OBTIDOS', 80, ypagina);
            doc.setFontSize(9);
            ypagina += 5;

            function drawAsmeTable(data) {
                const startX = 9;
                let y = ypagina;
                const rowHeight = 8;
                const headHeight = 12; // Altura para duas linhas
                const colWidths = [20, 25, 25, 30, 45, 46]; // Ajustado para 6 colunas
                const totalWidth = colWidths.reduce((a, b) => a + b);

                function drawCenteredCellText(text, x, y, width, height) {
                    var textLines = doc.splitTextToSize(String(text), width - 2);
                    var textY = y + (height / 2);
                    doc.text(textLines, x + width / 2, textY, { align: 'center', baseline: 'middle' });
                }

                // Cabeçalho
                doc.setFillColor(192, 192, 192);
                doc.rect(startX, y, totalWidth, headHeight, 'F');
                doc.setFontStyle('bold');
                doc.setTextColor(0, 0, 0);

                let currentX = startX;
                const headerY1 = y + 3.5;
                const headerY2 = y + 8.5;

                // Coluna 1: CP’s
                doc.text('CP’s', currentX + colWidths[0] / 2, y + headHeight / 2, { align: 'center', baseline: 'middle' });
                currentX += colWidths[0];

                // Coluna 2: L x E (mm)
                doc.text('L x E', currentX + colWidths[1] / 2, headerY1, { align: 'center' });
                doc.text('(mm)', currentX + colWidths[1] / 2, headerY2, { align: 'center' });
                currentX += colWidths[1];

                // Coluna 3: Área (mm²)
                doc.text('Área', currentX + colWidths[2] / 2, headerY1, { align: 'center' });
                doc.text('(mm²)', currentX + colWidths[2] / 2, headerY2, { align: 'center' });
                currentX += colWidths[2];

                // Coluna 4: Força Máxima (N)
                doc.text('Força Máxima', currentX + colWidths[3] / 2, headerY1, { align: 'center' });
                doc.text('(N)', currentX + colWidths[3] / 2, headerY2, { align: 'center' });
                currentX += colWidths[3];

                // Coluna 5: Limite de Resistência (MPa)
                doc.text('Limite de Resistência', currentX + colWidths[4] / 2, headerY1, { align: 'center' });
                doc.text('(MPa)', currentX + colWidths[4] / 2, headerY2, { align: 'center' });
                currentX += colWidths[4];

                // Coluna 6: Local da Fratura / Tipo
                doc.text('Local da Fratura /', currentX + colWidths[5] / 2, headerY1, { align: 'center' });
                doc.text('Tipo', currentX + colWidths[5] / 2, headerY2, { align: 'center' });

                y += headHeight;

                // Corpo da Tabela
                doc.setFontStyle('normal');

                data.cps.forEach(cp => {
                    currentX = startX;
                    const values = [
                        cp.dlc,
                        `${cp.largcp} x ${cp.especp}`,
                        cp.area,
                        cp.formax,
                        cp.limtresis,
                        cp.localfrat
                    ];

                    values.forEach((cell, i) => {
                        doc.rect(currentX, y, colWidths[i], rowHeight);
                        drawCenteredCellText(cell, currentX, y, colWidths[i], rowHeight);
                        currentX += colWidths[i];
                    });
                    y += rowHeight;
                });
                ypagina = y;
            }

            if (pdfData.resultados) {
                drawAsmeTable(pdfData.resultados);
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
            
            ypagina += 1;
            const tamanhoQuadradinho = 1;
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
            ypagina = addTextWithLineBreak('Procedimentos / Métodos / Normas de referências:', 9, ypagina, maxWidth, 4.5);
            doc.setFontStyle('normal');
            pdfData.procedimentos.forEach(proc => {
                ypagina = addTextWithLineBreak(proc, 9, ypagina, maxWidth, 4.5);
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

            // Cabeçalho Final e Número do Relatório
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
            
            // Redireciona para evitar reenvio do formulário
            // window.location.href = '../some-success-page.php'; 
        }
    </script>
</body>
</html>