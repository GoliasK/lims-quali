<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Lista de Testes</title>
  <style>
    #header {
      text-align: center;
      margin-bottom: 20px;
    }
    #testes {
      margin-left: auto;
      margin-right: auto;
      width: 50%;
    }
    .tipo-teste {
      display: block;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

<div id="header">
    <h1>Lista de Testes</h1>
</div>

<div id="testes">
    <?php
    // Verifica se o número da OS foi recebido via URL
    if(isset($_GET['ordem_servico'])) {
        // Obtém o número da OS da URL
        $ordemServico = $_GET['ordem_servico'];
        
        // Aqui você irá se conectar ao banco de dados para recuperar os tipos de teste disponíveis para a OS fornecida
        // Substitua os valores de conexão abaixo com suas próprias credenciais de banco de dados
        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "cadastro";

        // Crie a conexão com o banco de dados
        $conn = new mysqli($servername, $username, $password, $database);

        // Verifica se a conexão foi estabelecida com sucesso
        if ($conn->connect_error) {
            die("Falha na conexão com o banco de dados: " . $conn->connect_error);
        }

        // Consulta SQL para obter os tipos de teste disponíveis para a OS fornecida
        $sql = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'amostra' AND COLUMN_NAME NOT IN ('id', 'Versão', 'cliente', 'Amostra', 'material', 'prioridade', 'COD_CLIENTE', 'Técnico Responsável', 'MES', 'Data de Entrada', 'Data prevista', 'Data real de saida', 'data_entrada', 'data_prevista')";

        // Executa a consulta
        $result = $conn->query($sql);

        // Verifica se há resultados da consulta
        if ($result->num_rows > 0) {
            // Exibe cada tipo de teste como um botão
            while($row = $result->fetch_assoc()) {
                $tipoTeste = $row['COLUMN_NAME'];
                // Consulta SQL para verificar se o tipo de teste possui uma quantidade maior que zero
                $quantidadeSql = "SELECT `$tipoTeste` FROM amostra WHERE id = '$ordemServico' AND `$tipoTeste` > 0";
                $quantidadeResult = $conn->query($quantidadeSql);
                if ($quantidadeResult->num_rows > 0) {
                    // Se houver uma quantidade maior que zero, exibe o tipo de teste como um botão
                    echo "<a class='tipo-teste' href='relatorio_teste.php?ordem_servico=$ordemServico&tipo_teste=$tipoTeste'>$tipoTeste</a>";
                }
            }
        } else {
            echo "Não há tipos de teste disponíveis para esta OS.";
        }

        // Fecha a conexão com o banco de dados
        $conn->close();
    } else {
        echo "Erro: Número de OS não fornecido.";
    }
    ?>
</div>

</body>
</html>
