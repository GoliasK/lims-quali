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
// Consulta para obter o número total de revisões e a última revisão da OS
$sql_revisao = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao, ensaio_dobramento_face_raiz_ASME  
                FROM ensaio_dobramento_face_raiz_ASME 
                WHERE id = ?";

$stmt = $conn->prepare($sql_revisao);
$stmt->bind_param("i", $ordem_servico);
$stmt->execute();
$result_revisao = $stmt->get_result();

if ($result_revisao && $row = $result_revisao->fetch_assoc()) {
    $total_revisoes = $row['total_revisoes']; // Quantidade de revisões registradas
    $max_revisao = $row['max_revisao']; // Última revisão registrada
    $ensaio_dobramento_face_raiz_ASME = $row['ensaio_dobramento_face_raiz_ASME']; // Dados do ensaio

    // Se for a primeira ou segunda revisão, mantém 0
    if ($total_revisoes < 2) {
        $revisao = 0;
    } else {
        // Se já houver 2 registros ou mais, começa a contar revisão
        $revisao = $max_revisao + 1;
    }
} else {
    die("Erro ao executar a consulta: " . $conn->error);
}

// Agora, a variável $revisao tem o valor correto


$ano = date("y");
$cliente_id = str_pad($_SESSION['cliente_id'], 4, "0", STR_PAD_LEFT);
$os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT);
$cod_teste = "07";
function substituir_php_por_hifen($string) {
    return empty($string) ? '-' : $string;
}
$responsavel  = $_POST['responsavel'];
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";
$tipo_dobramento1 = $_POST['tipo_dobramento1'];
$tipo_dobramento2 = $_POST['tipo_dobramento2'];
$tipo_dobramento3 = $_POST['tipo_dobramento3'];
$tipo_dobramento4 = $_POST['tipo_dobramento4'];
$dlc1       = substituir_php_por_hifen($_POST['dlc1']);
$dlc2       = substituir_php_por_hifen($_POST['dlc2']);
$dlc3       = substituir_php_por_hifen($_POST['dlc3']);
$dlc4       = substituir_php_por_hifen($_POST['dlc4']);
$largcp1    = substituir_php_por_hifen($_POST['largcp1']);
$largcp2    = substituir_php_por_hifen($_POST['largcp2']);
$largcp3    = substituir_php_por_hifen($_POST['largcp3']);
$largcp4    = substituir_php_por_hifen($_POST['largcp4']);
$compcp1    = substituir_php_por_hifen($_POST['compcp1']);
$compcp2    = substituir_php_por_hifen($_POST['compcp2']);
$compcp3    = substituir_php_por_hifen($_POST['compcp3']);
$compcp4    = substituir_php_por_hifen($_POST['compcp4']);
$altcp1     = substituir_php_por_hifen($_POST['altcp1']);
$altcp2     = substituir_php_por_hifen($_POST['altcp2']);
$altcp3     = substituir_php_por_hifen($_POST['altcp3']);
$altcp4     = substituir_php_por_hifen($_POST['altcp4']);
$diamecut1  = substituir_php_por_hifen($_POST['diamecut1']);
$diamecut2  = substituir_php_por_hifen($_POST['diamecut2']);
$diamecut3  = substituir_php_por_hifen($_POST['diamecut3']);
$diamecut4  = substituir_php_por_hifen($_POST['diamecut4']);
$distapoio1 = substituir_php_por_hifen($_POST['distapoio1']);
$distapoio2 = substituir_php_por_hifen($_POST['distapoio2']);
$distapoio3 = substituir_php_por_hifen($_POST['distapoio3']);
$distapoio4 = substituir_php_por_hifen($_POST['distapoio4']);
$Angapoio1  = substituir_php_por_hifen($_POST['Angapoio1']);
$Angapoio2  = substituir_php_por_hifen($_POST['Angapoio2']);
$Angapoio3  = substituir_php_por_hifen($_POST['Angapoio3']);
$Angapoio4  = substituir_php_por_hifen($_POST['Angapoio4']);
$descontinuidade1 = $_POST['descontinuidade1'];
$descontinuidade2 = $_POST['descontinuidade2'];
$descontinuidade3 = $_POST['descontinuidade3'];
$descontinuidade4 = $_POST['descontinuidade4'];
$endereco    = $_POST['endereco'];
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
echo "ensaio_dobramento_face_raiz_ASME: "        . $ensaio_dobramento_face_raiz_ASME         . "<br>";
echo "Codigo"                   . $cliente_id              . "<br>";
$estadoSql =1;
$procediment_ = '';
$prioridade_1 = '';
$prioridade_2 = '';
$prioridade_3 = '';
$prioridade_4 = '';
$sql = "SHOW CREATE TABLE ensaio_dobramento_face_raiz_ASME;";
// Executando a consulta
$sql = "SHOW CREATE TABLE ensaio_dobramento_face_raiz_ASME;";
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
      $procediment_ = "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
      break;
  case 2:
      $procediment_ = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
      break;
  case 3:
      $procediment_ = " Procedimento interno IT 002";
      break;
  case 4:
      $procediment_ ="4";
      break;
    case 5:
      $procediment_ ="5";
  default:
      echo  " ";
      break;
  }
  switch ($prioridade1) {
    case 1:
        $prioridade_1 = "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
        break;
    case 2:
        $prioridade_1 = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
        break;
    case 3:
        $prioridade_1 = "Procedimento interno IT 002";
        break;
    case 4:
        $prioridade_1 = "4";
        break;
    case 5:
        $prioridade_1 = "5";
    default:
        echo " ";
        break;
  }
  switch ($prioridade2) {
    case 1:
        $prioridade_2 = "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
        break;
    case 2:
        $prioridade_2 = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
        break;
    case 3:
        $prioridade_2 = "Procedimento interno IT 002";
        break;
    case 4:
        $prioridade_2 = "4";
        break;
    case 5:
        $prioridade_2 = "5";
    default:
        echo " ";
        break;
  }
  switch ($prioridade3) {
    case 1:
        $prioridade_3 = "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
        break;
    case 2:
        $prioridade_3 = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
        break;
    case 3:
        $prioridade_3 = "Procedimento interno IT 002";
        break;
    case 4:
        $prioridade_3 = "4";
        break;
    case 5:
        $prioridade_3 = "5";
    default:
        echo "";
        break;
  }
  switch ($prioridade4) {
    case 1:
        $prioridade_4 = "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
        break;
    case 2:
        $prioridade_4 = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
        break;
    case 3:
        $prioridade_4 = "Procedimento interno IT 002";
        break;
    case 4:
        $prioridade_4 = "4";
        break;
    case 5:
        $prioridade_4 = "5";
    default:
        echo " ";
        break;
  }

$estadoSql = 1;
$id =$_SESSION['id'];
  $sql_insert = "INSERT INTO ensaio_dobramento_face_raiz_ASME    (responsavel,    COD,    conclusao,    comentarios,    estadoSql,    versao,    id,    ensaio_dobramento_face_raiz_ASME,    revisao,    id_cod,        num_relatorio,    procediment,    prioridade1,    prioridade2,    prioridade3,    prioridade4,    endereco,    procediment_,    prioridade_1,    prioridade_2,    prioridade_3,    prioridade_4,    largcp1,    largcp2,    largcp3,    largcp4,    tipo_dobramento1,     tipo_dobramento2,    tipo_dobramento3,       tipo_dobramento4,     dlc1,    dlc2,    dlc3,    dlc4,    compcp1,    compcp2,    compcp3,    compcp4,    altcp1,     altcp2,    altcp3,     altcp4,    diamecut1,    diamecut2,    diamecut3,     diamecut4,    distapoio1,    distapoio2,    distapoio3,    distapoio4,    Angapoio1,    Angapoio2,    Angapoio3,    Angapoio4,     descontinuidade1,    descontinuidade2,    descontinuidade3,    descontinuidade4)
                                                        VALUES ('$responsavel', '$COD', '$conclusao', '$comentarios', '$estadoSql', '$versao', '$id', '$ensaio_dobramento_face_raiz_ASME', '$revisao', '$cliente_id', '$num_relatorio', '$procediment', '$prioridade1', '$prioridade2', '$prioridade3', '$prioridade4', '$endereco', '$procediment_', '$prioridade_1', '$prioridade_2', '$prioridade_3', '$prioridade_4', '$largcp1', '$largcp2', '$largcp3', '$largcp4', '$tipo_dobramento1',  '$tipo_dobramento2', '$tipo_dobramento3',    '$tipo_dobramento4',  '$dlc1', '$dlc2', '$dlc3', '$dlc4', '$compcp1', '$compcp2', '$compcp3', '$compcp4', '$altcp1',   '$altcp2', '$altcp3', '$altcp4', '$diamecut1', '$diamecut2', '$diamecut3',  '$diamecut4', '$distapoio1', '$distapoio2', '$distapoio3', '$distapoio4', '$Angapoio1', '$Angapoio2', '$Angapoio3', '$Angapoio4',  '$descontinuidade1', '$descontinuidade2', '$descontinuidade3', '$descontinuidade4' )";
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

// Recebe o parâmetro que identifica o registro (neste exemplo, 'versao_maquina')
$versao_maquina_param = isset($_GET['versao_maquina']) ? $_GET['versao_maquina'] : '';
$versao_maquina_param = $ronn->real_escape_string($versao_maquina_param);

// Query para buscar o registro atual na tabela 'analise_macrografica'
$sql = "SELECT 
            CODM,
            versao_maquina,
            maquina_de_ensaio_universal_ensaio_dobramento_face_raiz_asme,
            modelo_maquina_de_ensaio,
            certificado_de_calibracao_maquina_de_ensaio,
            paquimetro_universal,
            certificado_de_calibracao_paquimetro_universal,
            termohigrometro,
            certificado_de_calibracao_termohigrometro
        FROM ensaio_dobramento_face_raiz_asme
        
        ORDER BY CODM DESC
        LIMIT 1";


$result = $ronn->query($sql);

if ($result && $result->num_rows > 0) {
    // Se encontrou, armazena os dados do registro
    $row = $result->fetch_assoc();

    $codm                                     = $row['CODM'];
    $versao_maquina                           = $row['versao_maquina'];
    $maquina_de_ensaio_universal_ensaio_dobramento_face_raiz_asme              = $row['maquina_de_ensaio_universal_ensaio_dobramento_face_raiz_asme'];
    $modelo_maquina_de_ensaio                 = $row['modelo_maquina_de_ensaio'];
    $certificado_de_calibracao_maquina_de_ensaio           = $row['certificado_de_calibracao_maquina_de_ensaio'];
    $paquimetro_universal                     = $row['paquimetro_universal'];
    $certificado_de_calibracao_paquimetro_universal        = $row['certificado_de_calibracao_paquimetro_universal'];
    $termohigrometro                          = $row['termohigrometro'];
    $certificado_de_calibracao_termohigrometro   = $row['certificado_de_calibracao_termohigrometro'];
} else {
    // Caso não encontre o registro, define variáveis vazias ou exibe uma mensagem
    $codm = $versao_maquina = $maquina_de_ensaio_universal_ensaio_dobramento_face_raiz_asme = $modelo_maquina_de_ensaio =
    $certificado_de_calibracao_maquina_de_ensaio = $paquimetro_universal =
    $certificado_de_calibracao_paquimetro_universal = $termohigrometro =
    $certificado_calibracao_termohigrometro = "";
    $certificado_de_calibracao_termohigrometro = "";
    echo "<p>Registro não encontrado.</p>";
}


$cert1 = ' ' . $modelo_maquina_de_ensaio;
$cert3 = $certificado_de_calibracao_paquimetro_universal;
$cert5 = $certificado_de_calibracao_maquina_de_ensaio;
$cert6 = $certificado_de_calibracao_termohigrometro;

$text1 = 'Equipamentos utilizados na realização dos ensaios';
$text2 = 'Condições ambientais dos ensaios';
$text3 = '   ' . $maquina_de_ensaio_universal_ensaio_dobramento_face_raiz_asme . $cert1;
$text4 = 'Temperatura de realização do ensaio/análise';
$text5 = 'Certificado Calibração n°:       '. $cert5;
$text6 = 'Condições Ambientais';
$text7 = '   ' . $paquimetro_universal;
$text8 = 'Temperatura          22°C';
$text10 = 'Umidade		50%';
$text12 = 'Certificado Calibração n°:       ' .$cert3;
$text13 = '   ' . $termohigrometro;
$text14 = 'Certificado de Calibração        '. $cert6;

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
addTextWithLineBreakLimited('Identificação Fornecida Pelo Solicitante', 10, ypagina, maxWidth, 1);
doc.setFontStyle('normal');
addTextWithLineBreakAndStyleLimited('Amostra: ' + <?php echo json_encode(htmlspecialchars($_SESSION['amostra'])); ?>, 10, ypagina, 180, 2);
addTextWithLineBreakAndStyleLimited('Material: ' + <?php echo json_encode(htmlspecialchars($_SESSION['material'])); ?>, 10, ypagina, maxWidth, 2);
addTextWithLineBreakAndStyleLimited('Fornecedor: ' + <?php echo json_encode(htmlspecialchars($_SESSION['fornecedor'])); ?>, 10, ypagina, maxWidth, 2);
addTextWithLineBreakAndStyleLimited('Ensaio(s) / Análise(s) Solicitado(s): ' + '    Ensaio de Dobramento – Conforme norma CSA W47.1-09.', 10, ypagina, maxWidth, 3);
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

doc.line(9, ypagina, 200, ypagina); // Linha superior
yTcima = ypagina;
ypagina -= 2;
ypagina += 5;
var x = 32;
var discor = 'CP’s';
var discor2 = 'Tipo de Dobramento';
var discor3 = 'Dimensões (mm)';
var discor4 = 'Diâmetro do cutelo';
var complem = '(mm)';
var discor5 = 'Distáncia entre apoios';
var discor6 = 'Ángulo de Dobramento';
var angular = '(°)'
var discor7 = 'Comentários';
doc.setFontSize(8)  ;
drawCenteredText(doc, discor, 13, ypagina+2);
drawCenteredText(doc, discor2, 31.96, ypagina+2);
drawCenteredText(doc, discor3, 64.96, ypagina+2);
drawCenteredText(doc, discor4, 93.94, ypagina+1);
drawCenteredText(doc, complem, 93.94, ypagina+5);
drawCenteredText(doc, discor5, 123.92, ypagina+1);
drawCenteredText(doc, complem, 123.92, ypagina+5);
drawCenteredText(doc, discor6, 157.9, ypagina+1);
drawCenteredText(doc, angular, 157.9, ypagina+5);
drawCenteredText(doc, discor7, 186.88, ypagina+2);
ypagina += 3;
ypagina +=3;
doc.line(9, ypagina, 200, ypagina); // Linha meio cima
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
// Adiciona os valores mínimos(145, ypag, maxWidth, 1);
ypagina +=10;

function drawCenteredText(doc, text, xCenter, y) {
    const textWidth = doc.getTextWidth(text);
    const startX = xCenter - (textWidth / 2);
    doc.text(text, startX, y);
}
<?php if (is_filled($dlc1) || is_filled($tipo_dobramento1) || is_filled($largcp1) || is_filled($compcp1) || is_filled($altcp1) || is_filled($diamecut1) || is_filled($distapoio1) || is_filled($Angapoio1) || is_filled($descontinuidade1)): ?>
    drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($dlc1)); ?>, 13, y+2);
    drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($tipo_dobramento1)); ?>, 31.96, y+2);
    drawCenteredText(doc, 
            <?php echo json_encode(htmlspecialchars($largcp1)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($compcp1)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($altcp1)); ?>,64.96,y+2);
    drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($diamecut1));  ?>,  93.94, y+2);
    drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($distapoio1)); ?>, 123.92, y+2);
    drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Angapoio1));  ?>,  157.9, y+2);
    drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($descontinuidade1)); ?>, 186.88, y+2);
        y +=8;
    <?php endif; ?>

    <?php if (is_filled($dlc2) || is_filled($tipo_dobramento2) || is_filled($largcp2) || is_filled($compcp2) || is_filled($altcp2) || is_filled($diamecut2) || is_filled($distapoio2) || is_filled($Angapoio2) || is_filled($descontinuidade2)): ?>
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($dlc2)); ?>, 13, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($tipo_dobramento2)); ?>, 31.96, y+2);
        drawCenteredText(doc, 
            <?php echo json_encode(htmlspecialchars($largcp2)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($compcp2)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($altcp2)); ?>,64.96,y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($diamecut2));  ?>,  93.94, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($distapoio2)); ?>, 123.92, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Angapoio2));  ?>,  157.9, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($descontinuidade2)); ?>, 186.88, y+2);
        y +=8;
    <?php endif; ?>

    <?php if (is_filled($dlc3) || is_filled($tipo_dobramento3) || is_filled($largcp3) || is_filled($compcp3) || is_filled($altcp3) || is_filled($diamecut3) || is_filled($distapoio3) || is_filled($Angapoio3) || is_filled($descontinuidade3)): ?>
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($dlc3)); ?>, 13, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($tipo_dobramento3)); ?>, 31.96 , y+2);
        drawCenteredText(doc, 
            <?php echo json_encode(htmlspecialchars($largcp3)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($compcp3)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($altcp3)); ?>,64.96,y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($diamecut3));  ?>,  93.94, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($distapoio3)); ?>, 123.92, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Angapoio3));  ?>,  157.9, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($descontinuidade3)); ?>, 186.88, y+2,);
        y +=8;
    <?php endif; ?>

    <?php if (is_filled($dlc4) || is_filled($tipo_dobramento4) || is_filled($largcp4) || is_filled($compcp4) || is_filled($altcp4) || is_filled($diamecut4) || is_filled($distapoio4) || is_filled($Angapoio4) || is_filled($descontinuidade4)): ?>
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($dlc4)); ?>, 13, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($tipo_dobramento4)); ?>, 31.96 , y+2);
        drawCenteredText(doc, 
            <?php echo json_encode(htmlspecialchars($largcp4)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($compcp4)); ?> + ' x ' +
            <?php echo json_encode(htmlspecialchars($altcp4)); ?>,64.96,y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($diamecut4));  ?>,  93.94, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($distapoio4)); ?>, 123.92, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($Angapoio4));  ?>,  157.9, y+2);
        drawCenteredText(doc, <?php echo json_encode(htmlspecialchars($descontinuidade4)); ?>, 186.88, y+2);
        y +=8;
    <?php endif; ?>
ypagina += 15;
yLinha = y;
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
doc.rect(9, ypagina-1 - tamanhoQuadradinho /  2, tamanhoQuadradinho, tamanhoQuadradinho, 'F');
addNTextWithLineBreak('<?php echo $text4 ?>',118, ypagina, maxWidth);
addTextWithLineBreakLimited('<?php echo $text3 ?>', 9, ypagina,110,4);
addNTextWithLineBreak('<?php echo $text5 ?>', 9, ypagina, maxWidth);
addTextWithLineBreak1('<?php echo $text6 ?>',118, ypagina,maxWidth);
doc.rect(9, ypagina-1 - tamanhoQuadradinho /  2, tamanhoQuadradinho, tamanhoQuadradinho, 'F');
addNTextWithLineBreak('<?php echo $text7 ?>', 9, ypagina, maxWidth);
addTextWithLineBreak1('<?php echo $text8 ?>',118, ypagina, maxWidth);
addNTextWithLineBreak('<?php echo $text12 ?>',  9,  ypagina, maxWidth);
addTextWithLineBreak1('<?php echo $text10 ?>',118, ypagina, maxWidth);
doc.rect(9, ypagina-1 - tamanhoQuadradinho /  2, tamanhoQuadradinho, tamanhoQuadradinho, 'F');
addTextWithLineBreak1('<?php echo $text13 ?>',9, ypagina, maxWidth);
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