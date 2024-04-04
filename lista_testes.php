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
    .estado-inalterada {
      color: blue;
    }
    .estado-pendente {
      color: orange;
    }
    .estado-finalizada {
      color: green;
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
      $ordem_servico =$_GET['ordem_servico'];  
      $ordemServico =$_GET['ordem_servico'];                          
        // Obtém o número da OS da URL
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

        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "relatorios";

        // Crie a conexão com o banco de dados
        $ronn = new mysqli($servername, $username, $password, $database);

        // Verifica se a conexão foi estabelecida com sucesso
        if ($ronn->connect_error) {
            die("Falha na conexão com o banco de dados: " . $ronn->connect_error);
        }
      
        echo $ordem_servico;
        $sql1 ="SELECT versao FROM amostra WHERE id = $ordem_servico ORDER BY versao DESC LIMIT 1;;";
        $ordem_servico = $conn->query($sql1)->fetch_assoc();
        echo $ordem_servico;
        $sql = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'amostra' AND COLUMN_NAME NOT IN ('id', 'Versão', 'cliente', 'Amostra', 'material', 'prioridade', 'COD_CLIENTE', 'Técnico Responsável','tecnico_responsavel','data_saida', 'MES', 'Data de Entrada', 'Data prevista', 'Data real de saida', 'data_entrada', 'data_prevista') ;";
        

        // Executa a consulta
        $result = $conn->query($sql);

        // Verifica se há resultados da consulta
        if ($result->num_rows > 0) {
            // Exibe cada tipo de teste com seu estado
            while($row = $result->fetch_assoc()) {
                $tipoTeste = $row['COLUMN_NAME'];
                // Consulta SQL para verificar o estado do tipo de teste
                $estadoSql = "SELECT estadoSql FROM $tipoTeste WHERE versao = '$ordem_servico'";
                $estadoResult = $ronn->query($estadoSql);
                if ($estadoResult->num_rows > 0) {
                    $rowEstado = $estadoResult->fetch_assoc();
                    $estado = $rowEstado['estadoSql'];
                    // Determina a classe de estilo com base no estado do teste
                    switch ($estado) {
                        case 0:
                            $class = "estado-inalterada";
                            break;
                        case 1:
                            $class = "estado-pendente";
                            break;
                        case 2:
                            $class = "estado-finalizada";
                            break;
                        default:
                            $class = "";
                            break;
                    }
                    // Exibe o tipo de teste com seu estado na página
                    echo "<a class='tipo-teste $class' href='relatorio_teste.php?ordem_servico=$ordemServico&tipo_teste=$tipoTeste'>$tipoTeste ($estado)</a>";

                   //agora eu tinha que ter um link tipo isso 
                   // echo "<a href='nova_pagina.php?ordem_servico=203&tipo_teste=analise_falhas'>Link para nova página</a>";

                }                           
            }
        } else {
            echo "Não há tipos de teste disponíveis para esta OS.";
        }

        // Fecha a conexão com o banco de dados
        $conn->close();
        $ronn->close();
    } else {
        echo "Erro: Número de OS não fornecido.";
    }
    ?>
</div>

</body>
</html>