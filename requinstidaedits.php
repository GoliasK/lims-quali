
<!-- esse php é voltado para gerar o pdf, de preferencia que ele funcione como uma coisa necessária para o php, pois ele é um php, e não um html.
já que considerando que esse site está funcionando, e ainda recebendo variavel de php mesmo assim  -->

<?php
session_start();
$ordem_servico = $_SESSION['ordem_servico'] ;
ini_set('default_charset', 'UTF-8');
$COD =$_SESSION['cliente']; 
echo 'cliente ' . $COD. '<br>';
$versao = $_SESSION['versao'];
echo $versao . '<br>';

// Configuração do banco de dados (substitua pelas suas credenciais)
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "relatorios";

// Conexão com o banco de dados
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
$sql_revisao = "SELECT MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia, analise_quimica 
                FROM analise_quimica 
                WHERE id = '$ordem_servico'";

$result_revisao = $conn->query($sql_revisao);   

if ($result_revisao) {
    $row = $result_revisao->fetch_assoc();
 
    // Definir revisão corretamente
    $revisao = ($row['max_revisao'] <=1) ? $row['max_revisao'] + 1 : $row['max_revisao'] + 1;

    // Definir sequência corretamente
    $sequencia = ($row['max_sequencia'] ?? 0) + 1;

    // Armazena o valor de analise_quimica
    $analise_quimica = $row['analise_quimica'];

    echo "Revisão: $revisao, Sequência: $sequencia" . '<br>';
} else {
    echo "Erro ao executar a consulta: " . $conn->error;
}

// Variáveis do PHP
$ano = date("y");
$cliente_id = str_pad($_SESSION['cliente_id'], 4, "0", STR_PAD_LEFT);
$os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT);
$cod_teste = "03";
function substituir_php_por_hifen($string) {
    return empty($string) ? '-' : $string;
}
// Número de relatório
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";
$responsavel = $_POST['responsavel'];
$C  = substituir_php_por_hifen( $_POST['C']);
$Mn = substituir_php_por_hifen($_POST['Mn']);
$P  = substituir_php_por_hifen( $_POST['P']);
$S  = substituir_php_por_hifen( $_POST['S']);
$Si = substituir_php_por_hifen($_POST['Si']);
$Cr = substituir_php_por_hifen($_POST['Cr']);
$Ni = substituir_php_por_hifen($_POST['Ni']);
$Mo = substituir_php_por_hifen($_POST['Mo']);
$Cu = substituir_php_por_hifen($_POST['Cu']);
$N  = substituir_php_por_hifen( $_POST['N']);
$Al = substituir_php_por_hifen($_POST['Al']);
$V  = substituir_php_por_hifen( $_POST['V']);
$Co = substituir_php_por_hifen($_POST['Co']);
$Ti = substituir_php_por_hifen($_POST['Ti']);
$Pb = substituir_php_por_hifen($_POST['Pb']);
$B  = substituir_php_por_hifen( $_POST['B']);
$Ca = substituir_php_por_hifen($_POST['Ca']);
$Mg = substituir_php_por_hifen($_POST['Mg']);
$Ce = substituir_php_por_hifen($_POST['Ce']);
$Zr = substituir_php_por_hifen($_POST['Zr']);
$Ta = substituir_php_por_hifen($_POST['Ta']);
$Sn = substituir_php_por_hifen($_POST['Sn']);
$W  = substituir_php_por_hifen ($_POST['W']);
$id = $ordem_servico;
$id_cod = $cliente_id;
$conclusao   =   $_POST['conclusao'];
$comentarios = $_POST['comentarios'];
$procediment = $_POST['procediment'];
$prioridade1 = $_POST['prioridade1'];
$prioridade2 = $_POST['prioridade2'];
$prioridade3 = $_POST['prioridade3'];
$prioridade4 = $_POST['prioridade4'];
$endereco    = $_SESSION['END_EMPRESA'];
echo $num_relatorio . '<br>';
echo "conclusao: " .     $conclusao .       "<br>";
echo "comentarios: " .   $comentarios .     "<br>";
echo "procedimento: " .  $procediment .     "<br>";
echo "analise_quimica: ".$analise_quimica . "<br>";
echo "Codigo" .          $cliente_id .      "<br>";
$estadoSql =1;
$procediment_ = '';
$prioridade_1 = '';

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
      $procediment_ ="Procedimento interno IT 001.";
  default:
      echo  " ";
      break;
}
switch ($prioridade1) {
    case 1:
        $procediment_1 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
        break;
    case 2:
        $procediment_1 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
        break;
    case 3:
        $procediment_1 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
        break;
    case 4:
        $procediment_1 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
        break;
    case 5:
        $procediment_1 = "Procedimento interno IT 001.";
    default:
        echo " ";
        break;
  }
  switch ($prioridade2) {
    case 1:
        $procediment_2 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
        break;
    case 2:
        $procediment_2 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
        break;
    case 3:
        $procediment_2 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
        break;
    case 4:
        $procediment_2 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
        break;
    case 5:
        $procediment_2 = "Procedimento interno IT 001.";
        break;
    default:
        $procediment_2 = ""; // Ensure a default value is set
        break;
}
  switch ($prioridade3) {
    case 1:
        $procediment_3 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
        break;
    case 2:
        $procediment_3 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
        break;
    case 3:
        $procediment_3 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
        break;
    case 4:
        $procediment_3 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
        break;
    case 5:
        $procediment_3 = "Procedimento interno IT 001.";
    default:
        echo "";
        break;
  }
  switch ($prioridade4) {
    case 1:
        $procediment_4 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
        break;
    case 2:
        $procediment_4 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
        break;
    case 3:
        $procediment_4 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
        break;
    case 4:
        $procediment_4 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
        break;
    case 5:
        $procediment_4 = "Procedimento interno IT 001.";
    default:
        echo " ";
        break;
  }
echo "Prioridade 2: $prioridade2<br>";
echo "Prioridade 3: $prioridade3<br>";
echo "Prioridade 4: $prioridade4<br>";
  
  $sql_insert = "INSERT INTO analise_quimica (estadoSql,    sequencia,    responsavel,      COD,    versao,    id,    analise_quimica,    revisao,    id_cod,    num_relatorio,    C,    Mn,    P,    S,    Si,    Cr,    Ni,    Mo,    Cu,    N,    Al,    V,    W,    Co,    Ti,    Pb,    B,    Ca,    Mg,    Ce,    Zr,    Ta,    Sn,   procediment,    prioridade1,    prioridade2,    prioridade3,    prioridade4,    procediment_,    prioridade_1,     prioridade_2,     prioridade_3,     prioridade_4,     endereco,    conclusao,    comentarios)
                      VALUES               ('$estadoSql', '$sequencia', '$responsavel',   '$COD', '$versao', '$id', '$analise_quimica', '$revisao', '$id_cod', '$num_relatorio', '$C', '$Mn', '$P', '$S', '$Si', '$Cr', '$Ni', '$Mo', '$Cu', '$N', '$Al', '$V', '$W', '$Co', '$Ti', '$Pb', '$B', '$Ca', '$Mg', '$Ce', '$Zr', '$Ta', '$Sn', '$procediment', '$prioridade1', '$prioridade2', '$prioridade3', '$prioridade4', '$procediment_', '$procediment_1', '$procediment_2', '$procediment_3', '$procediment_4', '$endereco', '$conclusao', '$comentarios')";
if ($conn->query($sql_insert) === TRUE) {
    echo "Dados inseridos com sucesso!";
} else {
    echo "Erro ao inserir dados: " . $conn->error;
}

$database   = "maquinas";

$ronn = new mysqli($servername, $username, $password, $database);
if ($ronn->connect_error) {
    die("Connection failed: " . $ronn->connect_error);
}
$sql = "SELECT 
            CODM,
            versao_maquina,
            maquina_de_ensaio_universal_analise_quimica,
            modelo_maquina_de_ensaio,
            certificado_de_calibracao_maquina_de_ensaio,
            termohigrometro,
            certificado_de_calibracao_termohigrometro
        FROM analise_quimica
        
        ORDER BY CODM DESC
        LIMIT 1";


$result = $ronn->query($sql);

if ($result && $result->num_rows > 0) {
    // Se encontrou, armazena os dados do registro
    $row = $result->fetch_assoc();

    $codm                                     = $row['CODM'];
    $versao_maquina                           = $row['versao_maquina'];
    $maquina_de_ensaio_universal              = $row['maquina_de_ensaio_universal_analise_quimica'];
    $modelo_maquina_de_ensaio                 = $row['modelo_maquina_de_ensaio'];
    $certificado_de_calibracao_maquina_de_ensaio           = $row['certificado_de_calibracao_maquina_de_ensaio'];
    $termohigrometro                          = $row['termohigrometro'];
    $certificado_de_calibracao_termohigrometro   = $row['certificado_de_calibracao_termohigrometro'];
} else {
    // Caso não encontre o registro, define variáveis vazias ou exibe uma mensagem
    $codm = $versao_maquina = $maquina_de_ensaio_universal = $modelo_maquina_de_ensaio =
    $certificado_de_calibracao_maquina_de_ensaio                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        = $termohigrometro =
    $certificado_calibracao_termohigrometro = "";
    $certificado_de_calibracao_termohigrometro = "";
    echo "<p>Registro não encontrado.</p>";
}
$cert1 = $modelo_maquina_de_ensaio;
$cert2 =$certificado_de_calibracao_maquina_de_ensaio;
$cert4 = $certificado_de_calibracao_termohigrometro;

$text1 = 'Equipamentos utilizados na realização dos ensaios';
$text2 ='Condições ambientais dos ensaios';
$text3 ='   ' . $maquina_de_ensaio_universal . $cert1;
$text4 ='Temperatura de realização do ensaio/análise';
$text5 ='Certificado Calibração n°:       '. $cert2;
$text6 ='Condições Ambientais';
$text8 ='Temperatura          22°C';
$text10 ='Umidade		50%';
$text11 ='   ' . $termohigrometro;
$text12 ='Certificado Calibração n°:       ' .$cert4;
$traço = '-';
$conn->close();
function is_filled($value) {
    return $value !== null && $value !== '' && $value !== '-';
}
?>

  <div id="header">
    <img src="http://localhost/img/logo.png" alt="Logo da Empresa" id="imagem_logo" style="display:none;">
    <img src="http://localhost/img/QRcode.jpg" alt="QRcode" id="imagem_QRcode" style="display:none;">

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
addTextWithLineBreakAndStyleLimited('Solicitante:' + <?php echo json_encode(htmlspecialchars($_SESSION['cliente'])); ?>, 10, ypagina, maxWidth, 1);
addTextWithLineBreakAndStyleLimited('Endereço: ' + <?php echo json_encode(htmlspecialchars($endereco)); ?>, 10, ypagina, maxWidth, 2);
doc.setFontStyle('bold');
addTextWithLineBreakLimited('Identificação Fornecida Pelo Solicitante', 10, ypagina, maxWidth, 1);
doc.setFontStyle('normal');
addTextWithLineBreakAndStyleLimited('Amostra: ' + <?php echo json_encode(htmlspecialchars($_SESSION['amostra'])); ?>, 10, ypagina, 180, 2);
addTextWithLineBreakAndStyleLimited('Material: ' + <?php echo json_encode(htmlspecialchars($_SESSION['material'])); ?>, 10, ypagina, maxWidth, 2);
addTextWithLineBreakAndStyleLimited('Fornecedor: ' + <?php echo json_encode(htmlspecialchars($_SESSION['fornecedor'])); ?>, 10, ypagina, maxWidth, 2);
addTextWithLineBreakAndStyleLimited('Ensaio(s) / Análise(s) Solicitado(s):'+'   Análise Química', 10, ypagina, maxWidth, 3);

if (ypagina < 76) {
    ypagina = 76;
}
doc.setFontSize(12); 
doc.setFontStyle('bold');
ypagina +=5;
addTextWithLineBreak('RESULTADO OBTIDOS', 80, ypagina, maxWidth);	
doc.setFontSize(9);

ytabela = 130;

doc.setFillColor(192, 192, 192); // Cinza
doc.rect(9, ypagina, 191, 10, 'F');
doc.line(9, ypagina, 200, ypagina); // Linha superior
yTcima = ypagina;
ypagina -= 2;
ypagina += 6;
 
addTextWithLineBreak('Composição (% peso)', 88, ypagina, maxWidth);
ypagina -= 1;
y +=1.5;
var x = 40;
drawCenteredText(doc,'C ',  x + 15,     ypagina, maxWidth);  
drawCenteredText(doc,'Mn',  x + 26.5,  ypagina, maxWidth);
drawCenteredText(doc,'P ',  x + 38,   ypagina, maxWidth);
drawCenteredText(doc,'S ',  x + 49.5,  ypagina, maxWidth);
drawCenteredText(doc,'Si',  x + 61,  ypagina, maxWidth);
drawCenteredText(doc,'Cr',  x + 72.5,   ypagina, maxWidth);
drawCenteredText(doc,'Ni',  x + 84,  ypagina, maxWidth);
drawCenteredText(doc,'Mo',  x + 95.5,  ypagina, maxWidth);
drawCenteredText(doc,'Cu',  x + 107,  ypagina, maxWidth);
drawCenteredText(doc,'N ',  x + 118.5, ypagina, maxWidth);
drawCenteredText(doc,'Al',  x + 130, ypagina, maxWidth);
drawCenteredText(doc,'V ',  x + 141.5,    ypagina, maxWidth);
drawCenteredText(doc,'W ',  x + 153,    ypagina, maxWidth);
ypagina += 3;

doc.line(9, ypagina, 200, ypagina); // Linha meio cima
ypagina += 10;

addTextWithLineBreak('Especificado ', 14, ypagina, maxWidth);
doc.setFontStyle('normal');
ypagina -= 2;

var y = ypagina-9;

doc.setFontSize(9);
function tratarValor(valor) {
    return (valor === "-") ? valor : valor.toString();
}
function drawCenteredText(doc, text, xCenter, y) {
    const textWidth = doc.getTextWidth(text);
    const startX = xCenter - (textWidth / 2);
    doc.text(text, startX, y);
}

doc.setFontStyle('bold');
doc.text("Mínimo", 38, y+2);
doc.setFontStyle('normal');


drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['C_min'] )); ?>, x + 15,    y + 2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Mn_min'])); ?>, x + 26.5, y + 2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['P_min'] )); ?>, x + 38,  y + 2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['S_min'] )); ?>, x + 49.5, y + 2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Si_min'])); ?>, x + 61, y + 2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Cr_min'])); ?>, x + 72.5,  y + 2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Ni_min'])); ?>, x + 84, y + 2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Mo_min'])); ?>, x + 95.5, y + 2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Cu_min'])); ?>, x + 107, y + 2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['N_min'] )); ?>, x + 118.5,y + 2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Al_min'])); ?>, x + 130,y + 2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['V_min'] )); ?>, x + 141.5,   y + 2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['W_min'] )); ?>, x + 153,   y + 2);

// Adiciona os valores máximos
y += 10; // Ajusta a posição vertical para a próxima linha
doc.setFontStyle('bold');
doc.text("Máximo", 38, y);
doc.setFontStyle('normal');


drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['C_max'] )); ?>, x + 15,    y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Mn_max'])); ?>, x + 26.5, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['P_max'] )); ?>, x + 38,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['S_max'] )); ?>, x + 49.5, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Si_max'])); ?>, x + 61, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Cr_max'])); ?>, x + 72.5,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Ni_max'])); ?>, x + 84, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Mo_max'])); ?>, x + 95.5, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Cu_max'])); ?>, x + 107, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['N_max'] )); ?>, x + 118.5,   y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Al_max'])); ?>, x + 130, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['V_max'] )); ?>, x + 141.5,   y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['W_max'] )); ?>, x + 153,   y);
 yLinha = y+4;
doc.line(9, yLinha, 200, yLinha); // Linha inferior
y += 9 ; // Ajusta a posição vertical para a próxima linha
doc.setFontStyle('bold');
doc.text("Obtido", 22, y);


drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($C )); ?>, x + 15,     y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Mn)); ?>, x + 26.5,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($P )); ?>, x + 38,   y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($S )); ?>, x + 49.5,  y); 
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Si)); ?>, x + 61,     y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Cr)); ?>, x + 72.5,   y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Ni)); ?>, x + 84,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Mo)); ?>, x + 95.5,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Cu)); ?>, x + 107,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($N )); ?>, x + 118.5,    y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Al)); ?>, x + 130,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($V )); ?>, x + 141.5,    y); 
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($W )); ?>, x + 153,    y);


yTbaixo = y+2;

doc.line(9, yTbaixo, 200, yTbaixo); // Linha inferior

ypagina += 15;
doc.setFillColor(192, 192, 192); // Cinza
doc.rect(9, ypagina, 191, 10, 'F');
doc.line(9, ypagina, 200, ypagina); // Linha superior
yTcima = ypagina;
ypagina -= 2;
ypagina += 6;
addTextWithLineBreak('Composição (% peso)', 88, ypagina, maxWidth);
ypagina -= 1;
drawCenteredText(doc,'Co',  x + 15,     ypagina, maxWidth);  
drawCenteredText(doc,'Ti',  x + 26.5,  ypagina, maxWidth);
drawCenteredText(doc,'Pb',  x + 38,   ypagina, maxWidth);
drawCenteredText(doc,'B ',  x + 49.5,  ypagina, maxWidth);
drawCenteredText(doc,'Ca',  x + 61,  ypagina, maxWidth);
drawCenteredText(doc,'Mg',  x + 72.5,   ypagina, maxWidth);
drawCenteredText(doc,'Ce',  x + 84,  ypagina, maxWidth);
drawCenteredText(doc,'Zr',  x + 95.5,  ypagina, maxWidth);
drawCenteredText(doc,'Ta',  x + 107,  ypagina, maxWidth);
drawCenteredText(doc,'Sn',  x + 118.5, ypagina, maxWidth);
ypagina += 2.85;
doc.line(9, ypagina, 200, ypagina); // Linha meio cima
ypagina += 10;
addTextWithLineBreak('Especificado ', 14, ypagina, maxWidth);
doc.setFontStyle('normal');
ypagina -= 2;
var x = 40;
var y = ypagina-9;
doc.setFontSize(9);
function tratarValor(valor) {
    return (valor === "-") ? valor : valor.toString();
}
// Adiciona os valores mínimos
doc.setFontStyle('bold');
doc.text("Mínimo", 38, y+2);
doc.setFontStyle('normal');

drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Co_min'])); ?>, x + 15,     y+2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Ti_min'])); ?>, x + 26.5,  y+2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Pb_min'])); ?>, x + 38,   y+2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['B_min'] )); ?>, x + 49.5,  y+2); 
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Ca_min'])); ?>, x + 61,  y+2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Mg_min'])); ?>, x + 72.5,   y+2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Ce_min'])); ?>, x + 84,  y+2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Zr_min'])); ?>, x + 95.5,  y+2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Ta_min'])); ?>, x + 107,  y+2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Sn_min'])); ?>, x + 118.5, y+2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($traço )); ?>, x + 130,  y+2);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($traço )); ?>, x + 141.1,    y+2); 
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($traço )); ?>, x + 153,    y+2); 


// Adiciona os valores máximos
y += 10; // Ajusta a posição vertical para a próxima linha
doc.setFontStyle('bold');
doc.text("Máximo", 38, y);
doc.setFontStyle('normal');

drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Co_max'])); ?>, x + 15,    y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Ti_max'])); ?>, x + 26.5, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Pb_max'])); ?>, x + 38,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['B_max'] )); ?>, x + 49.5, y); 
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Ca_max'])); ?>, x + 61, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Mg_max'])); ?>, x + 72.5,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Ce_max'])); ?>, x + 84, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Zr_max'])); ?>, x + 95.5, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Ta_max'])); ?>, x + 107, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($_SESSION['Sn_max'])); ?>, x + 118.5, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($traço )); ?>, x + 130,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($traço )); ?>, x + 141.5,    y); 
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($traço )); ?>, x + 153,    y);
 yLinha = y+4;
doc.line(9, yLinha, 200, yLinha); // Linha inferior
y += 9 ; // Ajusta a posição vertical para a próxima linha
doc.setFontStyle('bold');
doc.text("Obtido", 22, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Co ));   ?>, x + 15,     y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Ti));    ?>, x + 26.5,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Pb));    ?>, x + 38,   y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($B ));    ?>, x + 49.5,  y); 
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Ca));    ?>, x + 61,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Mg));    ?>, x + 72.5,   y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Ce));    ?>, x + 84,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Zr));    ?>, x + 95.5,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Ta));    ?>, x + 107,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Sn));    ?>, x + 118.5, y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($traço)); ?>, x + 130,  y);
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($traço)); ?>, x + 141.5,    y); 
drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($traço)); ?>, x + 153,    y);

yTbaixo = y+2;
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
ypagina += 6;
doc.line(9, ypagina, 200, ypagina); // Linha inferior
ypagina += 4;
addTextWithLineBreakAndStyleLimited('Conclusão: <?php   echo $conclusao ?>',  9,ypagina, maxWidth, 3);
addTextWithLineBreakAndStyleLimited('Comentarios: <?php echo $comentarios ?>',9,ypagina, maxWidth, 3);
if(ypagina+6 < 179){
    ypagina = 179;
}
const tamanhoQuadradinho = 1;
ypagina +=6
doc.setFontSize(10);
doc.setFontStyle('bold');
doc.setFontStyle('bold');
addNTextWithLineBreak('<?php echo $text1  ?>',9,  ypagina, maxWidth);
addTextWithLineBreak1('<?php echo $text2  ?>',118,ypagina, maxWidth);
doc.setFontSize(9);
doc.setFontStyle('normal');
addNTextWithLineBreak('<?php echo $text3  ?>',9,  ypagina, maxWidth);
doc.rect(9, ypagina-1 - tamanhoQuadradinho /  2,  tamanhoQuadradinho, tamanhoQuadradinho, 'F');
addTextWithLineBreak1('<?php echo $text4  ?>',118,ypagina, maxWidth);
addNTextWithLineBreak('<?php echo $text5  ?>',9,  ypagina, maxWidth);
addTextWithLineBreak1('<?php echo $text6  ?>',118,ypagina, maxWidth);
doc.rect(9, ypagina-1 - tamanhoQuadradinho /  2,  tamanhoQuadradinho, tamanhoQuadradinho, 'F');
addNTextWithLineBreak('<?php echo $text11 ?>',9,  ypagina, maxWidth);
addTextWithLineBreak1('<?php echo $text8  ?>',118,ypagina, maxWidth);
addNTextWithLineBreak('<?php echo $text12 ?>',9,  ypagina, maxWidth);
addTextWithLineBreak1('<?php echo $text10 ?>',118,ypagina, maxWidth);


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
    
    <?php if (!empty($procediment_2)): ?>
        addTextWithLineBreak1('<?php echo $procediment_2; ?>', 9, ypagina, maxWidth);
    <?php endif; ?>
    
    <?php if (!empty($procediment_3)): ?>
        addTextWithLineBreak1('<?php echo $procediment_3; ?>', 9, ypagina, maxWidth);
    <?php endif; ?>
    
    <?php if (!empty($procediment_4)): ?>
        addTextWithLineBreak1('<?php echo $procediment_4; ?>', 9, ypagina, maxWidth);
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