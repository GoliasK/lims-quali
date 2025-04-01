<!-- esse php é voltado para gerar o pdf, de preferencia que ele funcione como uma coisa necessária para o php, pois ele é um php, e não um html.
já que considerando que esse site está funcionando, e ainda recebendo variavel de php mesmo assim 
em analize: 0
-->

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
    // Query SQL com Prepared Statements
// Ativa relatórios de erro para depuração
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Query SQL para obter os valores máximos de revisão e sequência
    $sql_revisao = "SELECT COALESCE(MAX(revisao), 0) AS max_revisao, 
                           COALESCE(MAX(sequencia), 0) AS max_sequencia, 
                           analise_metalografica 
                    FROM analise_metalografica 
                    WHERE id = ?";

    $stmt = $conn->prepare($sql_revisao);
    $stmt->bind_param("i", $ordem_servico);
    $stmt->execute();
    $result_revisao = $stmt->get_result();

    if ($row = $result_revisao->fetch_assoc()) {
        // Garantir que os valores nunca sejam NULL
        $max_revisao = (int) $row['max_revisao'];
        $max_sequencia = (int) $row['max_sequencia'];

        // Incrementar sequência corretamente
        $sequencia = $max_sequencia + 1;

        // Definir revisão corretamente
        $revisao =  $max_revisao + 1;

        // Captura o valor da análise metalográfica, se existir
        $analise_metalografica = $row['analise_metalografica'] ?? null;

        // Exibe os valores para depuração
        echo "Nova Revisão: $revisao, Nova Sequência: $sequencia <br>";
    } else {
        throw new Exception("Nenhum dado encontrado para o ID fornecido.");
    }
} catch (Exception $e) {
    error_log("Erro na consulta SQL: " . $e->getMessage());
    die("Ocorreu um erro ao processar a solicitação. Tente novamente mais tarde.");
}


if (!file_exists('image-app/uploads/')) {
    mkdir('image-app/uploads/', 0777, true);
    echo "The uploads directory was created.";
} else {
    echo "The uploads directory already exists.";
}
if (is_writable('image-app/uploads/') === false) {
    echo "The uploads directory is not writable.";
} else {
    echo "The uploads directory is writable.";
}

$ano = date("y");
$cliente_id = str_pad($_SESSION['cliente_id'], 4, "0", STR_PAD_LEFT);
$os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT);
$cod_teste = "02";
function substituir_php_por_hifen($string) {
    return empty($string) ? '-' : $string;
}
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";
$matrix           = $_POST['matrix'];
$particularidades = $_POST['particularidades'];
$caracteristicas  = $_POST['caracteristicas'];
$reagente_químico = $_POST['reagente_químico'];
$conclusao   = $_POST['conclusao'];
$responsavel  = $_POST['responsavel'];
$comentarios = $_POST['comentarios'];
$procediment = $_POST['procediment'];
$prioridade1 = $_POST['prioridade1'];
$prioridade2 = $_POST['prioridade2'];
$prioridade3 = $_POST['prioridade3'];
$prioridade4 = $_POST['prioridade4'];
$endereco    = $_POST['endereco'];
echo $num_relatorio . '<br>';
echo "conclusao: "             . $conclusao             . "<br>";
echo "comentarios: "           . $comentarios           . "<br>";
echo "procedimento: "          . $procediment           . "<br>";
echo "analise_metalografica: " . $analise_metalografica . "<br>";
echo "Codigo"                  . $cliente_id            . "<br>";
$estadoSql =1;
$procediment_ = '';
$prioridade_1 = '';
$prioridade_2 = '';
$prioridade_3 = '';
$prioridade_4 = '';
switch ($procediment) {
  case 1:
      $procediment_ = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.";
      break;
  case 2:
      $procediment_ = "ASTM E 3 e ASTM E 112.";
      break;
  case 3:
      $procediment_ = "3";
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
        $prioridade_1 = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.";
        break;
    case 2:
        $prioridade_1 = "ASTM E 3 e ASTM E 112.";
        break;
    case 3:
        $prioridade_1 = "3";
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
        $prioridade_2 = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.";
        break;
    case 2:
        $prioridade_2 = "ASTM E 3 e ASTM E 112.";
        break;
    case 3:
        $prioridade_2 = "3";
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
        $prioridade_3 = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.";
        break;
    case 2:
        $prioridade_3 = "ASTM E 3 e ASTM E 112.";
        break;
    case 3:
        $prioridade_3 = "3";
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
        $prioridade_4 = "Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.";
        break;
    case 2:
        $prioridade_4 = "ASTM E 3 e ASTM E 112.";
        break;
    case 3:
        $prioridade_4 = "3";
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
  if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recuperar a imagem antiga
    $image_path = isset($_POST['image']) ? $_POST['image'] : '';

    // Diretório de upload
    $uploadDir = 'image-app/uploads/';
    
    // Certifique-se de que o diretório de upload existe e é gravável
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    if (isset($_FILES['imagemNova']) && $_FILES['imagemNova']['error'] == 0) {
        // Nova imagem enviada
        $fileTmpPath = $_FILES['imagemNova']['tmp_name'];
        $fileName = $_FILES['imagemNova']['name'];
        $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFileName = $num_relatorio . '.' . $fileExtension;
        $newFilePath = $uploadDir . $newFileName;
        $destPath = $uploadDir . $newFileName;

        // Mover o arquivo carregado para o diretório de destino
        if (move_uploaded_file($fileTmpPath, $destPath)) {
            $image_path = $destPath;
        } else {
            echo "Houve um erro ao mover o arquivo para o diretório de upload.";
        }
    }

    // Agora você pode usar $image_path, que contém o caminho da nova imagem ou da imagem anterior, conforme o caso
    echo "O caminho da imagem a ser usada é: " . $image_path;
} else {
    echo "Nenhum arquivo foi enviado.";
}
$image_date = base64_encode(file_get_contents($image_path));
$matrix           = $_POST['matrix'];
$observacao       = $_POST['observacao'];
$particularidades = $_POST['particularidades'];
$caracteristicas  = $_POST['caracteristicas'];
$reagente_químico = $_POST['reagente_químico'];


 
$sql_insert = "INSERT INTO analise_metalografica  (sequencia,    responsavel,      COD,    image_path,    observacao,    conclusao,    comentarios,    estadoSql,    versao,    id,    analise_metalografica,    particularidades,    caracteristicas,    matrix,    revisao,    id_cod,        num_relatorio,     reagente_químico,   procediment,    prioridade1,    prioridade2,    prioridade3,     endereco,   procediment_,    prioridade_1,    prioridade_2,    prioridade_3,    prioridade_4)
                                         VALUES ('$sequencia', '$responsavel',   '$COD', '$image_path', '$observacao', '$conclusao', '$comentarios', '$estadoSql', '$versao', '$id', '$analise_metalografica', '$particularidades', '$caracteristicas', '$matrix', '$revisao', '$cliente_id', '$num_relatorio',  '$reagente_químico','$procediment', '$prioridade1', '$prioridade2', '$prioridade3',  '$endereco','$procediment_', '$prioridade_1', '$prioridade_2', '$prioridade_3', '$prioridade_4')";

if ($conn->query($sql_insert) === TRUE) {
echo "Dados inseridos com sucesso!";
} else {
echo "Erro ao inserir dados: " . $conn->error;
}

$conn->close();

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
            maquina_de_ensaio_universal_analise_metalografica,
            modelo_maquina_de_ensaio,
            certificado_de_calibracao_maquina_de_ensaio,
            paquimetro_universal,
            certificado_de_calibracao_paquimetro_universal,
            maquina_auxiliar,
            termohigrometro,
            certificado_de_calibracao_termohigrometro
        FROM analise_metalografica
        
        ORDER BY CODM DESC
        LIMIT 1";


$result = $ronn->query($sql);

if ($result && $result->num_rows > 0) {
    // Se encontrou, armazena os dados do registro
    $row = $result->fetch_assoc();

    $codm                                     = $row['CODM'];
    $versao_maquina                           = $row['versao_maquina'];
    $maquina_de_ensaio_universal              = $row['maquina_de_ensaio_universal_analise_metalografica'];
    $modelo_maquina_de_ensaio                 = $row['modelo_maquina_de_ensaio'];
    $certificado_de_calibracao_maquina_de_ensaio           = $row['certificado_de_calibracao_maquina_de_ensaio'];
    $paquimetro_universal                     = $row['paquimetro_universal'];
    $certificado_de_calibracao_paquimetro_universal        = $row['certificado_de_calibracao_paquimetro_universal'];
    $maquina_auxiliar                         = $row['maquina_auxiliar'];
    $termohigrometro                          = $row['termohigrometro'];
    $certificado_de_calibracao_termohigrometro   = $row['certificado_de_calibracao_termohigrometro'];
} else {
    // Caso não encontre o registro, define variáveis vazias ou exibe uma mensagem
    $codm = $versao_maquina = $maquina_de_ensaio_universal = $modelo_maquina_de_ensaio =
    $certificado_de_calibracao_maquina_de_ensaio = $paquimetro_universal =
    $certificado_de_calibracao_paquimetro_universal = $termohigrometro =
    $certificado_calibracao_termohigrometro = $maquina_auxiliar = "";
    $certificado_de_calibracao_termohigrometro = "";
    echo "<p>Registro não encontrado.</p>";
}


$cert1 ='Modelo: '.$modelo_maquina_de_ensaio;
$cert3 =$certificado_de_calibracao_maquina_de_ensaio;
$cert5 =$certificado_de_calibracao_paquimetro_universal;
$cert6 =$certificado_de_calibracao_termohigrometro;

$text1 = 'Equipamentos utilizados na realização dos ensaios';
$text2 ='Condições ambientais dos ensaios';
$text3 ='  '. $maquina_de_ensaio_universal . $cert1;
$text4 ='Temperatura de realização do ensaio/análise';
$text5 ='Certificado Calibração n°:       ' . $cert3;
$text6 ='Condições Ambientais';
$text7 ='   ' . $paquimetro_universal;
$text8 ='Temperatura          22°C';
$text9 ='Certificado Calibração n°:       ' . $cert5;
$text10 ='Umidade		50%';
$text11 ='   ' . $termohigrometro;
$text12 ='Certificado Calibração n°:       ' . $cert6;
$text13 ='   ' . $maquina_auxiliar;
$ronn->close();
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
addTextWithLineBreakAndStyleLimited('Amostra: ' +<?php echo json_encode(htmlspecialchars($_SESSION['amostra'])); ?>, 10, ypagina, 180, 2);
addTextWithLineBreakAndStyleLimited('Material: ' + <?php echo json_encode(htmlspecialchars($_SESSION['material'])); ?>, 10, ypagina, maxWidth, 1);
addTextWithLineBreakAndStyleLimited('Fornecedor: '+ <?php echo json_encode(htmlspecialchars($_SESSION['fornecedor'])); ?>, 10, ypagina, maxWidth, 1);
addTextWithLineBreakAndStyleLimited('Ensaio(s) / Análise(s) Solicitado(s): '+ '  Análise Metalográfica', 10, ypagina, maxWidth, 1);
if (ypagina < 70) {
    ypagina = 70;
}
doc.setFontSize(12); 
doc.setFontStyle('bold');
ypagina += 5;
addTextWithLineBreak('RESULTADO OBTIDOS', 80, ypagina, maxWidth);		
doc.setFontSize(9);
ytabela = 130;
ypagina -= 1;
doc.setFillColor(192, 192, 192); // Cinza
doc.rect(9, ypagina, 191, 5.5, 'F');
doc.line(9, ypagina, 200, ypagina); // Linha superior
ypag = (ypagina+4);
addTextWithLineBreakAndStyleLimited('Reagente Químico: ' + <?php echo json_encode(htmlspecialchars($reagente_químico)); ?>, 145, ypag, maxWidth, 1);
yTcima = ypagina;
ypagina -= 1;
ypagina +=2;
doc.line(9, ypagina, 200, ypagina); // Linha inferior
ypagina += 1;
doc.addImage('<?php echo $image_date;?>', 'JPEG', 55, ypagina, 90, 75);
yTbaixo =ypagina +76;
doc.line(9, yTbaixo, 200, yTbaixo); // Linha inferior
ypagina = yTbaixo-5.4;
ypagina +=3.5; 
ypagina += 6;
doc.setFontSize(9);
doc.setFontStyle('normal');
addTextWithLineBreakAndStyleLimited('Matriz: '+ <?php echo json_encode(htmlspecialchars($matrix)); ?>, 10, ypagina, maxWidth, 1);
addTextWithLineBreakAndStyleLimited('Particularidades: ' + <?php echo json_encode(htmlspecialchars($particularidades)); ?>, 10, ypagina, maxWidth, 1);
addTextWithLineBreakAndStyleLimited('Características: ' + <?php echo json_encode(htmlspecialchars($caracteristicas)); ?>, 10, ypagina, maxWidth, 1);
addTextWithLineBreakAndStyleLimited('Observação: ' + <?php echo json_encode(htmlspecialchars($observacao)); ?>, 10, ypagina, maxWidth, 1);
if(ypagina<140){
    ypagina = 140;
}
doc.line(9, ypagina, 200, ypagina); // Linha superior
ypagina += 4;
ypag = ypagina + 2; 
doc.setFontSize(12); 
doc.setFontStyle('bold');
var conclu = 'CONCLUSÃO / OBSERVAÇÃO	'
doc.text(conclu,70, ypag);
doc.setFontSize(9);
ypagina += 6;
doc.line(9, ypagina, 200, ypagina); // Linha inferior
ypagina += 4;
addTextWithLineBreakAndStyleLimited('Conclusão:<?php echo $conclusao ?>', 9,ypagina, maxWidth,2);
addTextWithLineBreakAndStyleLimited('Comentarios:<?php echo $comentarios ?>',9,ypagina, maxWidth, 2);
if(ypagina+6 < 179){
    ypagina = 179;
}
const tamanhoQuadradinho = 1;
ypagina +=3;
doc.setFontSize(9);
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
addTextWithLineBreak1('<?php echo $text13 ?>',9, ypagina, maxWidth);
doc.rect(9, ypagina-1 - tamanhoQuadradinho / 2, tamanhoQuadradinho, tamanhoQuadradinho, 'F');
addTextWithLineBreak1('<?php echo $text11 ?>',9,  ypagina, maxWidth);
addTextWithLineBreak1('<?php echo $text12 ?>',9,  ypagina, maxWidth);
if(ypagina+6<220){
    ypagina=220;
}
ypagina +=1.5;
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