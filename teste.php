<html lang="pt-br">
    <meta charset="UTF-8">
<head>
    <title>Gerar Imagem Base64</title>
</head>

<body>
    <h1>Gerar PDF da imagem enviada no formulário</h1>

    <!-- Criar o campo para usuario selecionar a imagem -->
    <input type="file" id="imagem-usuario" onchange="converterImagem();" />

    <!-- Receber e apresentar a imagem para o usuario apos converte para Base64 -->
    <div id="apresentar-imagem"></div>






  <div id="conteudo">
     <!-- ok eu consegui fazer o qrcode aparecer junto com a imagem da Empresa
    bem com isso agora o cabeçalho ta quase pronto, só falta o N° de Relatório aparecer  -->
    <img src="http://localhost/img/logo.png" alt="Logo da Empresa" id="imagem_logo" style="display:none;">
    <img src="http://localhost/img/QRcode.jpg" alt="QRcode" id="imagem_QRcode" style="display:none;">


     <!-- numero do relatório : 24(ano) . 0000(COD_CLIENT) . 0000(O.S) . 000(cod.teste) . R00 (revisão) -->

    <h1>Gerar PDF</h1>
  



  <div id="apresentar-imagem"></div>




<!--     <div id="conteudo"> -->
    <?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$database = "cadastro";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$database_relatorios = "relatorios";
$ronn = new mysqli($servername, $username, $password, $database_relatorios);

if ($ronn->connect_error) {
    die("Falha na conexão com o banco de dados 'relatorios': " . $ronn->connect_error);
}

$database_material = "material";
$port = 3306;
$monn = new mysqli($servername, $username, $password, $database_material, $port);

if ($monn->connect_error) {
    die("Falha na conexão com o banco de dados 'material': " . $monn->connect_error);
}

$stmtm = $monn->prepare("SELECT Limite_Resistencia_min, Limite_Escoamento_min, Alongamento_min, Reducao_Area_min, Limite_Resistencia_max, Limite_Escoamento_max, Alongamento_max, Reducao_Area_max FROM especificacao WHERE amostra = ?");
$stmtm->bind_param("s", $_SESSION['material']);
$stmtm->execute();
$stmtm->bind_result($Limite_Resistencia_min, $Limite_Escoamento_min, $Alongamento_min, $Reducao_Area_min, $Limite_Resistencia_max, $Limite_Escoamento_max, $Alongamento_max, $Reducao_Area_max);

if ($stmtm->fetch()) {
    $_SESSION['Limite_Resistencia_min'] = $Limite_Resistencia_min;
    $_SESSION['Limite_Escoamento_min'] = $Limite_Escoamento_min;
    $_SESSION['Alongamento_min'] = $Alongamento_min;
    $_SESSION['Reducao_Area_min'] = $Reducao_Area_min;
    $_SESSION['Limite_Resistencia_max'] = $Limite_Resistencia_max;
    $_SESSION['Limite_Escoamento_max'] = $Limite_Escoamento_max; // Corrigido o nome da variável
    $_SESSION['Alongamento_max'] = $Alongamento_max;
    $_SESSION['Reducao_Area_max'] = $Reducao_Area_max; // Corrigido o nome da variável
} else {
    echo "Error: " . $stmtm->error;
}
?>

<form id="pdfForm" action="ensaio_traçâo.php"></form>
<form action="ensaio_traçâo.php">
                <h1>Ensaio de Tração</h1>
                <h2>Informações do Cliente</h2>    
                <p>Versão: <?php echo htmlspecialchars($_SESSION['versao'] ); ?></p>
                <p>Nome do Cliente: <?php echo htmlspecialchars($_SESSION['cliente'] ); ?></p>
                
                <h2>Teste Solicitado</h2>  
                <p>Teste(s)/Análise(s) Solicitado(a): Ensaio de Tração</p>
        
                <h2>Resultados</h2>
                <table>
                <th></th>
                    <th>Limite de Resistência (MPa)</th>
                        <th>Limite de Escoamento (MPa)</th>
                        <th>Alongamento (%)</th>
                        <th>Redução de Área (%)</th>
                    </tr>
                <tr>
                        <td>Min.</td>
                        <td><?php echo $Limite_Resistencia_min ?></td>
                        <td><?php echo $Limite_Escoamento_min ; ?></td>
                        <td><?php echo $Alongamento_min ; ?></td>
                        <td><?php echo $Reducao_Area_min  ?></td>
                    </tr>
                    <tr>
                        <td>Max.</td>
                        <td><?php echo $Limite_Resistencia_max ; ?></td>
                        <td><?php echo $Limite_Escoamento_max ; ?></td>
                        <td><?php echo $Alongamento_max ; ?></td>
                        <td><?php echo $Reducao_Area_max ; ?></td>
                    </tr>
                    
                    
                    <tr>
                        <td>Obtido.</td>
                        <td><input type="number" id="Limite_Resistencia" name="Limite_Resistencia" placeholder="-" step="0.001"></td>
                        <td><input type="number" id="Limite_Escoamento" name="Limite_Escoamento" placeholder="-" step="0.001"></td>
                        <td><input type="number" id="Alongamento" name="Alongamento" placeholder="-" step="0.001"></td>
                        <td><input type="number" id="Reducao_Area" name="Reducao_Area" placeholder="-" step="0.001"></td>
                    </tr>
                </table>
        
                
                <h2>Conclusão/Observação</h2>
        
                <label for="conclusao">Conclusão:</label><br>
                <input type="text" id="conclusao" name="conclusao" value="  "><br>
                <label for="comentarios">Comentários:</label><br>
                <input type="text" id="comentarios" name="comentarios" value="  "><br><br>
                
        
                <div class="table-container">
        <!-- Tabela de Equipamentos -->
        <table class="tabela_maquina">
            <td class="ativa">Equipamentos Utilizados na Realização dos Ensaios</td>
            <tbody>
                <tr>
                    <td>§ Máquina de Ensaio Universal</td>
                    <td>EQ-QS: 006</td>
                    <td>Modelo: UPB-20</td>
                </tr>
                <tr>
                    <td>Certificado de Calibração n°</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>Paquímetro Universal</td>
                    <td>EQ-QS: 008</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Certificado de Calibração n°</td>
                    <td></td>
                    <td>35929</td>
                </tr>
                <tr>
                    <td>§ Termohigrômetro</td>
                    <td>EQ-QS: 012</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Certificado de Calibração n°</td>
                    <td></td>
                    <td>C/0535/19</td>
                </tr>
            </tbody>
        </table>

        <!-- Tabela de Condições Ambientais -->
        <table class="tabela_maquina">
            <td class="ativa">Condições Ambientais dos Ensaios</td>
            <tbody>
                <tr>
                    <td>Temperatura de realização do ensaio/análise</td>
                    <td>22°C</td>
                </tr>
                <tr>
                    <td>Condições Ambientais</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Temperatura</td>
                    <td>22°C</td>
                </tr>
                <tr>
                    <td>Umidade</td>
                    <td>50%</td>
                </tr>
            </tbody>
        </table>
    </div>
                <tbody>
                    <tr>
                <!-- <h2>Procedimentos/Métodos</h2>
                <p>As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</p> -->
                <td><label class="escolha_titulo" for="procedimentInput">Procedimentos/Métodos:</label></td><br>
                    <td> <select id="procedimentInput" name="procediment" required>
                            <option value="">Select a priority</option>
                            <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</option>
                            <option value="2">2024</option>
                            <option value="3">3</option>
                        </select></td><br>
                        </tr>
                    <tr>

                <!-- <h2>Padrões de Referência</h2> 
                <p>ASTM E751</p> -->
                <td><label class="escolha_titulo"  for="prioridadeInput">Padrões de Referência:</label></td><br>
                    <td> <select id="prioridadeInput" name="prioridade" required>
                            <option value="">Select a priority</option>
                            <option value="2">ASTM E751</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                        </select></td>

                        </tr>
                </tbody>



                <!-- <h2>Data de Recebimento & Responsabilidade Técnica</h2>
                <p>Data de Recebimento: <?php echo htmlspecialchars($_SESSION['data_entrada'] ); ?></p>
                <p>Data de Conclusão: <?php echo htmlspecialchars($_SESSION['data_prevista'] ); ?></p>
                <p>Pessoal Técnico: <?// por enquanto vai ter que ser um Leo "Leonardo" ?></p> -->
                <table>
                <thead>
                <td class="ativa">Datas de Recepção, Conclusão e Responsáveis Técnicos</td>
    
            <tr>
                <th>Data de Recepção</th>
                <th>Data de Conclusão</th>
                <th>Responsáveis Técnicos</th>
                <th>Responsáveis Técnicos</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo htmlspecialchars($_SESSION['data_entrada'] ); ?></td>
                <td> <?php echo htmlspecialchars($_SESSION['data_prevista'] ); ?></td>
                <td>"Leonardo Martins T.<br>Técnico de Laboratório"
                <td>"Johnny A. Pereira<br>Técnico Responsável<br>CREA SP 5063009411"</td>
            </tr>
        </tbody>
    </table>
    <h4>Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório.																	
</h4>

    </div>

    <div id="rodape"></div>














    <button onclick="generatePDF()">Converter para PDF</button>

    novaImagem

     <!-- area de teste  -->
<?php

    $valor_php = "Olá do PHP!";
?>

<script>
var valor_js = "<?php echo $valor_php; ?>";
console.log(valor_js); // Isso irá imprimir "Olá do PHP!" no console do navegador.
</script>

<!-- funciona perfeitamente no codigo principal  -->
<?php
// Variáveis do PHP
$ano = date("y"); // Obtém o ano atual
$cod_cliente = str_pad($_SESSION['COD_CLIENTE'], 4, "0", STR_PAD_LEFT); // Código do cliente formatado com 4 dígitos
$os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT); // Número da ordem de serviço formatado com 4 dígitos
$cod_teste = "01"; // Código do teste (fixo neste caso)
$revisoes = 0; // Inicializa a quantidade de revisões

// Número de relatório
$num_relatorio = "$ano.$cod_cliente.$os.0$cod_teste.R0$revisoes";
?>

<h1>Número de Relatório: <?php echo $num_relatorio; ?></h1>

<\form>
    <!-- Incluir a biblioteca para gerar PDF-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js"
        integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/"
        crossorigin="anonymous"></script>



    <script>
    function generatePDF() {
  const doc = new jsPDF();

  const formData = new FormData(document.getElementById("pdfForm"));

  const tableData = [];
  for (const [key, value] of formData.entries()) {
    tableData.push({ 'key': key, 'value': value });
  }

  doc.autoTable({
    head: [['Campo', 'Valor']],
    body: tableData,
    startY: 20
  });

  doc.save('documento.pdf');

  const imageFile = document.getElementById("imagem_usuario").files;

  if (imageFile.length > 0) {
    const image = imageFile[0];
    const reader = new FileReader();

    reader.onloadend = function(event) {
      const base64Image = event.target.result;

      const newImage = document.createElement('img');
      newImage.src = base64Image;
      document.getElementById("apresentar-imagem").innerHTML = newImage.outerHTML;

      const logoImage = document.getElementById('imagem_logo');
      const logoImageData = logoImage.getImageData(0, 0, logoImage.width, logoImage.height);
      const qrCodeImage = document.getElementById('imagem_QRcode');
      const qrCodeImageData = qrCodeImage.getImageData(0, 0, qrCodeImage.width, qrCodeImage.height);

      doc.setFontSize(10);
      const headerText = 'Laboratório de Análise e Ensaios de Materiais e Inspeções\nQualyService Soluções em Soldagem Teste e Controle Ltda - ME.\nRua:Barão do Rio Branco,2.175 Centro CEP 14160-570 Sertãozinho-SP\nFone (16) 3041-2819 e-mail: comercial@qualyservice.ind.br';
      doc.text(headerText, 65, 12);
      doc.setFontSize(7);

      doc.addImage(logoImageData, 'JPEG', 10, 10, 54, 18);
      doc.addImage(qrCodeImageData, 'JPEG', 180, 8, 18, 18);

      doc.save('a4.pdf');
    }

    reader.readAsDataURL(image);
  }
}
    </script>
</body>

</html>