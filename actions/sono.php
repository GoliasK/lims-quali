<?php
// Mover a lógica de sessão e banco de dados para o topo do arquivo.
session_start();
require_once '../config.php';

// Conexões com o banco de dados
$conn = connectToDatabase('cadastro');
$ronn = connectToDatabase('relatorios');
$monn = connectToDatabase('material');

// --- Lógica para buscar dados do material ---
// Inicializa as variáveis para evitar erros caso a query falhe
$Limite_Resistencia_min = $Limite_Escoamento_min = $Alongamento_min = $Reducao_Area_min = null;
$Limite_Resistencia_max = $Limite_Escoamento_max = $Alongamento_max = $Reducao_Area_max = null;

if (isset($_SESSION['material'])) {
    $stmtm = $monn->prepare("SELECT Limite_Resistencia_min, Limite_Escoamento_min, Alongamento_min, Reducao_Area_min, Limite_Resistencia_max, Limite_Escoamento_max, Alongamento_max, Reducao_Area_max FROM especificacao WHERE amostra = ?");
    $stmtm->bind_param("s", $_SESSION['material']);
    $stmtm->execute();
    $stmtm->bind_result($Limite_Resistencia_min, $Limite_Escoamento_min, $Alongamento_min, $Reducao_Area_min, $Limite_Resistencia_max, $Limite_Escoamento_max, $Alongamento_max, $Reducao_Area_max);
    $stmtm->fetch();
    $stmtm->close(); // Fechar o statement
}

// --- Lógica para gerar o número do relatório ---
// Inicializa as variáveis de sessão para evitar erros
$cliente_id_padded = isset($_SESSION['cliente_id']) ? str_pad($_SESSION['cliente_id'], 4, "0", STR_PAD_LEFT) : 'XXXX';
$os_padded = isset($_SESSION['id']) ? str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT) : 'XXXX';
$ano = date("y");
$cod_teste = "01";
$revisoes = 0;
$num_relatorio = "$ano.$cliente_id_padded.$os_padded.$cod_teste.R0$revisoes";

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Ensaio de Tração</title>
    <!-- Estilos podem ser adicionados aqui -->
</head>
<body>

    <div id="conteudo">
        <!-- Imagens ocultas para serem usadas no PDF -->
        <img src="../img/logo.png" alt="Logo da Empresa" id="imagem_logo" style="display:none;">
        <img src="../img/QRcode.jpg" alt="QRcode" id="imagem_QRcode" style="display:none;">

        <h1>Número de Relatório: <?php echo htmlspecialchars($num_relatorio); ?></h1>

        <form id="pdfForm" action="ensaio_traçâo.php" method="POST">
            <h1>Ensaio de Tração</h1>
            <h2>Informações do Cliente</h2>
            <p>Versão: <?php echo isset($_SESSION['versao']) ? htmlspecialchars($_SESSION['versao']) : 'N/A'; ?></p>
            <p>Nome do Cliente: <?php echo isset($_SESSION['cliente']) ? htmlspecialchars($_SESSION['cliente']) : 'N/A'; ?></p>

            <h2>Teste Solicitado</h2>
            <p>Teste(s)/Análise(s) Solicitado(a): Ensaio de Tração</p>

            <h2>Resultados</h2>
            <table>
                <thead>
                    <tr>
                        <th></th>
                        <th>Limite de Resistência (MPa)</th>
                        <th>Limite de Escoamento (MPa)</th>
                        <th>Alongamento (%)</th>
                        <th>Redução de Área (%)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Min.</td>
                        <td><?php echo htmlspecialchars($Limite_Resistencia_min); ?></td>
                        <td><?php echo htmlspecialchars($Limite_Escoamento_min); ?></td>
                        <td><?php echo htmlspecialchars($Alongamento_min); ?></td>
                        <td><?php echo htmlspecialchars($Reducao_Area_min); ?></td>
                    </tr>
                    <tr>
                        <td>Max.</td>
                        <td><?php echo htmlspecialchars($Limite_Resistencia_max); ?></td>
                        <td><?php echo htmlspecialchars($Limite_Escoamento_max); ?></td>
                        <td><?php echo htmlspecialchars($Alongamento_max); ?></td>
                        <td><?php echo htmlspecialchars($Reducao_Area_max); ?></td>
                    </tr>
                    <tr>
                        <td>Obtido</td>
                        <td><input type="number" id="Limite_Resistencia" name="Limite_Resistencia" placeholder="-" step="0.001"></td>
                        <td><input type="number" id="Limite_Escoamento" name="Limite_Escoamento" placeholder="-" step="0.001"></td>
                        <td><input type="number" id="Alongamento" name="Alongamento" placeholder="-" step="0.001"></td>
                        <td><input type="number" id="Reducao_Area" name="Reducao_Area" placeholder="-" step="0.001"></td>
                    </tr>
                </tbody>
            </table>

            <h2>Conclusão/Observação</h2>
            <label for="conclusao">Conclusão:</label><br>
            <input type="text" id="conclusao" name="conclusao" value=""><br>
            <label for="comentarios">Comentários:</label><br>
            <input type="text" id="comentarios" name="comentarios" value=""><br><br>

            <!-- Mais seções do formulário aqui... -->
            
            <button type="button" onclick="generatePDF()">Gerar PDF</button>
            <button type="submit">Salvar Dados</button>
        </form>
    </div>

    <!-- Biblioteca jsPDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>

    <script>
        function generatePDF() {
            const doc = new jsPDF();
            
            // Obter referências para as imagens
            const logoImage = document.getElementById('imagem_logo');
            const qrCodeImage = document.getElementById('imagem_QRcode');

            // --- Cabeçalho do PDF ---
            doc.setFontSize(10);
            const headerText = 'Laboratório de Análise e Ensaios de Materiais e Inspeções\n' +
                             'QualyService Soluções em Soldagem Teste e Controle Ltda - ME.\n' +
                             'Rua:Barão do Rio Branco,2.175 Centro CEP 14160-570 Sertãozinho-SP\n' +
                             'Fone (16) 3041-2819 e-mail: comercial@qualyservice.ind.br\n' +
                             '<?php // echo $num_relatorio; // Injeta o número do relatório no JS ?>';
            
            doc.text(headerText, 65, 12);
            doc.setFontSize(7);
            
            // Adicionar imagens ao PDF
            // A biblioteca jsPDF pode adicionar imagens de elementos <img> diretamente
            doc.addImage(logoImage, 'PNG', 10, 10, 54, 18);
            doc.addImage(qrCodeImage, 'JPEG', 180, 8, 18, 18);

            // --- Conteúdo do Formulário ---
            // Você pode adicionar o conteúdo do formulário ao PDF aqui.
            // Por exemplo, para adicionar os resultados:
            doc.setFontSize(12);
            doc.text("Resultados do Ensaio de Tração", 10, 50);
            
            let resistenciaObtida = document.getElementById('Limite_Resistencia').value;
            doc.text(`Limite de Resistência Obtido: ${resistenciaObtida} MPa`, 10, 60);

            // Adicione mais campos conforme necessário...

            // Salvar o PDF
            doc.save('relatorio-ensaio-tracao.pdf');
        }
    </script>

</body>
</html>