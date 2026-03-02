<?php
session_start();
ini_set('default_charset', 'UTF-8');

require_once '../config.php';

// Conexões com o banco de dados
$conn = connectToDatabase('relatorio');
$ronn = connectToDatabase('maquinas');
$dbCliente = connectToDatabase('cliente');

// Coleta de dados da sessão
$ordem_servico = $_SESSION['ordem_servico'];
$COD = $_SESSION['cliente'];
$versao = $_SESSION['versao'];
$endereco = $_SESSION['END_EMPRESA'];
$cliente_id = str_pad($_SESSION['cliente_id'], 4, "0", STR_PAD_LEFT);
$os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT);

// Atualiza o endereço do cliente se foi editado
$edited_endereco = $_POST['endereco_editavel'] ?? $endereco;
if ($dbCliente && $edited_endereco !== $endereco) {
    $update_sql = "UPDATE clientes SET Endereco = ? WHERE COD_CLIENTE = ?";
    $stmt_update = $dbCliente->prepare($update_sql);
    if ($stmt_update) {
        $client_id_for_update = $_SESSION['cliente_id'];
        $stmt_update->bind_param("ss", $edited_endereco, $client_id_for_update);
        if (!$stmt_update->execute()) {
            error_log("Erro ao atualizar endereço do cliente: " . $stmt_update->error);
        }
        $stmt_update->close();
    } else {
        error_log("Erro ao preparar a query de atualização de endereço: " . $dbCliente->error);
    }
}

// Lógica de revisão e sequência
$sql_revisao = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia, analise_quimica FROM analise_quimica WHERE id = ?";
$stmt = $conn->prepare($sql_revisao);
$stmt->bind_param("i", $ordem_servico);
$stmt->execute();
$result_revisao = $stmt->get_result();

$sequencia = 1;
$revisao = 0;
$analise_quimica = '';
if ($row = $result_revisao->fetch_assoc()) {
    $total_revisoes = $row['total_revisoes'];
    $max_revisao = $row['max_revisao'] ?? 0;
    $analise_quimica = $row['analise_quimica'];
    $sequencia = ($row['max_sequencia'] !== null) ? $row['max_sequencia'] + 1 : 1;
    $revisao = ($total_revisoes <= 1) ? 0 : $max_revisao + 1;
}
$stmt->close();

// Geração do número do relatório
$ano = date("y");
$cod_teste = "03";
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";

// Coleta e sanitização dos dados do formulário
function substituir_php_por_hifen($string) {
    return empty($string) ? '-' : $string;
}

$C = substituir_php_por_hifen($_POST['C']); $Mn = substituir_php_por_hifen($_POST['Mn']); $P = substituir_php_por_hifen($_POST['P']);
$S = substituir_php_por_hifen($_POST['S']); $Si = substituir_php_por_hifen($_POST['Si']); $Cr = substituir_php_por_hifen($_POST['Cr']);
$Ni = substituir_php_por_hifen($_POST['Ni']); $Mo = substituir_php_por_hifen($_POST['Mo']); $Cu = substituir_php_por_hifen($_POST['Cu']);
$N = substituir_php_por_hifen($_POST['N']); $Al = substituir_php_por_hifen($_POST['Al']); $V = substituir_php_por_hifen($_POST['V']);
$W = substituir_php_por_hifen($_POST['W']); $Co = substituir_php_por_hifen($_POST['Co']); $Ti = substituir_php_por_hifen($_POST['Ti']);
$Pb = substituir_php_por_hifen($_POST['Pb']); $B = substituir_php_por_hifen($_POST['B']); $Ca = substituir_php_por_hifen($_POST['Ca']);
$Mg = substituir_php_por_hifen($_POST['Mg']); $Ce = substituir_php_por_hifen($_POST['Ce']); $Zr = substituir_php_por_hifen($_POST['Zr']);
$Ta = substituir_php_por_hifen($_POST['Ta']); $Sn = substituir_php_por_hifen($_POST['Sn']);
$conclusao = $_POST['conclusao'];
$comentarios = $_POST['comentarios'];

// Processamento dos responsáveis
$responsavel = $_POST['responsavel'] ?? '';
$supervisor = $_POST['supervisor'] ?? '';

$staff_info = [
    "Jean Carlos dos Santos" => "Jean Carlos dos Santos\nTécnico de Laboratório Metalúrgico",
    "Fernando Penteado Schmidt" => "Fernando Penteado Schmidt\nAnalista de Laboratório Metalúrgico",
    "Vinícius Augusto do Espírito Santo" => "Vinícius Augusto do Espírito Santo\nGraduando em Engenharia Mecânica",
    "Leonardo Martins Tavares" => "Leonardo Martins Tavares\nCoordenador Técnico\nCREA 5071452434",
    "Johnny A. Pereira" => "Johnny A. Pereira\nTécnico Responsável\nCREA SP 5063009411",
];

$tecnico_responsavel_pdf = $staff_info[$responsavel] ?? '';
$supervisor_pdf = $staff_info[$supervisor] ?? '';

// Mapeamento de procedimentos
function getProcedimentoTexto($id) {
    switch ($id) {
        case 1: return "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 021.";
        case 2: return "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
        case 3: return "Preparação dos corpos de prova para o ensaio de Química.";
        case 4: return "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
        case 5: return "Procedimento interno IT 001.";
        default: return "";
    }
}
$procediment = $_POST['procediment'] ?? '';
$procediment_ = getProcedimentoTexto($procediment);
$prioridade1 = $_POST['prioridade1'] ?? '';
$prioridade_1 = getProcedimentoTexto($prioridade1);
$prioridade2 = $_POST['prioridade2'] ?? '';
$prioridade_2 = getProcedimentoTexto($prioridade2);
$prioridade3 = $_POST['prioridade3'] ?? '';
$prioridade_3 = getProcedimentoTexto($prioridade3);
$prioridade4 = $_POST['prioridade4'] ?? '';
$prioridade_4 = getProcedimentoTexto($prioridade4);

// Inserção no banco de dados
$estadoSql = 1;
$sql_insert = "INSERT INTO analise_quimica (
    id_cod, num_relatorio, C, Mn, P, S, Si, Cr, Ni, Mo, Cu, N, Al, V, W, Co, Ti, Pb, B, Ca, Mg, Ce, Zr, Ta, Sn,
    conclusao, comentarios, sequencia, procediment, responsavel, supervisor, COD, revisao, versao, id, estadoSql,
    analise_quimica, prioridade1, prioridade2, prioridade3, prioridade4, endereco, procediment_,
    prioridade_1, prioridade_2, prioridade_3, prioridade_4
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt_insert = $conn->prepare($sql_insert);
if ($stmt_insert) {
    $types = "ssssssssssssssssssssssssssssisssssisiiissssssssss";
    $stmt_insert->bind_param($types,
        $cliente_id, $num_relatorio, $C, $Mn, $P, $S, $Si, $Cr, $Ni, $Mo, $Cu, $N, $Al, $V, $W, $Co, $Ti, $Pb, $B, $Ca, $Mg, $Ce, $Zr, $Ta, $Sn,
        $conclusao, $comentarios, $sequencia, $procediment, $responsavel, $supervisor, $COD, $revisao, $versao, $ordem_servico, $estadoSql,
        $analise_quimica, $prioridade1, $prioridade2, $prioridade3, $prioridade4, $edited_endereco, $procediment_,
        $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4
    );

    if (!$stmt_insert->execute()) {
        error_log("Erro ao inserir dados: " . $stmt_insert->error);
    }
    $stmt_insert->close();
} else {
    error_log("Erro ao preparar a query de inserção: " . $conn->error);
}

// --- Mirroring templat(quimica).php logic EXACTLY ---
$maquina_de_ensaio_universal = '';
$modelo_maquina_de_ensaio = '';
$certificado_de_calibracao_maquina_de_ensaio = '';
$termohigrometro = '';
$certificado_de_calibracao_termohigrometro = '';

// Using the exact same query as the working template file
$sql_maq_mirror = "SELECT CODM, versao_maquina, maquina_de_ensaio_universal_analise_quimica,
                   modelo_maquina_de_ensaio, certificado_de_calibracao_maquina_de_ensaio,
                   termohigrometro, certificado_de_calibracao_termohigrometro
            FROM analise_quimica
            ORDER BY CODM DESC
            LIMIT 1";
$res_maq_mirror = $ronn->query($sql_maq_mirror);
if ($res_maq_mirror && $res_maq_mirror->num_rows > 0) {
    $r = $res_maq_mirror->fetch_assoc();
    $maquina_de_ensaio_universal = (string) ($r['maquina_de_ensaio_universal_analise_quimica'] ?? '');
    $modelo_maquina_de_ensaio    = (string) ($r['modelo_maquina_de_ensaio'] ?? '');
    $certificado_de_calibracao_maquina_de_ensaio = (string) ($r['certificado_de_calibracao_maquina_de_ensaio'] ?? '');
    $termohigrometro = (string) ($r['termohigrometro'] ?? '');
    $certificado_de_calibracao_termohigrometro = (string) ($r['certificado_de_calibracao_termohigrometro'] ?? '');
} else {
	error_log("Requinstida.php: A consulta ao banco de dados 'maquinas.analise_quimica' não retornou resultados.");
}

// Preparação dos dados do equipamento para o PDF
$equipamentos_pdf = [];
if (empty($maquina_de_ensaio_universal)) {
    $equipamentos_pdf[] = ['Nenhum equipamento encontrado no banco de dados.', ''];
    $equipamentos_pdf[] = ['Por favor, verifique o cadastro de máquinas de Análise Química.', ''];
} else {
    $equipamentos_pdf = [
        [$maquina_de_ensaio_universal, 'Temperatura: 22°C'],
        ['Modelo: ' . $modelo_maquina_de_ensaio, 'Umidade: 50%'],
        ['Certificado: ' . $certificado_de_calibracao_maquina_de_ensaio, ''],
        [$termohigrometro, ''],
        ['Certificado: ' . $certificado_de_calibracao_termohigrometro, ''],
    ];
}
$pdf_data = [
    'cliente' => $_SESSION['cliente'],
    'endereco' => $edited_endereco,
    'amostra' => $_SESSION['amostra'],
    'material' => $_SESSION['material'],
    'fornecedor' => $_SESSION['fornecedor'],
    'num_relatorio' => $num_relatorio,
    'revisao' => $revisao,
    'data_entrada' => $_SESSION['data_entrada'],
    'data_prevista' => $_SESSION['data_prevista'],
    'tecnico_responsavel' => $tecnico_responsavel_pdf,
    'supervisor' => $supervisor_pdf,
    'elementos' => [
        'C' => $C, 'Mn' => $Mn, 'P' => $P, 'S' => $S, 'Si' => $Si, 'Cr' => $Cr, 'Ni' => $Ni, 'Mo' => $Mo, 'Cu' => $Cu, 'N' => $N, 'Al' => $Al, 'V' => $V, 'W' => $W,
        'Co' => $Co, 'Ti' => $Ti, 'Pb' => $Pb, 'B' => $B, 'Ca' => $Ca, 'Mg' => $Mg, 'Ce' => $Ce, 'Zr' => $Zr, 'Ta' => $Ta, 'Sn' => $Sn
    ],
    'spec' => [
        'C_min' => $_SESSION['C_min'] ?? '-', 'C_max' => $_SESSION['C_max'] ?? '-', 'Mn_min' => $_SESSION['Mn_min'] ?? '-', 'Mn_max' => $_SESSION['Mn_max'] ?? '-', 'P_min' => $_SESSION['P_min'] ?? '-', 'P_max' => $_SESSION['P_max'] ?? '-',
        'S_min' => $_SESSION['S_min'] ?? '-', 'S_max' => $_SESSION['S_max'] ?? '-', 'Si_min' => $_SESSION['Si_min'] ?? '-', 'Si_max' => $_SESSION['Si_max'] ?? '-', 'Cr_min' => $_SESSION['Cr_min'] ?? '-', 'Cr_max' => $_SESSION['Cr_max'] ?? '-',
        'Ni_min' => $_SESSION['Ni_min'] ?? '-', 'Ni_max' => $_SESSION['Ni_max'] ?? '-', 'Mo_min' => $_SESSION['Mo_min'] ?? '-', 'Mo_max' => $_SESSION['Mo_max'] ?? '-', 'Cu_min' => $_SESSION['Cu_min'] ?? '-', 'Cu_max' => $_SESSION['Cu_max'] ?? '-',
        'N_min' => $_SESSION['N_min'] ?? '-', 'N_max' => $_SESSION['N_max'] ?? '-', 'Al_min' => $_SESSION['Al_min'] ?? '-', 'Al_max' => $_SESSION['Al_max'] ?? '-', 'V_min' => $_SESSION['V_min'] ?? '-', 'V_max' => $_SESSION['V_max'] ?? '-',
        'W_min' => $_SESSION['W_min'] ?? '-', 'W_max' => $_SESSION['W_max'] ?? '-', 'Co_min' => $_SESSION['Co_min'] ?? '-', 'Co_max' => $_SESSION['Co_max'] ?? '-', 'Ti_min' => $_SESSION['Ti_min'] ?? '-', 'Ti_max' => $_SESSION['Ti_max'] ?? '-',
        'Pb_min' => $_SESSION['Pb_min'] ?? '-', 'Pb_max' => $_SESSION['Pb_max'] ?? '-', 'B_min' => $_SESSION['B_min'] ?? '-', 'B_max' => $_SESSION['B_max'] ?? '-', 'Ca_min' => $_SESSION['Ca_min'] ?? '-', 'Ca_max' => $_SESSION['Ca_max'] ?? '-',
        'Mg_min' => $_SESSION['Mg_min'] ?? '-', 'Mg_max' => $_SESSION['Mg_max'] ?? '-', 'Ce_min' => $_SESSION['Ce_min'] ?? '-', 'Ce_max' => $_SESSION['Ce_max'] ?? '-', 'Zr_min' => $_SESSION['Zr_min'] ?? '-', 'Zr_max' => $_SESSION['Zr_max'] ?? '-',
        'Ta_min' => $_SESSION['Ta_min'] ?? '-', 'Ta_max' => $_SESSION['Ta_max'] ?? '-', 'Sn_min' => $_SESSION['Sn_min'] ?? '-', 'Sn_max' => $_SESSION['Sn_max'] ?? '-'
    ],
    'conclusao' => $conclusao,
    'comentarios' => $comentarios,
    'procedimentos' => array_filter([$procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4]),
    'equipamentos' => $equipamentos_pdf
];

$conn->close();
$ronn->close();
$dbCliente->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerando Relatório PDF</title>
    <style>body { font-family: sans-serif; }</style>
</head>
<body>
  <div id="header" style="display:none;">
    <img src="../img/logo.png" alt="Logo" id="imagem_logo">
    <img src="../img/QRcode.jpg" alt="QRcode" id="imagem_QRcode">
  </div>
  <h1>Gerar PDF</h1>
  <p>Se o download não iniciar, verifique se o bloqueador de pop-ups está desativado.</p>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js"></script>
  <script>
    (function() {
        var doc = new jsPDF();
        var pdfData = <?php echo json_encode($pdf_data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;

        // --- Funções Auxiliares ---
        function addHeader() {
            doc.addImage(document.getElementById('imagem_logo'), 'JPEG', 10, 10, 54, 18);
            doc.addImage(document.getElementById('imagem_QRcode'), 'JPEG', 182, 9, 20, 20);

            doc.setFontSize(11);
            doc.setTextColor(0, 0, 255);
            doc.text('Laboratório de Análise e Ensaios de Materiais e Inspeções', 68, 13);
            
            doc.setFontSize(9);
            doc.setTextColor(0, 0, 0);
            doc.text('QualyService Soluções em Soldagem Teste e Controle Ltda - ME.\nRua: Barão do Rio Branco, 2.175 Centro, CEP 14160-570 Sertãozinho-SP\nFone (16) 3041-2819 e-mail: comercial@qualyservice.ind.br', 68, 17);

            doc.setFillColor(192, 192, 192);
            doc.rect(68, 25, 108, 5, 'F');
            doc.setFontStyle('bold');
            doc.text(`Relatório de Análise(s)/Ensaio(s) n°. : ${pdfData.num_relatorio}`, 70, 28.5);
        }

        function addFooter(revisao) {
            doc.setFontSize(6);
            doc.text('Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita da QualyService.', 22, 290);
            doc.text(`Formulário n° QS-LAB-002 Rev.: 0${revisao};`, 150, 290);
        }

        function drawSignatory(text, x, y) {
            if (!text) return;
            const lines = text.split('\n');
            let currentY = y;
            const baseFontSize = 8; // FIX: Font size reduced
            const smallFontSize = 7; // FIX: Font size reduced
            const lineHeight = 3.5;

            doc.setFontSize(baseFontSize);
            lines.forEach(line => {
                if (line.startsWith('CREA')) {
                    doc.setFontSize(smallFontSize);
                } else {
                    doc.setFontSize(baseFontSize);
                }
                doc.text(line, x, currentY, { align: 'center' });
                currentY += lineHeight;
            });
        }
        
        function drawCenteredText(text, x, y) {
            const textWidth = doc.getTextWidth(text);
            doc.text(text, x - (textWidth / 2), y);
        }
        function drawDocumentFooter() {
            y += 2;
            doc.line(9, y, 201, y);
            y = 265;
            doc.setFillColor(192, 192, 192);
            doc.rect(9, y, 192, 5, 'F');
            doc.line(9, y, 201, y);
            y += 3.5;
            doc.setFontSize(10);
            doc.setFontStyle('bold');
            doc.text('Data de Recepção', 25, y);
            doc.text('Data de Conclusão', 75, y);
            doc.text('Responsáveis Técnicos', 145, y, {align: 'center'});
            y += 2;
            doc.line(9, y, 201, y);
            y += 4;
            
            doc.setFontSize(9);
            doc.setFontStyle('bold');
            const dataEnt = pdfData.data_entrada ? new Date(pdfData.data_entrada + 'T00:00:00').toLocaleDateString('pt-BR') : '-';
            const dataConc = pdfData.data_prevista ? new Date(pdfData.data_prevista + 'T00:00:00').toLocaleDateString('pt-BR') : '-'; // FIX: data_provista -> data_prevista
            doc.text(dataEnt, 30, y+3);
            doc.text(dataConc, 80, y+3);
            doc.setFontStyle('normal');
            drawSignatory(pdfData.tecnico_responsavel, 132, y); // FIX: Adjusted X and Y
            drawSignatory(pdfData.supervisor, 182, y); // FIX: Adjusted X and Y
            
            y += 8;
            doc.line(9, y, 201, y);
            y += 10;
            addFooter(pdfData.revisao);
        }

        // --- Geração do PDF ---
        addHeader();
        doc.setFontStyle('normal');
        doc.setFontSize(9);

        const drawField = (y, label, value, indent = 0) => {
            const x = 10 + indent;
            const valueX = x + doc.getTextWidth(label) + 2;
            const maxWidth = 200 - valueX;
            const lines = doc.splitTextToSize(String(value || '-'), maxWidth);
            
            doc.setFontStyle('bold');
            doc.text(label, x, y);
            doc.setFontStyle('normal');
            doc.text(lines, valueX, y);
            
            return y + lines.length * 4.5;
        };

        let y = 37;
        y = drawField(y, 'Solicitante: ', pdfData.cliente);
        y = drawField(y, 'Endereço: ', pdfData.endereco);
        doc.setFontStyle('bold');
        doc.text('Identificação Fornecida Pelo Solicitante', 10, y);
        y += 4.5;
        
        doc.setFontStyle('normal');
        y = drawField(y, 'Amostra: ', pdfData.amostra);
        y = drawField(y, 'Material: ', pdfData.material);
        y = drawField(y, 'Fornecedor: ', pdfData.fornecedor);
        y = drawField(y, 'Ensaio(s) / Análise(s) Solicitado(s): ', 'Análise Química');

        y = Math.max(y, 76) + 5;

        doc.setFontSize(12);
        doc.setFontStyle('bold');
        doc.text('RESULTADOS OBTIDOS', 105, y, { align: 'center' });
        y += 5;

        const drawTable = (elementos, startY) => {
            let tableY = startY;
            doc.setFontSize(9);
            doc.setDrawColor(0);

            doc.line(9, tableY, 201, tableY); // Top line

            doc.setFillColor(192, 192, 192);
            doc.rect(9, tableY, 192, 10, 'F'); // Gray box for both header lines
            tableY += 4.5;

            doc.setFontStyle('bold');
            drawCenteredText('Composição (% peso)', 105, tableY);
            tableY += 4;
            doc.setFontStyle('normal');
            
            let xPos = 55;
            elementos.forEach(el => {
                drawCenteredText(el, xPos, tableY);
                xPos += 11.5;
            });
            
            tableY += 1.5;
            doc.line(9, tableY, 201, tableY); // Line between header and data
            tableY += 5.5;

            doc.setFontStyle('bold');
            doc.text('Especificado', 12, tableY + 3);
            doc.setFontStyle('normal');
            doc.text('Mínimo', 32, tableY);
            doc.text('Máximo', 32, tableY + 5);
            doc.text('Obtido', 32, tableY + 10);
            
            xPos = 55;
            elementos.forEach(el => {
                drawCenteredText(String(pdfData.spec[`${el}_min`] || '-'), xPos, tableY);
                drawCenteredText(String(pdfData.spec[`${el}_max`] || '-'), xPos, tableY + 5);
                drawCenteredText(String(pdfData.elementos[el] || '-'), xPos, tableY + 10);
                xPos += 11.5;
            });
            
            tableY += 13;
            doc.line(9, tableY, 201, tableY); // Bottom line for data block

            return tableY + 2;
        };

        const elementos1 = ['C','Mn','P','S','Si','Cr','Ni','Mo','Cu','N','Al','V','W'];
        const elementos2 = ['Co','Ti','Pb','B','Ca','Mg','Ce','Zr','Ta','Sn'];
        
        y = drawTable(elementos1, y);
        y = drawTable(elementos2, y);

        y = Math.max(y, 140) + 4;
        
        doc.setFontSize(12);
        doc.setFontStyle('bold');
        doc.text('CONCLUSÃO / OBSERVAÇÃO', 105, y, { align: 'center' });
        y += 6;
        doc.line(9, y, 201, y);
        y += 4.5;
        doc.setFontSize(9);
        y = drawField(y, 'Conclusão: ', pdfData.conclusao);
        y = drawField(y, 'Comentários: ', pdfData.comentarios);

        y = Math.max(y, 179) + 6;

        doc.setFontSize(10);
        doc.setFontStyle('bold');
        doc.text('Equipamentos e Condições', 10, y);
        doc.text('Condições ambientais dos ensaios:', 118, y);
        y += 4;

        let yEquip = y;
        doc.setFontSize(9);
        doc.setFontStyle('normal');
        pdfData.equipamentos.forEach(line => {
            if (line[0]) doc.text('- ' + line[0], 12, yEquip); // Replaced bullet with hyphen
            if (line[1]) doc.text(line[1], 118, yEquip);
            yEquip += 4;
        });
        
        y = Math.max(y, yEquip, 220) + 3;

        doc.setFontSize(9);
        doc.setFontStyle('bold');
        doc.text('Procedimentos / Métodos / Normas de referência:', 9, y);
        y += 4.5;
        doc.setFontStyle('normal');
        pdfData.procedimentos.forEach(proc => {
            const lines = doc.splitTextToSize(proc, 192);
            doc.text(lines, 9, y);
            y += lines.length * 4.5;
        });
        drawDocumentFooter();

        doc.save(pdfData.num_relatorio + '.pdf');
        
        // Redireciona para a página anterior após um pequeno atraso
        // setTimeout(() => window.history.back(), 1000);
    })();
  </script>
</body>
</html>