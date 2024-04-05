<?php
// Verifica se o número da OS foi recebido via URL
if(isset($_GET['ordem_servico'])) {
    // Obtém o número da OS da URL
    $ordem_servico = $_GET['ordem_servico'];
    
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
    
    $sql1 = "SELECT versao FROM amostra WHERE id = '$ordem_servico' ORDER BY versao DESC LIMIT 1";

    // Executa a consulta
    $result1 = $conn->query($sql1);
    $row = $result1->fetch_assoc();
    $versao = $row["versao"];
    
    // Consulta SQL para obter os tipos de teste disponíveis para a OS fornecida
    $sql = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'amostra' AND COLUMN_NAME NOT IN ('id', 'Versão', 'cliente', 'Amostra', 'material', 'prioridade', 'COD_CLIENTE', 'Técnico Responsável','tecnico_responsavel','data_saida', 'MES', 'Data de Entrada', 'Data prevista', 'Data real de saida', 'data_entrada', 'data_prevista')";

    // Executa a consulta
    $result = $conn->query($sql);
    
    // Verifica se há resultados da consulta
    if ($result->num_rows > 0) {
        // Debug statement to check if data is retrieved
        echo "Number of rows: " . $result->num_rows . "<br>";

        echo "<p>Displaying tests for version: $versao</p>";
        
        // Exibe cada tipo de teste com seu estado
        while($row = $result->fetch_assoc()) {
            $tipoTeste = $row['COLUMN_NAME'];
            
            // Consulta SQL para verificar o estado do tipo de teste
            $estadoSql = "SELECT estadoSql FROM $tipoTeste WHERE versao = '$versao' ORDER BY id DESC LIMIT 1";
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
                echo "<a class='tipo-teste $class' href='relatorio_teste.php?ordem_servico=$ordem_servico&tipo_teste=$tipoTeste'>$tipoTeste ($estado)</a><br>";
            }
        }
    } else {
        echo "Erro: Número de OS não fornecido.";
    }

    // Fecha a conexão com o banco de dados
    $conn->close();
    $ronn->close();
} else {
    echo "Erro: Nenhum número de OS fornecido.";
}
?>
