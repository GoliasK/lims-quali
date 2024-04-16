<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Gerar PDF com imagem</title>
</head>
<body>
    <?php
    session_start();
    // Variáveis do PHP
    $ano = date("y"); // Obtém o ano atual
    $cod_cliente = str_pad($_SESSION['COD_CLIENTE'], 4, "0", STR_PAD_LEFT); // Código do cliente formatado com 4 dígitos
    $os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT); // Número da ordem de serviço formatado com 4 dígitos
    $cod_teste = "01"; // Código do teste (fixo neste caso)
    $revisoes = 0; // Inicializa a quantidade de revisões
     echo htmlspecialchars($_SESSION['cliente'] );
    
    // Número de relatório
    $num_relatorio = "$ano.$cod_cliente.$os.0$cod_teste.R0$revisoes";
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
          doc.text(texto, 10, 40);
          var Endereço = 'Endereço: <?php echo htmlspecialchars($_SESSION['endereço'] ); ?>';
          doc.text(texto, 10, 52);
          var Identificação Fornecida Pelo Solicitante = 'Identificação Fornecida Pelo Solicitante';
          doc.text(texto, 10, 64);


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

</body>
</html>