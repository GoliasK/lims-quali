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
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "relatorios";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
} 
$edic = $_POST['edic'];
$sql_revisao = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia, ensaio_tracao_solda_ASME_IX 
                FROM ensaio_tracao_solda_ASME_IX 
                WHERE id = ?";

$stmt = $conn->prepare($sql_revisao);
$stmt->bind_param("i", $ordem_servico);
$stmt->execute();
$result_revisao = $stmt->get_result();

if ($result_revisao && $row = $result_revisao->fetch_assoc()) {
    $total_revisoes = $row['total_revisoes']; // Quantidade de revisões registradas
    $ensaio_tracao_solda_ASME_IX = $row['ensaio_tracao_solda_ASME_IX']; // Outros dados
    $sequencia = ($row['max_sequencia'] !== null) ? $row['max_sequencia'] + 1 : 1;
    // Se for a primeira ou segunda revisão, mantém 0
    if ($edic == 0) {
        $revisao = ($row['max_revisao'] <= 0) ? 0 : 0;   
    }
    if ($edic == 1) {
        $revisao = ($row['max_revisao'] <= 0) ? $row['max_revisao'] + 1 : $row['max_revisao'] + 1;
    }
} else {
    die("Erro ao executar a consulta: " . $conn->error);
}

echo "Revisão: $revisao, Sequência: $sequencia" . '<br>';
$ano = date("y");
$cliente_id = str_pad($_SESSION['cliente_id'], 4, "0", STR_PAD_LEFT);
$os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT);
$cod_teste = "15";
function substituir_php_por_hifen($string) {
    return empty($string) ? '-' : $string;
}
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";
$responsavel = $_POST['responsavel'];
$dlc1 = substituir_php_por_hifen($_POST['dlc1']);
$dlc2 = substituir_php_por_hifen($_POST['dlc2']);
$dlc3 = substituir_php_por_hifen($_POST['dlc3']);
$dlc4 = substituir_php_por_hifen($_POST['dlc4']);
$area1   = substituir_php_por_hifen($_POST['area1']);
$area2   = substituir_php_por_hifen($_POST['area2']);
$area3   = substituir_php_por_hifen($_POST['area3']);
$area4   = substituir_php_por_hifen($_POST['area4']);
$largcp1 = substituir_php_por_hifen($_POST['largcp1']);
$largcp2 = substituir_php_por_hifen($_POST['largcp2']);
$largcp3 = substituir_php_por_hifen($_POST['largcp3']);
$largcp4 = substituir_php_por_hifen($_POST['largcp4']);
$especp1 = substituir_php_por_hifen($_POST['especp1']);
$especp2 = substituir_php_por_hifen($_POST['especp2']);
$especp3 = substituir_php_por_hifen($_POST['especp3']);
$especp4 = substituir_php_por_hifen($_POST['especp4']);
$formax1 = substituir_php_por_hifen($_POST['formax1']);
$formax2 = substituir_php_por_hifen($_POST['formax2']);
$formax3 = substituir_php_por_hifen($_POST['formax3']);
$formax4 = substituir_php_por_hifen($_POST['formax4']);
$limtresis1 = substituir_php_por_hifen($_POST['limtresis1']);
$limtresis2 = substituir_php_por_hifen($_POST['limtresis2']);
$limtresis3 = substituir_php_por_hifen($_POST['limtresis3']);
$limtresis4 = substituir_php_por_hifen($_POST['limtresis4']);
$localfrat1 = $_POST['localfrat1'];
$localfrat2 = $_POST['localfrat2'];
$localfrat3 = $_POST['localfrat3'];
$localfrat4 = $_POST['localfrat4'];
$endereco   = $_SESSION['END_EMPRESA'];
$conclusao   = $_POST['conclusao'];
$comentarios = $_POST['comentarios'];
$procediment = $_POST['procediment'];
$prioridade1 = $_POST['prioridade1'];
$prioridade2 = $_POST['prioridade2'];
$prioridade3 = $_POST['prioridade3'];
$prioridade4 = $_POST['prioridade4'];

echo $num_relatorio . '<br>';
echo "conclusao: "              . $conclusao               . "<br>";
echo "comentarios: "            . $comentarios             . "<br>";
echo "procedimento: "           . $procediment             . "<br>";
echo "ensaio_tracao_solda_ASME_IX: "        . $ensaio_tracao_solda_ASME_IX         . "<br>";
echo "Codigo"                   . $cliente_id              . "<br>";
$estadoSql =1;
$procediment_ = '';
$prioridade_1 = '';
$prioridade_2 = '';
$prioridade_3 = '';
$prioridade_4 = '';
$sql = "SHOW CREATE TABLE ensaio_tracao_solda_ASME_IX;";
// Executando a consulta
$sql = "SHOW CREATE TABLE ensaio_tracao_solda_ASME_IX;";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Pegando o resultado
    $row = $result->fetch_assoc();
    $createTableSQL = $row['Create Table']; // Pega o comando SQL de criação

    // Exibindo formatado no HTML
    echo "<h3>Comando SQL para criação da tabela:</h3>";
    echo "<pre>" . htmlspecialchars($createTableSQL) . "</pre>";
} else {
    echo "Nenhum resultado encontrado.";
}
  switch ($procediment) {
  case 1:
      $procediment_ = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
      break;
  case 2:
      $procediment_ = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(a)";
      break;
  case 3:
      $procediment_ = " Procedimento interno IT 001";
      break;
  case 4:
      $procediment_ = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente";
      break;
    case 5:
      $procediment_ ="5";
  default:
      echo  " ";
      break;
  }
  switch ($prioridade1) {
    case 1:
        $prioridade_1 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
        break;
    case 2:
        $prioridade_1 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(a)";
        break;
    case 3:
        $prioridade_1 = "Procedimento interno IT 001";
        break;
    case 4:
        $prioridade_1 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente";
        break;
    case 5:
        $prioridade_1 = "5";
    default:
        echo " ";
        break;
  }
  switch ($prioridade2) {
    case 1:
        $prioridade_2 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
        break;
    case 2:
        $prioridade_2 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(a)";
        break;
    case 3:
        $prioridade_2 = "Procedimento interno IT 001";
        break;
    case 4:
        $prioridade_2 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente";
        break;
    case 5:
        $prioridade_2 = "5";
    default:
        echo " ";
        break;
  }
  switch ($prioridade3) {
    case 1:
        $prioridade_3 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
        break;
    case 2:
        $prioridade_3 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(a)";
        break;
    case 3:
        $prioridade_3 = "Procedimento interno IT 001";
        break;
    case 4:
        $prioridade_3 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente";
        break;
    case 5:
        $prioridade_3 = "5";
    default:
        echo "";
        break;
  }
  switch ($prioridade4) {
    case 1:
        $prioridade_4 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
        break;
    case 2:
        $prioridade_4 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(a)";
        break;
    case 3:
        $prioridade_4 = "Procedimento interno IT 002";
        break;
    case 4:
        $prioridade_4 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente";
        break;
    case 5:
        $prioridade_4 = "5";
    default:
        echo " ";
        break;
  }

$estadoSql = 1;
$id =$_SESSION['id'];
  $sql_insert = "INSERT INTO ensaio_tracao_solda_ASME_IX         (sequencia,    responsavel,      COD,    conclusao,    comentarios,    estadoSql,    versao,    id,    ensaio_tracao_solda_ASME_IX,    revisao,    id_cod,        num_relatorio,    procediment,    prioridade1,    prioridade2,    prioridade3,    prioridade4,    endereco,    procediment_,    prioridade_1,    prioridade_2,    prioridade_3,    prioridade_4,    largcp1,    largcp2,    largcp3,    largcp4,    especp1,     especp2,    especp3,       especp4,     dlc1,    dlc2,    dlc3,    dlc4,    area1,    area2,    area3,    area4,    formax1,     formax2,    formax3,     formax4,    limtresis1,    limtresis2,    limtresis3,     limtresis4,    localfrat1,    localfrat2,    localfrat3,    localfrat4)
                                                        VALUES ('$sequencia', '$responsavel',   '$COD', '$conclusao', '$comentarios', '$estadoSql', '$versao', '$id', '$ensaio_tracao_solda_ASME_IX', '$revisao', '$cliente_id', '$num_relatorio', '$procediment', '$prioridade1', '$prioridade2', '$prioridade3', '$prioridade4', '$endereco', '$procediment_', '$prioridade_1', '$prioridade_2', '$prioridade_3', '$prioridade_4', '$largcp1', '$largcp2', '$largcp3', '$largcp4', '$especp1',  '$especp2', '$especp3',    '$especp4',  '$dlc1', '$dlc2', '$dlc3', '$dlc4', '$area1', '$area2', '$area3', '$area4', '$formax1',   '$formax2', '$formax3', '$formax4', '$limtresis1', '$limtresis2', '$limtresis3',  '$limtresis4', '$localfrat1', '$localfrat2', '$localfrat3', '$localfrat4')";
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
            maquina_de_ensaio_universal_ensaio_tracao_solda_asme_ix,
            modelo_maquina_de_ensaio,
            certificado_de_calibracao_maquina_de_ensaio,
            paquimetro_universal,
            certificado_de_calibracao_paquimetro_universal,
            termohigrometro,
            certificado_de_calibracao_termohigrometro
        FROM ensaio_tracao_solda_asme_ix
        
        ORDER BY CODM DESC
        LIMIT 1";


$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    // Se encontrou, armazena os dados do registro
    $row = $result->fetch_assoc();

    $codm                                     = $row['CODM'];
    $versao_maquina                           = $row['versao_maquina'];
    $maquina_de_ensaio_universal              = $row['maquina_de_ensaio_universal_ensaio_tracao_solda_asme_ix'];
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
$cert1 =$certificado_de_calibracao_maquina_de_ensaio;
$cert2 =$certificado_de_calibracao_paquimetro_universal;
$cert3 =$certificado_de_calibracao_termohigrometro;

$text1 = 'Equipamentos utilizados na realização dos ensaios';
$text2 ='Condições ambientais dos ensaios';
$text3 ='   ' . $maquina_de_ensaio_universal . $modelo_maquina_de_ensaio;
$text4 ='Temperatura de realização do ensaio/análise';
$text5 ='Certificado Calibração n°:       '. $cert1;
$text6 ='Condições Ambientais';
$text7 ='   ' . $paquimetro_universal;
$text8 ='Temperatura          22°C';
$text10 ='Umidade		50%';
$text12 ='Certificado Calibração n°	' .$cert2;
$text13 ='   ' . $termohigrometro;
$text14 ='Certificado de Calibração        '. $cert3;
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
addTextWithLineBreakAndStyleLimited('Solicitante: ' + <?php echo json_encode(htmlspecialchars($_SESSION['cliente'])); ?>, 10, ypagina, maxWidth, 1);
addTextWithLineBreakAndStyleLimited('Endereço: ' + <?php echo json_encode(htmlspecialchars($endereco)); ?>, 10, ypagina, maxWidth, 2);
doc.setFontStyle('bold');
addTextWithLineBreakLimited('Identificação Fornecida Pelo Solicitante', 10, ypagina, maxWidth, 3);
doc.setFontStyle('normal');
addTextWithLineBreakAndStyleLimited('Amostra: ' + <?php echo json_encode(htmlspecialchars($_SESSION['amostra'])); ?>, 10, ypagina, 180, 3);
addTextWithLineBreakAndStyleLimited('Material: ' + <?php echo json_encode(htmlspecialchars($_SESSION['material'])); ?>, 10, ypagina, maxWidth, 2);
addTextWithLineBreakAndStyleLimited('Fornecedor: ' + <?php echo json_encode(htmlspecialchars($_SESSION['fornecedor'])); ?>, 10, ypagina, maxWidth, 2);
addTextWithLineBreakAndStyleLimited('Ensaio(s) / Análise(s) Solicitado(s): '+'   Ensaio de Dobramento – Conforme norma CSA W47.1-09.', 10, ypagina, maxWidth, 3);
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
ypagina += 3;
doc.setFillColor(192, 192, 192); // Cinza
doc.rect(9, ypagina, 191, 9, 'F');
function drawCenteredText(doc, text, xCenter, y) {
    const textWidth = doc.getTextWidth(text);
    const startX = xCenter - (textWidth / 2);
    doc.text(text, startX, y);
}

doc.line(9, ypagina, 200, ypagina); // Linha superior
yTcima = ypagina;
ypagina -= 2;
ypagina += 5;
var discor = 'CP’s';
var discor2 = 'L x E \n(mm) ';
var discor3 = ' Área \n(mm²) ';
var discor4 = 'Força Máxima\n          (N)'
var discor5 = 'Limite de Resistência\n              (MPa)'
var discor6 = 'Local da Fratura /\n          Tipo'

doc.setFontSize(8);
drawCenteredText(doc, discor, 15, ypagina+2);
drawCenteredText(doc, discor2, 49, ypagina+2);
drawCenteredText(doc, discor3, 84, ypagina+2);
drawCenteredText(doc, discor4, 119, ypagina+1);
drawCenteredText(doc, discor5, 156, ypagina+1);
drawCenteredText(doc, discor6, 190, ypagina+1);

// doc.text(discor7, 178, ypagina+2);
ypagina += 3;
ypagina +=3;
doc.line(9, ypagina, 200, ypagina); // Linha    meio cima
ypagina += 15;
// doc.line(58, ypagina-2, 200, ypagina-2); // Linha meio cima

doc.setFontStyle('normal');
ypagina -= 2;

var y = ypagina-9;

// Adiciona o cabeçalho da tabela
doc.setFontSize(9);
// Função para exibir "-" quando o valor for "-"
function tratarValor(valor) {
    return (valor === "-") ? valor : valor.toString();
}
// Adiciona os valores mínimos
ypagina +=10;

<?php if (is_filled($dlc1) || is_filled($largcp1) || is_filled($especp1) || is_filled($area1) || is_filled($formax1) || is_filled($limtresis1) || is_filled($localfrat1)): ?>
drawCenteredText(doc, <?php echo json_encode($dlc1); ?>, 15, y+2);
drawCenteredText(doc, <?php echo json_encode($largcp1 . ' x ' . $especp1); ?>, 44, y+2);
drawCenteredText(doc, <?php echo json_encode($area1); ?>,  78, y+2);
drawCenteredText(doc, <?php echo json_encode($formax1); ?>,  113, y+2);
drawCenteredText(doc, <?php echo json_encode($limtresis1); ?>,  146, y+2);
drawCenteredText(doc, <?php echo json_encode($localfrat1); ?>,  182, y+2);
        y +=8;
    <?php endif; ?>

    <?php if (is_filled($dlc2) || is_filled($largcp2) || is_filled($especp2) || is_filled($area2) || is_filled($formax2) || is_filled($limtresis2) || is_filled($localfrat2)): ?>
drawCenteredText(doc, <?php echo json_encode($dlc2); ?>, 15, y+2);
drawCenteredText(doc, <?php echo json_encode($largcp2 . ' x ' . $especp2); ?>, 44, y+2);
drawCenteredText(doc, <?php echo json_encode($area2); ?>,  78, y+2);
drawCenteredText(doc, <?php echo json_encode($formax2); ?>,  113, y+2);
drawCenteredText(doc, <?php echo json_encode($limtresis2); ?>,  146, y+2);
drawCenteredText(doc, <?php echo json_encode($localfrat2); ?>,  182, y+2);
        y +=8;
    <?php endif; ?>

    <?php if (is_filled($dlc3) || is_filled($largcp3) || is_filled($especp3) || is_filled($area3) || is_filled($formax3) || is_filled($limtresis3) || is_filled($localfrat3)): ?>
drawCenteredText(doc, <?php echo json_encode($dlc3); ?>, 15, y+2);
drawCenteredText(doc, <?php echo json_encode($largcp3 . ' x ' . $especp3); ?>, 44, y+2);
drawCenteredText(doc, <?php echo json_encode($area3); ?>,  78, y+2);
drawCenteredText(doc, <?php echo json_encode($formax3); ?>,  113, y+2);
drawCenteredText(doc, <?php echo json_encode($limtresis3); ?>,  146, y+2);
drawCenteredText(doc, <?php echo json_encode($localfrat3); ?>,  182, y+2);
        y +=8;
    <?php endif; ?>

    <?php if (is_filled($dlc4) || is_filled($largcp4) || is_filled($especp4) || is_filled($area4) || is_filled($formax4) || is_filled($limtresis4) || is_filled($localfrat4)): ?>
drawCenteredText(doc, <?php echo json_encode($dlc4); ?>, 15, y+2);
drawCenteredText(doc, <?php echo json_encode($largcp4 . ' x ' . $especp4); ?>, 44, y+2);
drawCenteredText(doc, <?php echo json_encode($area4); ?>,  78, y+2);
drawCenteredText(doc, <?php echo json_encode($formax4); ?>,  113, y+2);
drawCenteredText(doc, <?php echo json_encode($limtresis4); ?>,  146, y+2);
drawCenteredText(doc, <?php echo json_encode($localfrat4); ?>,  182, y+2);
        y +=8;
    <?php endif; ?>

yLinha = y;
ypagina = y;
doc.line(9, yLinha, 200, yLinha); // Linha inferior
ypagina += 4;

doc.line(9, yLinha, 200, yLinha); // Linha inferior
if(ypagina<140){
    ypagina = 140;
}
ypagina += 4;
doc.setFontSize(12); 
doc.setFontStyle('bold');
var conclu = 'CONCLUSÃO / OBSERVAÇÃO	'
doc.text(conclu,70, ypagina);
doc.setFontSize(9);

ypagina += 8;
doc.line(9, ypagina, 200, ypagina); // Linha inferior
ypagina += 6;
addTextWithLineBreakAndStyleLimited('Conclusão:<?php echo $conclusao ?>', 9,ypagina, maxWidth,2);
addTextWithLineBreakAndStyleLimited('Comentarios:<?php echo $comentarios ?>',9,ypagina, maxWidth, 2);

if(ypagina+6 < 179){
    ypagina = 179;
}

const tamanhoQuadradinho = 1;

ypagina +=6
// Posteriormente preciso adptar essa parte, pra poder alterar e colocar nas variaveis 
doc.setFontSize(10);
// AGORA DEIXAR EM BOLD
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
addNTextWithLineBreak('<?php echo $text8 ?>',118, ypagina, maxWidth);
addTextWithLineBreak1('<?php echo $text7 ?>',9, ypagina, maxWidth);
addNTextWithLineBreak('<?php echo $text10 ?>',118, ypagina, maxWidth);
addTextWithLineBreak1('<?php echo $text12 ?>',9,  ypagina, maxWidth);
doc.rect(9, ypagina-1 - tamanhoQuadradinho / 2, tamanhoQuadradinho, tamanhoQuadradinho, 'F');
addTextWithLineBreak1('<?php echo $text13 ?>',9,  ypagina, maxWidth);
addTextWithLineBreak1('<?php echo $text14 ?>',9,  ypagina, maxWidth);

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
doc.setFontStyle('bold');
if (ypagina >= 270){
    doc.line(9, ypagina-5, 200, ypagina-5);
}else{
    if(ypagina <272){
    ypagina = 272;
}
doc.line(9, ypagina-10, 200, ypagina-10);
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