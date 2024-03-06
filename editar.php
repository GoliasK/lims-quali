<?php
// Inclua o arquivo de conexão com o banco de dados
require_once "conectorS.php";
echo "<form method='post' action='process_edits.php'>"; // Add a form and specify the action and method
// Verifique se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verifique se o campo numeroversao foi enviado
    if(isset($_POST['numeroversao'])) {
        // Receba o valor do campo numeroversao do formulário
        $numeroversao = $_POST['numeroversao'];

        // Consulta SQL para selecionar os dados com base no numeroversao
        $sql = "SELECT * FROM amostra WHERE versao = '$numeroversao'";

        // Executar a consulta SQL usando a conexão previamente estabelecida
        $result = mysqli_query($conn, $sql);
        $conn->close();
        // Verificar se a consulta retornou algum resultado
        if ($result && mysqli_num_rows($result) > 0) {
            // Iterar sobre os resultados da consulta
            echo "<div class='tabela-container'>";
            echo "<h2>Análise ou Ensaios</h2>";
            echo "<table>";
            echo "<tbody>";
            
            // Iterar sobre os resultados da consulta
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td> OS: </td>";
                echo "<td><input type='text' name='os' value='" . $row["id"] . "'></td>";
                echo "<td> Cliente: </td>";
                echo "<td><input type='text' name='cliente' value='" . $row["cliente"] . "'></td>";
                echo "<td> Amostra: </td>";
                echo "<td><input type='text' name='amostra' value='" . $row["amostra"] . "'></td>";
                echo "<td> Material: </td>";
                echo "<td><input type='text' name='material' value='" . $row["material"] . "'></td>";
                echo "<td> Código do Cliente: </td>";
                echo "<td><input type='text' name='cod_cliente' value='" . $row["COD_CLIENTE"] . "'></td>";
                echo "<td> Análise de Falhas: </td>";
                echo "<td><input type='text' name='analise_falhas' value='" . $row["analise_falhas"] . "'></td>";
                echo "<td> Análise Macrográfica: </td>";
                echo "<td><input type='text' name='analise_macrografica' value='" . $row["analise_macrografica"] . "'></td>";
                echo "<td> Macrografia ASMED1: </td>";
                echo "<td><input type='text' name='macrografia_asm' value='" . $row["macrografia_ASMED1"] . "'></td>";
                echo "<td> Macrografia ASME IX: </td>";
                echo "<td><input type='text' name='macrografia_asme' value='" . $row["macrografica_ASME_IX"] . "'></td>";
                echo "<td> Análise Metalográfica: </td>";
                echo "<td><input type='text' name='analise_metalografica' value='" . $row["analise_metalografica"] . "'></td>";
                echo "<td> Análise Química: </td>";
                echo "<td><input type='text' name='analise_quimica' value='" . $row["analise_quimica"] . "'></td>";
                // Adicione mais campos aqui, seguindo o mesmo padrão
                echo "</tr>";
            }
            
            echo "</tbody>";
            echo "</table>";
            echo "</div>";
            
            }
            
        } else {
            // Se não houver resultados, exiba uma mensagem de erro ou faça algo apropriado
            echo "Nenhum resultado encontrado para o número de versão fornecido.";
        }
    } else {
        // Se o campo numeroversao não foi enviado, exiba uma mensagem de erro
        echo "O campo 'numeroversao' não foi enviado.";
    }


echo "<td><input type='submit' value='Save Changes'></td>"; // Add a submit button
echo "</form>"; 
?>
