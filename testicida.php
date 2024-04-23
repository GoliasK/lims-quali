<!-- esse php é voltado para gerar o pdf, de preferencia que ele funcione como uma coisa necessária para o php, pois ele é um php, e não um html.
já que considerando que esse site está funcionando, e ainda recebendo variavel de php mesmo assim  -->

<?php
session_start();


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

// Incremento da revisão
$sql_revisao = "SELECT MAX(revisao) AS max_revisao FROM ensaio_tracao";
$result_revisao = $conn->query($sql_revisao);
$max_revisao = $result_revisao->fetch_assoc()['max_revisao'];
$revisao = $max_revisao + 1;


// ta faltando id, ensaio_tracao, revisao e arrumar a
// Variáveis do PHP
$ano = date("y");
$cod_cliente = str_pad($_SESSION['COD_CLIENTE'], 4, "0", STR_PAD_LEFT);
$os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT);
$cod_teste = "01";

// Número de relatório
$num_relatorio = "$ano.$cod_cliente.$os.0$cod_teste.R0$revisao";
echo $num_relatorio . '<br>';
$Limite_Resistencia = $_POST['Limite_Resistencia'];
$Limite_Escoamento = $_POST['Limite_Escoamento'];
$Alongamento = $_POST['Alongamento'];
$Reducao_Area = $_POST['Reducao_Area'];
$conclusao = $_POST['conclusao'];
$comentarios = $_POST['comentarios'];
$procediment = $_POST['procediment'];
$prioridade = $_POST['prioridade'];
echo "Limite_Resistencia: " . $Limite_Resistencia . "<br>";
echo "Limite_Escoamento: " . $Limite_Escoamento . "<br>";
echo "Alongamento: " . $Alongamento . "<br>";
echo "Reducao_Area: " . $Reducao_Area . "<br>";



$stmtr = $conn->prepare("SELECT revisao, COD, estadoSql,  id, ensaio_tracao, revisao e  versao FROM ensaio_tracao WHERE versao = ? AND versao = (SELECT MAX(versao) FROM ensaio_tracao WHERE versao = ?)");
$stmtr->bind_param("ss", $_SESSION['versao'], $_SESSION['versao']);

$stmtr->execute();
$stmtr->bind_result($revisao, $COD, $estadoSql, $id, $ensaio_tracao, $versao);
$stmtr->fetch(); // Recupera os resultados

$_SESSION['estadoSql'] = $estadoSql;
$_SESSION['COD'] = $COD;
$_SESSION['revisao'] = $revisao;

echo 'estado: ' . $_SESSION['estadoSql'] . '<br>';
echo 'COD: ' . $_SESSION['COD'] . '<br>';
echo 'revisao: ' . $_SESSION['revisao'] . '<br>';
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "relatorios";

try {
  // Estabelecendo a conexão PDO
  $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  
  // Definindo o modo de erro do PDO como exceção
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Definindo o modo de erro do PDO como exceção
// SQL para inserir os dados
$sql_insert = "INSERT INTO ensaio_tracao (estadoSql, COD, COD_CLIENTE, versao, revisao, num_relatorio, Limite_Resistencia, Limite_Escoamento, Alongamento, Reducao_Area, conclusao, comentarios, procediment, prioridade,  id, ensaio_tracao, revisao) 
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";


// Preparando a declaração SQL
$stmt = $pdo->prepare($sql_insert);

$versao = isset($versao) ? ($versao + 0.01) : ($versao + 0.01);
$_SESSION['versao'] = $versao;
echo $_SESSION['versao'];
$estadoSql = 2;// editado.
$_SESSION['estadoSql'] = $estadoSql;


// Ligando os parâmetros
$stmt->bindParam(1, $_SESSION['estadoSql']);
$stmt->bindParam(2, $_SESSION['COD']);
$stmt->bindParam(3, $_SESSION['COD_CLIENTE']);
$stmt->bindParam(4, $_SESSION['versao']);
$stmt->bindParam(5, $_SESSION['revisao']);
$stmt->bindParam(6, $num_relatorio);
$stmt->bindParam(7, $Limite_Resistencia);
$stmt->bindParam(8, $Limite_Escoamento);
$stmt->bindParam(9, $Alongamento);
$stmt->bindParam(10, $Reducao_Area);
$stmt->bindParam(11, $conclusao);
$stmt->bindParam(12, $comentarios);
$stmt->bindParam(13, $procediment);
$stmt->bindParam(14, $prioridade);
$stmt->bindParam(15, $id);
$stmt->bindParam(16, $ensaio_tracao);
$stmt->bindParam(17, $revisao);

// Executando a declaração preparada
$stmt->execute();

// Verificando se a inserção foi bem-sucedida
if ($stmt->rowCount() > 0) {
    echo "Inserção bem-sucedida!";
} else {
    echo "Erro na inserção.";
}

} catch (PDOException $e) {
  // Em caso de erro na conexão, exiba uma mensagem de erro
  echo "Erro na conexão: " . $e->getMessage();
}






// // Preparar a declaração
// $stmt_insert = $conn->prepare($sql_insert);

// if ($stmt_insert === false) {
//     die("Erro ao preparar a declaração: " . $conn->error);
// }

// // Use $_SESSION em vez de $SESSION
// if ($stmt_insert->bind_param("issiiiiiisssss", $_SESSION['estadoSql'], $_SESSION['COD'], $_SESSION['COD_CLIENTE'], $_SESSION['versao'], $_SESSION['revisao'], $_SESSION['num_relatorio'], $Limite_Resistencia, $Limite_Escoamento,  $Alongamento,  $Reducao_Area,  $conclusao,  $comentarios,  $procediment, $prioridade) &&
//     $stmt_insert->execute()) {
//     echo "Dados inseridos com sucesso!";
// } else {
//     echo "Erro ao inserir dados: " . $stmt_insert->error;
// }










switch ($prioridade) {
  case 1:
      $prioridade = "ASTM E751";
      break;
  case 2:
      $prioridade = "estado-pendente";
      break;
  case 3:
      $prioridade = "estado-finalizada";
      break;
  default:
      echo " prioridade não definida";
      break;
}
switch ($procediment) {
  case 1:
      $procediment = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
      break;
  case 2:
      $procediment = "estado-pendente";
      break;
  case 3:
      $procediment = "estado-finalizada";
      break;
  default:
      echo " procediment não definida";
      break;
}

$stmtr->close(); // Fechar o cursor para evitar "Commands out of sync"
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
    // função para converter imagem para base64
    function converterImagem(){
      var receberArquivo = document.getElementById("imagem_usuario").files;

      if (receberArquivo.length > 0) {
        var carregarImagem = receberArquivo[0];
        var lerArquivo = new FileReader();

        lerArquivo.onloadend = function(arquivoCarregado){
          var imagemBase64 = arquivoCarregado.target.result;

          var novaImagem = document.createElement('img');
          novaImagem.src = imagemBase64;
          document.getElementById("apresentar-imagem").innerHTML = novaImagem.outerHTML;

          var doc = new jsPDF();
          // Texto do cabeçalho
          doc.setFontSize(9);  // Definindo o tamanho da fonte
          var cabecalhoTexto = 'Laboratório de Análise e Ensaios de Materiais e Inspeções\nQualyService Soluções em Soldagem Teste e Controle Ltda - ME.\nRua: Barão do Rio Branco, 2.175 Centro CEP 14160-570 Sertãozinho-SP\nFone (16) 3041-2819 e-mail: comercial@qualyservice.ind.br\n Número de Relatório: <?php echo $num_relatorio; ?>';
          // Adicionar cabeçalho
          doc.text(cabecalhoTexto, 69, 12);
          doc.setFontSize(12);  // Definindo o tamanho da fonte
          var texto = 'Solicitante: <?php echo htmlspecialchars($_SESSION['cliente'] ); ?>';
          doc.text(texto, 10,34);
          var Endereço = 'Endereço: ';
          doc.text(Endereço, 10, 40);
          var Identificação_Fornecida_Pelo_Solicitante = 'Identificação Fornecida Pelo Solicitante';
          doc.text(Identificação_Fornecida_Pelo_Solicitante, 10, 46);
          var Amostra = 'Amostra: <?php echo htmlspecialchars( $_SESSION['amostra']  ); ?>';
          doc.text(Amostra, 10, 52);
          var Material = 'Material: <?php echo htmlspecialchars( $_SESSION['material']  ); ?>';
          doc.text(Material, 10, 58);
          var Fornecedor = 'Fornecedor: ';
          doc.text(Fornecedor, 10, 64);
          var ensaio = 'Ensaio(s) / Análise(s) Solicitado(s): Ensaio de Tração';
          doc.text(ensaio, 10, 70);
          doc.setFontSize(15); 
          var Resultado = 'Resultados obtidos '	;		 
          doc.text(Resultado,80, 87);	
          doc.setFontSize(10); 
          var propriedade = 'Propiedades Mecanicas	   Limite de Resistência    Limite de Escoamento    Alongamento    Redução de Área 	'												
          doc.text(propriedade,17, 96);
          var propriedade2 = '     (MPa)                              (MPa)                        (%)                       (%)		'	
          doc.text(propriedade2,72, 102);
          var especificacao = 'Especificado ';
          doc.text(especificacao,10, 115);

// Adiciona linhas horizontais
doc.line(9, 92, 200, 92); // Linha superior
doc.line(9, 103, 200, 103); // Linha meio cima
doc.line(60, 113, 200, 113); // Linha meio cima
doc.line(9, 122, 200, 122); // Linha inferior
doc.line(9, 130, 200, 130); // Linha inferior

// Adiciona linhas verticais
doc.line(9, 92, 9, 130); // Linha esquerda
doc.line(60, 92, 60, 130); // Primeira linha vertical
doc.line(100, 92, 100, 130); // Segunda linha vertical
doc.line(140, 92, 140, 130); // Terceira linha vertical
doc.line(165, 92, 165, 130); // Quarta linha vertical
doc.line(200, 92, 200, 130); // Linha direita

var x = 40;
var y = 108;

// Adiciona o cabeçalho da tabela
doc.setFontSize(10);

// Adiciona os valores mínimos
doc.text("Min.", 45, 108);
doc.text((<?php echo $_SESSION['Limite_Resistencia_min'] ?>).toString(), x+40, 108);
doc.text((<?php echo $_SESSION['Limite_Escoamento_min'] ?>).toString(), x + 78, y);
doc.text((<?php echo $_SESSION['Alongamento_min'] ?>).toString(), x + 110, y);
doc.text((<?php echo $_SESSION['Reducao_Area_min'] ?>).toString(), x + 138, y); 

// Adiciona os valores máximos
y += 10; // Ajusta a posição vertical para a próxima linha
doc.text("Max.", 45, y);
doc.text((<?php echo $_SESSION['Limite_Resistencia_max'] ?>).toString(), x + 40, y);
doc.text((<?php echo $_SESSION['Limite_Escoamento_max'] ?>).toString(),x + 78, y);
doc.text((<?php echo $_SESSION['Alongamento_max'] ?>).toString(),x + 110, y);
doc.text((<?php echo $_SESSION['Reducao_Area_max'] ?>).toString(), x + 138, y);

y += 10; // Ajusta a posição vertical para a próxima linha
doc.text("Obtido.", 25, y);
doc.text((<?php echo $Limite_Resistencia?>).toString(), x + 40, y);
doc.text((<?php echo $Limite_Escoamento?>).toString(),x + 78, y);
doc.text((<?php echo $Alongamento?>).toString(),x + 110, y);
doc.text((<?php echo $Reducao_Area?>).toString(), x + 138, y);

doc.setFontSize(15); 
var conclu = 'CONCLUSÃO / OBSERVAÇÃO	'
doc.text(conclu,70, 140);
doc.setFontSize(10);
// Texto de conclusão
var conclusao = 'Conclusão: <?php echo $conclusao ?>';

// Largura máxima permitida para o texto
var maxWidth = 180; // Ajuste conforme necessário

// Divide o texto em várias linhas
var lines = doc.splitTextToSize(conclusao, maxWidth);

// Define a posição inicial para o texto de conclusão
var xConclusao = 9;
var yConclusao = 150;

// Adiciona o texto de conclusão linha por linha
for (var i = 0; i < lines.length; i++) {
    doc.text(lines[i], xConclusao, yConclusao);
    yConclusao += 5; // Ajuste conforme necessário para o espaçamento entre as linhas
}

var comentarios = 'Comentarios: <?php echo $comentarios ?>';

// Largura máxima permitida para o texto
var maxWidth = 180; // Ajuste conforme necessário

// Divide o texto em várias linhas
var lines = doc.splitTextToSize(comentarios, maxWidth);

// Define a posição inicial para o texto de conclusão
var xcomentarios = 9;
var ycomentarios = 162;

// Adiciona o texto de conclusão linha por linha
for (var i = 0; i < lines.length; i++) {
    doc.text(lines[i], xcomentarios, ycomentarios);
    ycomentarios += 5; // Ajuste conforme necessário para o espaçamento entre as linhas
}

// Posteriormente preciso adptar essa parte, pra poder alterar e colocar nas variaveis 
var equip ='Equipamentos utilizados na realização dos ensaios'; // titulo de equipamento
doc.text(equip,9, 179);
var cond = 'Condições ambientais dos ensaios'; // titulo de equipamento meta
doc.text(cond,118, 179);
var maqui = '§ Máquina de Ensaio Universal EQ-QS: 006 Modelo: UPB-20 ';// 1° linha
doc.text(maqui,9, 185);
var temp = 'Temperatura de realização do ensaio/análise';// metade 1° linha
doc.text(temp,118, 185);
var certificado ='Certificado Calibração n° ';// 2° linha
doc.text(certificado,9, 191);
var condicao = 'Condições Ambientais';//metade 2° linha 
doc.text(condicao,118, 191);
var paqui ='§ Paquímetro Universal: EQ-QS: 008 '//3° linhas 
doc.text(paqui,9, 197);
var tempo = 'Temperatura          22°C';//metade 3° linhas
doc.text(tempo,118, 197);
var cert = 'Certificado Calibração n°	35929.';//4° linhas
doc.text(cert,9, 203);
var umid = 'Umidade		50%';
doc.text(umid,118, 203);
var term = '§ Termohigrômetro EQ-QS: 012';
doc.text(term,9, 209);
var cert ='Certificado Calibração n°	 C/0535/19';
doc.text(cert,9, 215);

//-----------------
doc.setFontSize(11);
var proc ='Procedimentos / Métodos:';
doc.text(proc,9, 225);
doc.setFontSize(10);

var procediment = ' <?php echo $procediment ?>';

// Largura máxima permitida para o texto
var maxWidth = 180; // Ajuste conforme necessário

// Divide o texto em várias linhas
var lines = doc.splitTextToSize(procediment, maxWidth);

// Define a posição inicial para o texto de conclusão
var xprocediment = 9;
var yprocediment = 230;

// Adiciona o texto de conclusão linha por linha
for (var i = 0; i < lines.length; i++) {
    doc.text(lines[i], xprocediment, yprocediment);
    yprocediment += 5; // Ajuste conforme necessário para o espaçamento entre as linhas
}

//-----------------
doc.setFontSize(11);
var norma = 'Normas de referêcias ';
doc.text(norma,9, 242);
doc.setFontSize(10);
var prioridade = ' <?php echo $prioridade ?>';

// Largura máxima permitida para o texto
var maxWidth = 180; // Ajuste conforme necessário

// Divide o texto em várias linhas
var lines = doc.splitTextToSize(prioridade, maxWidth);

// Define a posição inicial para o texto de conclusão
var xprioridade = 9;
var yprioridade = 248;

// Adiciona o texto de conclusão linha por linha
for (var i = 0; i < lines.length; i++) {
    doc.text(lines[i], xprioridade, yprioridade);
    yprioridade += 5; // Ajuste conforme necessário para o espaçamento entre as linhas
}

//Datas finalização
doc.setFontSize(11);
var dataR = 'Data de Recepção';
doc.text(dataR,9, 270);
var dataC = 'Data de Conclusão';
doc.text(dataC,60, 270);
var resp = 'Responsáveis Técnicos';
doc.text(resp,130, 270);
//variaveis para datas
doc.setFontSize(10);

// Obter a data de hoje
var hoje = new Date();
// Extrair o dia, mês e ano
var dia = hoje.getDate();
var mes = hoje.getMonth() + 1; // Adiciona 1 porque os meses são indexados de 0 a 11
var ano = hoje.getFullYear();

// Formatar a data no formato "dd/mm/aaaa"
var dataFormatada = (dia < 10 ? '0' : '') + dia + '/' + (mes < 10 ? '0' : '') + mes + '/' + ano;

// Exibir a data formatada
console.log(dataFormatada); // Por exemplo, "18/04/2024"
doc.text(dataFormatada,67,276);
var dataRe ='<?php echo $_SESSION['data_entrada']; ?>'
// Supondo que dataRe seja a string '2024-04-12'
var dataReFormatada = dataRe.split('-').reverse().join('/');
doc.text(dataReFormatada, 14, 276);

// tecnicos responsaveis
var tecnicos = '   Leonardo Martins T.\nTécnico de Laboratório ';
doc.text(tecnicos,110, 276);
var assinatura = '   Johnny A. Pereira\n Técnico Responsável\n CREA SP 5063009411'	;
doc.text(assinatura,150, 276);	
doc.setFontSize(8);
var finali = 'Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita da QualyService.';
doc.text(finali,22,290);
var form = 'Formulário n° QS-LAB-002 Rev.: 0<?php echo $revisoes ?>;';
doc.text(form,150,296);
				
          // Adicionar imagens  
          var imagem_logo = document.getElementById('imagem_logo');
          var imagem_QRcode = document.getElementById('imagem_QRcode');
          doc.addImage(imagem_logo, 'JPEG', 10, 10, 54, 18);
          doc.addImage(imagem_QRcode, 'JPEG', 180, 8, 18, 18);

          // É aqui que finaliza o arquivo 
          doc.save('a4.pdf');
        }

        lerArquivo.readAsDataURL(carregarImagem);  
      }
    }
  </script>





<!-- 
  Primeira tentativa de cabeçalho 
<script>
function cabecalho(){
      var receberArquivo = document.getElementById("image").files;

      if (receberArquivo.length > 0) {
        var carregarImagem = receberArquivo[0];
        var lerArquivo = new FileReader();

        lerArquivo.onloadend = function(arquivoCarregado){
          var imagemBase64 = arquivoCarregado.target.result;

          var novaImagem = document.createElement('img');
          novaImagem.src = imagemBase64;
          document.getElementById("apresentar-imagem").innerHTML = novaImagem.outerHTML;

          var doc = new jsPDF();
          // Texto do cabeçalho
          doc.setFontSize(9);  // Definindo o tamanho da fonte
          var cabecalhoTexto = 'Laboratório de Análise e Ensaios de Materiais e Inspeções\nQualyService Soluções em Soldagem Teste e Controle Ltda - ME.\nRua: Barão do Rio Branco, 2.175 Centro CEP 14160-570 Sertãozinho-SP\nFone (16) 3041-2819 e-mail: comercial@qualyservice.ind.br\nNúmero de Relatório: <?php echo $num_relatorio; ?>';
          // Adicionar cabeçalho
          doc.text(cabecalhoTexto, 69, 12);
          doc.setFontSize(7);  // Definindo o tamanho da fonte

          // Adicionar imagens
          var imagem_logo = document.getElementById('imagem_logo');
          var imagem_QRcode = document.getElementById('imagem_QRcode');
          doc.addImage(imagem_logo, 'JPEG', 10, 10, 54, 18);
          doc.addImage(imagem_QRcode, 'JPEG', 180, 8, 18, 18);

          // É aqui que finaliza o arquivo 
          doc.save('a4.pdf');
        }

        lerArquivo.readAsDataURL(carregarImagem);  
      }
    }
    </script> -->
</body>
</html>