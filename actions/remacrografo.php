<?php
session_start();
ini_set('default_charset', 'UTF-8');

require_once '../config.php';

$dbCliente = connectToDatabase('cliente');
$endereco_session = $_SESSION['END_EMPRESA'] ?? '';
$edited_endereco = $_POST['endereco_editavel'] ?? $endereco_session;

if ($dbCliente && $edited_endereco !== $endereco_session) {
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

$ordem_servico = $_SESSION['ordem_servico'] ?? 0;
$COD = $_SESSION['cliente'] ?? '';
$versao = $_SESSION['versao'] ?? '';

$conn = connectToDatabase('relatorio');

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
$responsavel = $_POST['responsavel'] ?? '';
$supervisor = $_POST['supervisor'] ?? '';

$staff_info = [
    "Jean Carlos dos Santos" => "Jean Carlos dos Santos\nTécnico de Laboratório Metalúrgico",
    "Vinícius Augusto do Espírito Santo" => "Vinícius Augusto do Espírito Santo\nGraduando em Engenharia Mecânica",
    "Leonardo Martins Tavares" => "Leonardo Martins Tavares\nCoordenador Técnico\nCREA 5071452434",
    "Johnny A. Pereira" => "Johnny A. Pereira\nTécnico Responsável\nCREA SP 5063009411",
];

$tecnico_responsavel_pdf = $staff_info[$responsavel] ?? '';
$supervisor_pdf = $staff_info[$supervisor] ?? '';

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
$sql_insert = "INSERT INTO analise_macrografica (sequencia, responsavel, COD, laudo, image_path, Observacao, conclusao, Comentarios, estadoSql, versao, id, analise_macrografica, revisao, id_cod, num_relatorio, reagente_químico, procediment, prioridade1, prioridade2, prioridade3, endereco, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt_insert = $conn->prepare($sql_insert);
$stmt_insert->bind_param("isssssssisiiisssssssssssss", 
    $sequencia, $responsavel, $COD, $laudo, $image_path, $observacao, $conclusao, $comentarios, $estadoSql, $versao, $id, $analise_macrografica, $revisao, $cliente_id, $num_relatorio, $reagente_químico, $procediment, $prioridade1, $prioridade2, $prioridade3, $edited_endereco, $procediment_, $prioridade_1, $prioridade_2, $prioridade_3, $prioridade_4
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
$row_maquinas = ($result_maquinas && $result_maquinas->num_rows > 0) ? $result_maquinas->fetch_assoc() : [];

// Preparando dados para o PDF
$pdf_data = [
    'image_date' => $image_date,
    'cliente' => $_SESSION['cliente'] ?? '',
    'endereco' => $edited_endereco,
    'amostra' => $_SESSION['amostra'] ?? '',
    'material' => $_SESSION['material'] ?? '',
    'fornecedor' => $_SESSION['fornecedor'] ?? '',
    'reagente_quimico' => $reagente_químico,
    'laudo' => $laudo,
    'observacao' => $observacao,
    'conclusao' => $conclusao,
    'comentarios' => $comentarios,
    'text1' => 'Equipamentos utilizados na realização dos ensaios',
    'text2' => 'Condições ambientais dos ensaios',
    'text3' => '   ' . ($row_maquinas['maquina_de_ensaio_universal'] ?? '') . 'Modelo: ' . ($row_maquinas['modelo_maquina_de_ensaio'] ?? ''),
    'text4' => 'Temperatura de realização do ensaio/análise',
    'text5' => 'Certificado Calibração n°:       '. ($row_maquinas['certificado_de_calibracao_maquina_de_ensaio'] ?? ''),
    'text6' => 'Condições Ambientais',
    'text7' => '   ' . ($row_maquinas['paquimetro_universal'] ?? ''),
    'text8' => 'Temperatura          22°C',
    'text9' => 'Certificado Calibração n°:       '.($row_maquinas['certificado_de_calibracao_paquimetro_universal'] ?? ''),
    'text10' => 'Umidade		50%',
    'text11' => '   ' . ($row_maquinas['termohigrometro'] ?? ''),
    'text12' => 'Certificado Calibração n°:       '.($row_maquinas['certificado_de_calibracao_termohigrometro'] ?? ''),
    'text13' => '   '.($row_maquinas['maquina_auxiliar'] ?? ''),
    'procediment_' => $procediment_,
    'prioridade_1' => $prioridade_1,
    'prioridade_2' => $prioridade_2,
    'prioridade_3' => $prioridade_3,
    'prioridade_4' => '', // Manteve-se o prioridade_4
    'revisao' => $revisao,
    'data_entrada' => $_SESSION['data_entrada'] ?? '',
    'data_prevista' => $_SESSION['data_prevista'] ?? date('Y-m-d'),
    'num_relatorio' => $num_relatorio,
    'tecnico_responsavel' => $tecnico_responsavel_pdf,
    'supervisor' => $supervisor_pdf,
    'analise' => ' __Análise Macrográfica',
];

$conn->close();
$ronn->close();
if (isset($dbCliente)) {
    $dbCliente->close();
}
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
  <script>
    // Inicia a geração do PDF assim que o DOM estiver pronto.
    document.addEventListener('DOMContentLoaded', function() {
        // Pega os dados do PHP e já os prepara para o PDF.
        const pdfData = <?php echo json_encode($pdf_data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE); ?>;
        
        // Define a imagem a ser usada (seja do upload ou do banco de dados).
        let imagemBase64 = null;
        if (pdfData.image_date) {
            imagemBase64 = 'data:image/jpeg;base64,' + pdfData.image_date;
        }
        
        // Chama a função principal para gerar o PDF.
        gerarPDF(imagemBase64, pdfData);
    });

    /**
     * Função principal para gerar o PDF.
     * @param {string|null} imagemBase64 - A imagem principal do relatório em base64.
     * @param {object} pdfData - O objeto com todos os dados vindos do PHP.
     */
    function gerarPDF(imagemBase64, pdfData) {
        var doc = new jsPDF();
        var pageHeight = doc.internal.pageSize.height;
        var y = 37; // Posição vertical inicial.

        // =============================================================================
        // FUNÇÕES AUXILIARES DE RENDERIZAÇÃO
        // =============================================================================

        // Adiciona texto quebrando a linha automaticamente e avançando o cursor 'y'.
        function addText(text, x, startY, maxWidth, align = 'left') {
            if (!text) return startY;
            var textLines = doc.splitTextToSize(text, maxWidth);
            doc.text(textLines, x, startY, { align: align });
            return startY + (textLines.length * 4.5);
        }

        // Adiciona um par "Título: Conteúdo" com quebra de linha.
        function addField(title, content, x, startY, maxWidth) {
            if (content === null || content === undefined || content.toString().trim() === '') return startY;
            
            doc.setFontStyle('bold');
            doc.text(title, x, startY);
            
            doc.setFontStyle('normal');
            const titleWidth = doc.getTextWidth(title);
            const contentX = x + titleWidth;
            const contentWidth = maxWidth - titleWidth;
            
            var textLines = doc.splitTextToSize(content.toString(), contentWidth);
            doc.text(textLines, contentX, startY);
            
            return startY + (textLines.length * 4.5);
        }

        // Adiciona um rodapé padrão.
        function addFooter(revisao) {
            doc.setFontSize(6);
            doc.text('Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita da QualyService.', 22, 290);
            doc.text(`Formulário n° QS-LAB-002 Rev.: 0${revisao};`, 150, 290);
        }

        // Desenha a seção de assinaturas.
        function drawSignatory(text, x, startY) {
            if (!text) return;
            const lines = text.split('\n');
            const baseFontSize = 8;
            const smallFontSize = 7;
            const lineHeight = 3.5;
            let currentY = startY;

            doc.setFontSize(baseFontSize);
            lines.forEach(line => {
                doc.setFontSize(line.startsWith('CREA') ? smallFontSize : baseFontSize);
                doc.text(line, x, currentY, { align: 'center' });
                currentY += lineHeight;
            });
        }
        
        // Desenha o rodapé final do documento com datas e assinaturas.
        function drawDocumentFooter() {
            let footerY = 265;
            doc.setFillColor(192, 192, 192);
            doc.rect(9, footerY, 192, 5, 'F');
            doc.line(9, footerY, 201, footerY);
            footerY += 3.5;
            
            doc.setFontSize(10);
            doc.setFontStyle('bold');
            doc.text('Data de Recepção', 25, footerY);
            doc.text('Data de Conclusão', 75, footerY);
            doc.text('Responsáveis Técnicos', 145, footerY, { align: 'center' });
            footerY += 2;
            doc.line(9, footerY, 201, footerY);
            footerY += 4;
            
            doc.setFontSize(9);
            doc.setFontStyle('bold');
            
            const formatDate = (dateStr) => {
                if (!dateStr || dateStr.trim() === '') return '-';
                try {
                    return new Date(dateStr + 'T00:00:00').toLocaleDateString('pt-BR');
                } catch (e) { return '-'; }
            };

            doc.text(formatDate(pdfData.data_entrada), 30, footerY + 3);
            doc.text(formatDate(pdfData.data_prevista), 80, footerY + 3);
            
            doc.setFontStyle('normal');
            drawSignatory(pdfData.tecnico_responsavel, 132, footerY);
            drawSignatory(pdfData.supervisor, 182, footerY);
            
            footerY += 8;
            doc.line(9, footerY, 201, footerY);
            addFooter(pdfData.revisao);
        }
        
        // Desenha uma linha de equipamento com layout de duas colunas.
        function drawEquipmentRow(leftText, rightText, startY) {
            const leftX = 10, rightX = 118;
            const maxWidthLeft = 100, maxWidthRight = 80;
            const tamanhoQuadradinho = 1;
            
            doc.rect(leftX - 2, startY - tamanhoQuadradinho, tamanhoQuadradinho, tamanhoQuadradinho, 'F');

            let leftLines = doc.splitTextToSize(leftText || '', maxWidthLeft);
            doc.text(leftLines, leftX, startY);

            let rightLines = doc.splitTextToSize(rightText || '', maxWidthRight);
            doc.text(rightLines, rightX, startY);

            let leftHeight = leftLines.length * 4.5;
            let rightHeight = rightLines.length * 4.5;
            return startY + Math.max(leftHeight, rightHeight) + 1;
        }

        // =============================================================================
        // GERAÇÃO DO CONTEÚDO DO PDF
        // =============================================================================
        doc.setFontSize(10);

        // --- Cabeçalho de Identificação ---
        y = addField('Solicitante: ', pdfData.cliente, 10, y, 180);
        y = addField('Endereço: ', pdfData.endereco, 10, y, 180);
        y += 2;
        doc.setFontStyle('bold');
        y = addText('Identificação Fornecida Pelo Solicitante', 10, y, 180);
        doc.setFontStyle('normal');
        y = addField('Amostra: ', pdfData.amostra, 10, y, 180);
        y = addField('Material: ', pdfData.material, 10, y, 180);
        y = addField('Fornecedor: ', pdfData.fornecedor, 10, y, 180);
        y = addField('Ensaio(s) / Análise(s) Solicitado(s): ', 'Análise Macrográfica', 10, y, 180);

        if (y < 70) y = 70;

        // --- Resultados ---
        y += 5;
        doc.setFontSize(12);
        doc.setFontStyle('bold');
        y = addText('RESULTADO OBTIDOS', 105, y, 180, 'center');
        doc.setFontSize(9);
        
        if (imagemBase64) {
            y += 5;
            doc.addImage(imagemBase64, 'JPEG', 55, y, 90, 75);
            y += 80;
        }
        
        doc.line(9, y, 200, y);
        y += 4;
            
        doc.setFontStyle('normal');
        y = addField('Laudo: ', pdfData.laudo, 10, y, 180);
        y = addField('Observação: ', pdfData.observacao, 10, y, 180);
        y = addField('Reagente Químico: ', pdfData.reagente_quimico, 10, y, 180);
       
        if(y < 170) y = 170;

        // --- Conclusão ---
        doc.line(9, y, 200, y);
        y += 4;
        doc.setFontSize(12);
        doc.setFontStyle('bold');
        y = addText('CONCLUSÃO / OBSERVAÇÃO', 105, y, 180, 'center');
        y += 1;
        doc.line(9, y, 200, y);
        y += 4;
        doc.setFontSize(9);
        y = addField('Conclusão: ', pdfData.conclusao, 10, y, 180);
        y = addField('Comentários: ', pdfData.comentarios, 10, y, 180);

        if(y < 199) y = 199;

        // --- Equipamentos ---
        const eq = pdfData; // usa pdfData diretamente pois os campos text1, text2 etc estão no root
        y += 1;
        doc.setFontSize(10);
        doc.setFontStyle('bold');
        doc.text(eq.text1, 9, y);
        doc.text(eq.text2, 118, y);
        y += 4.5;
        doc.setFontSize(9);
        doc.setFontStyle('normal');
        
        y = drawEquipmentRow(eq.text3, eq.text4, y);
        y = drawEquipmentRow(eq.text5, eq.text6, y);
        y = drawEquipmentRow(eq.text7, eq.text8, y);
        y = drawEquipmentRow(eq.text9, eq.text10, y);
        y = drawEquipmentRow(eq.text11, '', y);
        y = drawEquipmentRow(eq.text12, '', y);
        y = drawEquipmentRow(eq.text13, '', y);

        if (y < 238) y = 238;

        // --- Procedimentos ---
        const procedimentos = [pdfData.procediment_, pdfData.prioridade_1, pdfData.prioridade_2, pdfData.prioridade_3, pdfData.prioridade_4].filter(p => p);
        doc.setFontSize(9);
        doc.setFontStyle('bold');
        y = addText('Procedimentos / Métodos / Normas de referências:', 9, y, 180);
        doc.setFontStyle('normal');
        procedimentos.forEach(proc => {
            y = addText(proc, 9, y, 180);
        });

        // --- Rodapé Final e Cabeçalho Superior ---
        drawDocumentFooter();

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

        // --- Salvar o PDF ---
        doc.save(pdfData.num_relatorio + '.pdf');
    }
  </script>
</body>
</html>

</body>
</html>
