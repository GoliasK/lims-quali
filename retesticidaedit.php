<!-- esse php é voltado para gerar o pdf, de preferencia que ele funcione como uma coisa necessária para o php, pois ele é um php, e não um html.
já que considerando que esse site está funcionando, e ainda recebendo variavel de php mesmo assim  -->

<?php
session_start();
$ordem_servico = $_SESSION['ordem_servico'] ;
ini_set('default_charset', 'UTF-8');
$COD =$_SESSION['cliente']; 
echo $_SESSION['cliente'] . '<br>';
$versao = $_SESSION['versao'];
echo $versao . '<br>';

// Configuração do banco de dados (substitua pelas suas credenciais)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "relatorios";

// Conexão com o banco de dados
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
$sql_revisao = "SELECT MAX(revisao) AS max_revisao, ensaio_tracao FROM ensaio_tracao WHERE id = '$ordem_servico'";
$result_revisao = $conn->query($sql_revisao);

if ($result_revisao) {
    $row = $result_revisao->fetch_assoc();
    // Verifica se a consulta retornou algum resultado
    if ($row['max_revisao'] !== null) {
        // Incrementa o valor máximo da revisão em 1
        $max_revisao = $row['max_revisao'] + 1;
    } else {
        // Se não houver registros correspondentes, define a revisão como 1
        $max_revisao = 1;
    }
    // Armazena também o valor de ensaio_tracao
    $ensaio_tracao = $row['ensaio_tracao'];
    // Agora você pode usar $max_revisao e $ensaio_tracao como desejado
    $revisao = $max_revisao;
} else {
    // Se houver um erro na consulta
    echo "Erro ao executar a consulta: " . $conn->error;
}

// Variáveis do PHP
$ano = date("y");
$cliente_id = str_pad($_SESSION['cliente_id'], 4, "0", STR_PAD_LEFT);
$os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT);
$cod_teste = "05";
function substituir_php_por_hifen($string) {
    return empty($string) ? '-' : $string;
}
// Número de relatório
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";
$Limite_Resistencia = substituir_php_por_hifen($_POST['Limite_Resistencia']);
$Limite_Escoamento = substituir_php_por_hifen($_POST['Limite_Escoamento']);
$Alongamento = substituir_php_por_hifen($_POST['Alongamento']);
$Reducao_Area = substituir_php_por_hifen($_POST['Reducao_Area']);
$conclusao = $_POST['conclusao'];
$comentarios = $_POST['comentarios'];
$procediment = $_POST['procediment'];
$prioridade1 = $_POST['prioridade1'];
$prioridade2 = $_POST['prioridade2'];
$prioridade3 = $_POST['prioridade3'];
$prioridade4 = $_POST['prioridade4'];
$endereco = $_POST['endereco'];
echo $num_relatorio . '<br>';
echo "Limite_Resistencia: " . $Limite_Resistencia . "<br>";
echo "Limite_Escoamento: ". $Limite_Escoamento . "<br>";
echo "Reducao_Area: " . $Reducao_Area . "<br>";
echo "Alongamento: " . $Alongamento . "<br>";
echo "conclusao: " . $conclusao . "<br>";
echo "comentarios: " . $comentarios . "<br>";
echo "procedimento: " . $procediment . "<br>";
echo "ensaio_tracao: " . $ensaio_tracao . "<br>";

$procediment_ = '';
$prioridade_1 = '';
$prioridade_2 = '';
$prioridade_3 = '';
$prioridade_4 = '';

$estadoSql =1;

switch ($procediment) {
    case 1:
        $procediment_ = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
        break;
    case 2:
        $procediment_ = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
        break;
    case 3:
        $procediment_ = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
        break;
    case 4:
      $procediment_ ="O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
        break;
      case 5:
        $procediment_="Procedimento interno IT 001.";
    default:
        echo  " ";
        break;
  }
  switch ($prioridade1) {
      case 1:
          $prioridade_1 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
          break;
      case 2:
          $prioridade_1 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
          break;
      case 3:
          $prioridade_1 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
          break;
      case 4:
          $prioridade_1 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
          break;
      case 5:
          $prioridade_1 = "Procedimento interno IT 001.";
      default:
          echo " ";
          break;
    }
    switch ($prioridade2) {
      case 1:
          $prioridade_2 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
          break;
      case 2:
          $prioridade_2 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
          break;
      case 3:
          $prioridade_2 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
          break;
      case 4:
        $prioridade_2 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
          break;
      case 5:
          $prioridade_2 = "Procedimento interno IT 001.";
      default:
          echo " ";
          break;
    }
    switch ($prioridade3) {
      case 1:
          $prioridade_3 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
          break;
      case 2:
          $prioridade_3 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
          break;
      case 3:
          $prioridade_3 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
          break;
      case 4:
          $prioridade_3 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
          break;
      case 5:
          $prioridade_3 = "Procedimento interno IT 001.";
      default:
          echo "";
          break;
    }
    switch ($prioridade4) {
      case 1:
          $prioridade_4 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
          break;
      case 2:
          $prioridade_4 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
          break;
      case 3:
          $prioridade_4 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
          break;
      case 4:
          $prioridade_4 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
          break;
      case 5:
          $prioridade_4 = "Procedimento interno IT 001.";
      default:
          echo " ";
          break;
    }

    $sql_insert = "INSERT INTO ensaio_tracao (id_cod, num_relatorio, Limite_Resistencia, Limite_Escoamento, Alongamento, Reducao_Area, conclusao, comentarios, procediment, COD, revisao, versao, id, estadoSql, ensaio_tracao, prioridade1, prioridade2, prioridade3, prioridade4, endereco,procediment_, prioridade_1, prioridade_2,prioridade_3,prioridade_4) VALUES ('$cliente_id', '$num_relatorio', '$Limite_Resistencia', '$Limite_Escoamento', '$Alongamento', '$Reducao_Area', '$conclusao', '$comentarios', '$procediment', '$COD', '$revisao', '$versao', '$ordem_servico', '$estadoSql', '$ensaio_tracao', '$prioridade1', '$prioridade2', '$prioridade3', '$prioridade4', '$endereco','$procediment_', '$prioridade_1', '$prioridade_2', '$prioridade_3', '$prioridade_4')";

    // Executar a consulta de inserção
    if ($conn->query($sql_insert) === TRUE) {
        echo "Dados inseridos com sucesso!";
    } else {
        echo "Erro ao inserir dados: " . $conn->error;
    }
    $database   = "maquinas";

    $conn = new mysqli($servername, $username, $password, $database);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Recebe o parâmetro que identifica o registro (neste exemplo, 'versao_maquina')
    $versao_maquina_param = isset($_GET['versao_maquina']) ? $_GET['versao_maquina'] : '';
    $versao_maquina_param = $conn->real_escape_string($versao_maquina_param);
    
    // Query para buscar o registro atual na tabela 'analise_macrografica'
    $sql = "SELECT 
                CODM,
                versao_maquina,
                maquina_de_ensaio_universal_ensaio_tracao,
                modelo_maquina_de_ensaio,
                certificado_de_calibracao_maquina_de_ensaio,
                paquimetro_universal,
                certificado_de_calibracao_paquimetro_universal,
                termohigrometro,
                certificado_de_calibracao_termohigrometro
            FROM ensaio_tracao
            
            ORDER BY CODM DESC
            LIMIT 1";
    
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        // Se encontrou, armazena os dados do registro
        $row = $result->fetch_assoc();
    
        $codm                                     = $row['CODM'];
        $versao_maquina                           = $row['versao_maquina'];
        $maquina_de_ensaio_universal              = $row['maquina_de_ensaio_universal_ensaio_tracao'];
        $modelo_maquina_de_ensaio                 = $row['modelo_maquina_de_ensaio'];
        $certificado_de_calibracao_maquina_de_ensaio           = $row['certificado_de_calibracao_maquina_de_ensaio'];
        $paquimetro_universal                     = $row['paquimetro_universal'];
        $certificado_de_calibracao_paquimetro_universal        = $row['certificado_de_calibracao_paquimetro_universal'];
        $termohigrometro                          = $row['termohigrometro'];
        $certificado_de_calibracao_termohigrometro   = $row['certificado_de_calibracao_termohigrometro'];
    } else {
        // Caso não encontre o registro, define variáveis vazias ou exibe uma mensagem
        $codm = $versao_maquina = $maquina_de_ensaio_universal = $modelo_maquina_de_ensaio =
        $certificado_de_calibracao_maquina_de_ensaio = $paquimetro_universal =
        $certificado_de_calibracao_paquimetro_universal = $termohigrometro =
        $certificado_calibracao_termohigrometro = "";
        $certificado_de_calibracao_termohigrometro = "";
        echo "<p>Registro não encontrado.</p>";
    }
    
    $cert1 = ' ' . $modelo_maquina_de_ensaio;
    $cert2 =$certificado_de_calibracao_maquina_de_ensaio;
    $cert3 =$certificado_de_calibracao_paquimetro_universal;
    $cert5 =$certificado_de_calibracao_termohigrometro;
    
    $text1 = 'Equipamentos utilizados na realização dos ensaios';
    $text2 ='Condições ambientais dos ensaios';
    $text3 ='   ' . $maquina_de_ensaio_universal . $cert1;
    $text4 ='Temperatura de realização do ensaio/análise';
    $text5 ='Certificado Calibração n°:       ' . $cert2;
    $text6 ='Condições Ambientais';
    $text7 ='   ' . $paquimetro_universal;
    $text8 ='Temperatura          22°C';
    $text9 = 'Certificado Calibração n°:       ' . $cert3;
    $text10 ='Umidade		50%';
    $text11 ='   ' . $termohigrometro;
    $text12 ='Certificado Calibração n°:       ' . $cert5;
    
    $conn->close();
    
    ?>
    
      <div id="header">
        <img src="http://localhost/img/logo.png" alt="Logo da Empresa" id="imagem_logo" style="display:none;">
        <img src="http://localhost/img/QRcode.jpg" alt="QRcode" id="imagem_QRcode" style="display:none;">
    
        <h1>Gerar PDF</h1>
      </div>
    
      <input type="file" id="imagem_usuario" onchange="converterImagem()">
      
      <div id="apresentar-imagem"></div>
    
      <!-- biblioteca para gerar pdf  -->
      <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
    
      <script>
        function converterImagem(){
    function tratarValor(valor) {
        return (valor === "-") ? valor : valor.toString();
    }
            var ypagina =37;
            var maxWidth = 200;
            var receberArquivo = document.getElementById("imagem_usuario").files;
            var carregarImagem = receberArquivo[0];
            var lerArquivo = new FileReader();
            lerArquivo.onloadend = function(arquivoCarregado){
              var imagemBase64 = arquivoCarregado.target.result;
              var novaImagem = document.createElement('img');
              novaImagem.src = imagemBase64;
              document.getElementById("apresentar-imagem").innerHTML = novaImagem.outerHTML;
              var doc = new jsPDF(); 
    doc.setFontSize(10);  // Definindo o tamanho da fonte
    function addTextWithLineBreakAndStyle1(text, x, y, maxWidth) {
        var parts = text.split(':'); // Divide o texto em duas partes
        doc.setFontStyle('bold'); // Define o estilo como negrito
        doc.text(parts[0] + ':', x, y); // Adiciona a primeira parte com estilo negrito
        doc.setFontStyle('normal'); // Define o estilo normal
        var secondPartX = x + doc.getTextWidth(parts[0]); // Define a posição X para a segunda parte
        var textLines = doc.splitTextToSize(parts[1], maxWidth-secondPartX); // Divide a segunda parte do texto em linhas com base no espaço disponível
        for (var i = 0; i < textLines.length; i++) {
            if (i > 0) {
                ypagina +=4.5;
                y += 4.5; // Aumenta a posição y apenas se houver mais de uma linha
            }
            doc.text(textLines[i], secondPartX, y); // Adiciona a linha de texto
        }
        ypagina += 4.5; // Aumenta a posição y para a próxima linha
    }
    function addTextWithLineBreak1(text, x, y, maxWidth) {
        var textLines = doc.splitTextToSize(text, maxWidth);
        for (var i = 0; i < textLines.length; i++) {
            doc.text(textLines[i], x, ypagina);
            ypagina += 4; // Aumenta a posição y para a próxima linha
        }
    }
    
        function addTextWithLineBreakAndStyle(text, x, y, maxWidth, maxLines) {
        var parts = text.split(/:(.+)/);  // Divide a string no primeiro ':'
        if (parts.length < 2) {
            parts.push('');  // Garantir que existam duas partes, mesmo se não houver ':'
        }
        doc.setFontStyle('bold');
        doc.text(parts[0] + ':', x, y);
        doc.setFontStyle('normal');
        var secondPartX = x + doc.getStringUnitWidth(parts[0] + ':') + 15;
        var textLines = doc.splitTextToSize(parts[1], maxWidth - secondPartX);
        var linesToAdd = Math.min(textLines.length, maxLines); // Limita o número de linhas a serem adicionadas
        for (var i = 0; i < linesToAdd; i++) {
            if (i > 0) {
                y +=4.5;
                x = 10; // Redefine a posição y para 10 ao iniciar uma nova linha
            }
            doc.text(textLines[i], secondPartX, y);
            secondPartX = x; // Redefine x para a margem inicial após a primeira linha
        }
        ypagina += (4.5 * linesToAdd);
    }
    function addTextWithLineBreak(text, x, y, maxWidth) {
        var textLines = doc.splitTextToSize(text, maxWidth);
        for (var i = 0; i < textLines.length; i++) {
            doc.text(textLines[i], x, ypagina);
            ypagina += 4.5; // Aumenta a posição y para a próxima linha
        }
    }
    function addNTextWithLineBreak(text, x, y, maxWidth) {
        var textLines = doc.splitTextToSize(text, maxWidth);
        for (var i = 0; i < textLines.length; i++) {
            doc.text(textLines[i], x, ypagina);
        }
    }
    function addTextWithLineBreakAndStyleLimited(text, x, y, maxWidth, maxLines) {
        var parts = text.split(/:(.+)/); // Divide a string no primeiro ':'
        if (parts.length < 2) {
            parts.push('');  // Garante que existam duas partes
        }
    
        doc.setFontStyle('bold');
        var title = parts[0] + ':'; 
        doc.text(title, x, y);
    
        doc.setFontStyle('normal');
        
        // Calcula a largura do título em unidades de string e converte para posição real
        var titleWidth = doc.getTextWidth(title)
        
        // Ajusta a posição da segunda parte do texto para seguir imediatamente após o título
        var secondPartX = x + titleWidth + 2; 
        var availableWidth = maxWidth - secondPartX; 
    
        var textLines = doc.splitTextToSize(parts[1], availableWidth);
        var linesToAdd = Math.min(textLines.length, maxLines); // Limita as linhas a serem adicionadas
    
        for (var i = 0; i < linesToAdd; i++) {
            if (i === 0) {
                // Primeira linha continua na mesma linha do título
                doc.text(textLines[i], secondPartX, y);
            } else {
                // Linhas seguintes começam na margem inicial
                y += 4.5;
                doc.text(textLines[i], x, y);
            }
        }
    
        ypagina += (4.5 * linesToAdd); // Atualiza a posição da página corretamente
    }
    
    
    
    
    function addText2WithLineBreakAndStyleLimited(text, x, y, maxWidth, maxLines) {
        var parts = text.split(/:(.+)/);  // Divide a string no primeiro ':'
        if (parts.length < 2) {
            parts.push('');  // Garantir que existam duas partes, mesmo se não houver ':'
        }
        doc.setFontStyle('bold');
        doc.text(parts[0] + ':', x, y);
        doc.setFontStyle('normal');
        var secondPartX = x + doc.getStringUnitWidth(parts[0] + ':') + 13;
        var textLines = doc.splitTextToSize(parts[1], maxWidth - secondPartX);
        var linesToAdd = Math.min(textLines.length, maxLines); // Limita o número de linhas a serem adicionadas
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
        var linesToAdd = Math.min(textLines.length, maxLines); // Limita o número de linhas a serem adicionadas
        for (var i = 0; i < linesToAdd; i++) {
            doc.text(textLines[i], x, ypagina);
            ypagina += 4.5;
        }}
    var marginTop = 2;
    var yStart = ypagina; // Salva a posição y inicial
    // Primeiro cabeçalho diferente.
    addTextWithLineBreakAndStyleLimited('Solicitante: ' + <?php echo json_encode(htmlspecialchars($_SESSION['cliente'])); ?>, 10, ypagina, maxWidth, 1);
    addTextWithLineBreakAndStyleLimited('Endereço: ' + <?php echo json_encode(htmlspecialchars($endereco)); ?>, 10, ypagina, maxWidth, 2);
    doc.setFontStyle('bold');
    addTextWithLineBreakLimited('Identificação Fornecida Pelo Solicitante', 10, ypagina, maxWidth, 1);
    doc.setFontStyle('normal');
    addTextWithLineBreakAndStyleLimited('Amostra: ' + <?php echo json_encode(htmlspecialchars($_SESSION['amostra'])); ?>, 10, ypagina, 180, 2);
    addTextWithLineBreakAndStyleLimited('Material: ' + <?php echo json_encode(htmlspecialchars($_SESSION['material'])); ?>, 10, ypagina, maxWidth, 2);
    addTextWithLineBreakAndStyleLimited('Fornecedor: ' + <?php echo json_encode(htmlspecialchars($_SESSION['fornecedor'])); ?>, 10, ypagina, maxWidth, 2);
    addTextWithLineBreakAndStyleLimited('Ensaio(s) / Análise(s) Solicitado(s): ' + '    Ensaio de Tração', 10, ypagina, maxWidth, 3);
           
           if (ypagina < 87) {
               ypagina = 87;
           }
           
           // Resultados 
           doc.setFontSize(12); 
           doc.setFontStyle('bold');
           ypagina +=5;
           addTextWithLineBreak('RESULTADO OBTIDOS', 80, ypagina, maxWidth);	
           doc.setFontSize(9);
           
           ypagina += 5;
           ytabela = 130;
           
           doc.setFillColor(192, 192, 192); // Cinza
           doc.rect(9, ypagina, 191, 10, 'F');
           doc.line(9, ypagina, 200, ypagina); // Linha superior
           yTcima = ypagina;
           ypagina -= 2;
           ypagina += 6;
            
           addTextWithLineBreak('      Limite de Resistência    Limite de Escoamento        Alongamento      Redução de Área 	', 60, ypagina, maxWidth);
           ypagina -= 1;
           addTextWithLineBreak('  (MPa)                                 (MPa)                             (%)                          (%)		', 75, ypagina, maxWidth);
           ypagina -= 2;
           
           doc.line(9, ypagina, 200, ypagina); // Linha meio cima
           ypagina += 10;
           // doc.line(58, ypagina-2, 200, ypagina-2); // Linha meio cima
           
           addTextWithLineBreak('Especificado ', 16, ypagina, maxWidth);
           doc.setFontStyle('normal');
           ypagina -= 2;
           var x = 40;
           var y = ypagina-9;
           
           // Adiciona o cabeçalho da tabela
           doc.setFontSize(9);
           // Função para exibir "-" quando o valor for "-"
           function tratarValor(valor) {
               return (valor === "-") ? valor : valor.toString();
           }
           // Adiciona os valores mínimos
           doc.setFontStyle('bold');
           doc.text("Mínimo", 45, y+2);
           doc.setFontStyle('normal');
           function drawCenteredText(doc, text, xCenter, y) {
        const textWidth = doc.getTextWidth(text);
        const startX = xCenter - (textWidth / 2);
        doc.text(text, startX, y);
    }
    
    
            drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Limite_Resistencia_min'])); ?>, x + 40, y+2);
            drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Limite_Escoamento_min'])); ?>, x + 78, y+2);
            drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Alongamento_min'])); ?>, x + 110, y+2);
            drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Reducao_Area_min'])); ?>, x + 138, y+2); 
           
           // Adiciona os valores máximos
           y += 10; // Ajusta a posição vertical para a próxima linha
           doc.setFontStyle('bold');
           doc.text("Máximo", 45, y);
           doc.setFontStyle('normal');
           drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Limite_Resistencia_max'])); ?>, x + 40, y);
           drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Limite_Escoamento_max'])); ?>, x + 78, y);
           drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Alongamento_max'])); ?>, x + 110, y);
           drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Reducao_Area_max'])); ?>, x + 138, y);
            yLinha = y+4;
           doc.line(9, yLinha, 200, yLinha); // Linha inferior
           y += 10 ; // Ajusta a posição vertical para a próxima linha
           doc.setFontStyle('bold'); 
           doc.text("Obtido", 25, y);
           doc.setFontStyle('normal');
           drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Limite_Resistencia)); ?>, x + 41, y);
           drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Limite_Escoamento)); ?>, x + 79, y);
           drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Alongamento)); ?>, x + 111, y);
           drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Reducao_Area)); ?>, x + 139, y);
           
           
           yTbaixo = y+2;
           
           //linhas
           doc.line(9, yTbaixo, 200, yTbaixo); // Linha inferior
           
           ypagina = yTbaixo+7;
           
           if(ypagina<140){
               ypagina = 140;
           }
           ypagina += 4;
           doc.setFontSize(12); 
           doc.setFontStyle('bold');
           var conclu = 'CONCLUSÃO / OBSERVAÇÃO	'
           doc.text(conclu,70, ypagina);
           doc.setFontSize(9);
           
           // Texto de conclusão 
           // s0 funciona e é basicamente acom esse limite 4, 
           
           ypagina += 6;
           doc.line(9, ypagina, 200, ypagina); // Linha inferior
           ypagina += 4;
           addTextWithLineBreakAndStyleLimited('Conclusão: <?php echo $conclusao ?>', 9,ypagina, maxWidth,4);
           addTextWithLineBreakAndStyleLimited('Comentarios: <?php echo $comentarios ?>',9,ypagina, maxWidth, 4);
           
           if(ypagina+6 < 179){
               ypagina = 179;
           }
           
           const tamanhoQuadradinho = 1;
           
           // Adicionar o texto após o quadradinho
           ypagina +=6
           // Posteriormente preciso adptar essa parte, pra poder alterar e colocar nas variaveis 
           doc.setFontSize(10);
           // AGORA DEIXAR EM BOLD
           doc.setFontStyle('bold');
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
           addTextWithLineBreak1('<?php echo $text11 ?>',9, ypagina, maxWidth);
           addTextWithLineBreak1('<?php echo $text12 ?>',9,  ypagina, maxWidth);
           
           //-----------------
           if(ypagina+6<220){
               ypagina=220;
           }
           ypagina +=3;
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
    // doc.line(9, ypagina-15, 200, ypagina-15);
    doc.setFillColor(192, 192, 192); // Cinza
    ypagina -=4;
    doc.rect(9,ypagina , 191, 5, 'F'); 
    doc.line(9, ypagina, 200, ypagina); // Linha superior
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
    doc.line(9, ypagina+1, 200, ypagina+1); // Linha superior
    doc.setFontSize(9);
    doc.setFontStyle('normal');
    var hoje = new Date();
    var dia = hoje.getDate();
    var mes = hoje.getMonth() + 1; // Adiciona 1 porque os meses são indexados de 0 a 11
    var ano = hoje.getFullYear();
    var dataFormatada = (dia < 10 ? '0' : '') + dia + '/' + (mes < 10 ? '0' : '') + mes + '/' + ano;
    ypagina +=6;
    console.log(dataFormatada); // Por exemplo, "18/04/2024"
    doc.text(dataFormatada,67,ypagina+3);
    var dataRe ='<?php echo $_SESSION['data_entrada']; ?>'
    var dataReFormatada = dataRe.split('-').reverse().join('/');
    doc.text(dataReFormatada, 20, ypagina+3);
    var tecnicos = '   Leonardo Martins T.\nTécnico de Laboratório ';
    doc.text(tecnicos,110, ypagina);
    var assinatura = '   Johnny A. Pereira\n Técnico Responsável\n CREA SP 5063009411'	;
    doc.text(assinatura,150, ypagina);	
    doc.line(9, ypagina+8, 200, ypagina+8); // Linha inferior
    doc.setFontSize(8);
    ypagina +=12;
    addTextWithLineBreak1('Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita da QualyService.',22,ypagina, maxWidth);
    addNTextWithLineBreak('Formulário n° QS-LAB-002 Rev.: 0<?php echo $revisao ?>;',150,ypagina, maxWidth);
    doc.setFontSize(10);  // Definindo o tamanho da fonte
              doc.setFontStyle('bold');
              var rela = '\n            Relatório de Análise(s)/Ensaio(s) n°.: <?php echo $num_relatorio; ?>';
              doc.setFontStyle('bold');
              doc.setFontSize(9);  // Definindo o tamanho da fonte
              doc.setFillColor(192, 192, 192); // Cinza
              doc.rect(68, 25, 108, 5, 'F');
              doc.text(rela, 68, 25);
              doc.setFontSize(11); 
              var cabecalhoTexto = 'Laboratório de Análise e Ensaios de Materiais e Inspeções'
              doc.setTextColor(0, 0, 255); // Vermelho
              doc.text(cabecalhoTexto, 68, 13);
                      // Adicionar imagens  
              doc.setFontSize(9);  // Definindo o tamanho da fonte
              doc.setFontStyle('normal');
              var retocabeçalho ='\nQualyService Soluções em Soldagem Teste e Controle Ltda - ME.\nRua: Barão do Rio Branco, 2.175 Centro, CEP 14160-570 Sertãozinho-SP\nFone (16) 3041-2819 e-mail: comercial@qualyservice.ind.br';
    
              doc.setTextColor(0, 0, 0); 
              doc.text(retocabeçalho, 68, 13);
              var imagem_logo = document.getElementById('imagem_logo');
              var imagem_QRcode = document.getElementById('imagem_QRcode');
              doc.addImage(imagem_logo, 'JPEG', 10, 10, 54, 18);
              doc.addImage(imagem_QRcode, 'JPEG', 182, 9, 20, 20);
              // É aqui que finaliza o arquivo 
              var num_relatorio = '<?php echo $num_relatorio; ?>';
              doc.save(num_relatorio + '.pdf');
            }
    
            lerArquivo.readAsDataURL(carregarImagem);  
           }
        
      </script>
    </body>
    
    </html> 