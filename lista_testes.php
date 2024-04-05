<?php
if(isset($_GET['ordem_servico'])) {
    $ordem_servico = $_GET['ordem_servico'];
    
    // Estabelecer a conexão com o banco de dados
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

    $ronn = new mysqli($servername, $username, $password, "relatorios");

    if ($ronn->connect_error) {
        die("Falha na conexão com o banco de dados: " . $ronn->connect_error);
    }
    
    $sql1 = "SELECT versao FROM amostra WHERE id = '$ordem_servico' ORDER BY versao DESC LIMIT 1";
    $result1 = $conn->query($sql1);

    if ($result1->num_rows > 0) {
        $row = $result1->fetch_assoc();
        $versao = $row["versao"];
        echo "Versão: " . $versao . "<br>";

        $sql = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'amostra' AND COLUMN_NAME NOT IN ('id', 'Versão', 'cliente', 'Amostra', 'material', 'prioridade', 'COD_CLIENTE', 'Técnico Responsável','tecnico_responsavel','data_saida', 'MES', 'Data de Entrada', 'Data prevista', 'Data real de saida', 'data_entrada', 'data_prevista')";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $tipoTeste = $row['COLUMN_NAME'];
                echo "Tipo Teste: " . $tipoTeste . "<br>";

                $estadoSql = "SELECT estadoSql FROM $tipoTeste WHERE versao = '$versao' ORDER BY versao DESC LIMIT 1";
                echo "Query: " . $estadoSql . "<br>";

                $estadoResult = $ronn->query($estadoSql);

                if ($estadoResult === false) {
                    echo "Erro na consulta: " . $ronn->error . "<br>";
                }

                if ($estadoResult->num_rows > 0) {
                    $rowEstado = $estadoResult->fetch_assoc();
                    $estado = $rowEstado['estadoSql'];
                    echo "Estado: " . $estado . "<br>";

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

                    echo "<a class='tipo-teste $class' href='relatorio_teste.php?ordem_servico=$ordem_servico&tipo_teste=$tipoTeste'>$tipoTeste ($estado)</a><br>";
                } else {
                    echo "Nenhum resultado encontrado para $tipoTeste<br>";
                }
            }
        } else {
            echo "Nenhum tipo de teste encontrado<br>";
        }
    } else {
        echo "Nenhuma OS encontrada para o ID fornecido<br>";
    }

    // Fecha a conexão com o banco de dados
    $conn->close();
    $ronn->close();
} else {
    echo "Nenhuma ordem de serviço fornecida via URL";
}
?>
