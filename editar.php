<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php
echo "<head>    <link rel='stylesheet' href='././css/stylec.css'>
 <link rel='stylesheet' href='style.css'>
   </head>";

echo "<header class='cabecalho'>";
            echo "<nav class='cabecalho__menu'>";
                echo "<a class='cabecalho__menu__link' href='index.html'>Home</a>";
                echo "<a class='cabecalho__menu__link' href='cadastro.html'>Cadastro</a>";
                echo "<a class='cabecalho__menu__link' href='banco-de-dados.html'>Banco de dados</a>";
                echo "<a class='cabecalho__menu__link' href='editar.html'> Editar Amostras</a>";
                echo "<a class='cabecalho__menu__link' href='selecionaros.html' class ='btn'>Relatórios</a>";
            echo "</nav>";
echo "</header>";
// Inclua o arquivo de conexão com o banco de dados
require_once "conectorS.php";
echo "<form method='post' action='process_edits.php'>"; // Adicione um formulário e especifique a ação e o método
// Verifique se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verifique se o campo numeroversao foi enviado
    if(isset($_POST['numeroversao'])) {
        // Receba o valor do campo numeroversao do formulário
        $numeroversao = $_POST['numeroversao'];

        // Consulta SQL para selecionar os dados com base no numeroversao



        $sql = "SELECT * 
FROM amostra 
WHERE versao = (
    SELECT MAX(versao) 
    FROM amostra 
    WHERE id = '$numeroversao'
);";

        // Executar a consulta SQL usando a conexão previamente estabelecida
        $result = mysqli_query($conn, $sql);
        $conn->close();
        // Verificar se a consulta retornou algum resultado
        if ($result && mysqli_num_rows($result) > 0) {
            // Iterar sobre os resultados da consulta


            while ($row = $result->fetch_assoc()) {


            echo " <style>";
            echo ".tabela-container {";
            echo "    display: inline-block;";
            echo "     margin-right: 20px; /* Margem entre as tabelas */";
            echo "  }";
            echo ".input-group {";
            echo "    display: flex;";
            echo "     align-items: center;";
            echo " }";
            echo " </style>";
            // Iterar sobre os resultados da consulta
            echo "<div class='tabela-container'>";
            echo "<h2>Análise ou Ensaios</h2>";
            echo "<td> OS: </td>";
            echo "<td><input type='text' name='os' value='" . $row["id"] . "'></td>";
            echo "<td> Versão: </td>";
            echo "<td><input type='text' name='versao' value='" . $row["versao"] . "'>  </td>";
            echo "<table style='float: left;'>";
            echo "<tbody>";


            
                echo "<tr>";

               echo "<td> Cliente: </td>";
                echo "<td class='input-group'><input type='text' id='client'. value='" . $row["cliente"] . "' . ' name='cliente' required>";
                echo "<select id='clientDropdown'></select>";
                echo "<span id='clientDropdown' . value='" . $row["cliente"] . "' .name='clientDropdown'></span></td>";
                echo "<td> Amostra: </td>";
                echo "<td><input type='text' name='amostra' value='" . $row["amostra"] . "'></td>";
                echo "<td> Fornecedor: </td>";
                echo "<td><input type='text' name='fornecedor' value='" . $row["fornecedor"] . "'></td>";
                echo "<td> Material: </td>";
                echo "<td class='input-group'> <input type='text' id='material' value='" . $row["material"] . "' name='material'>";
                echo "<input type='hidden' id='materialNomeInput' value='" . $row["material"] ."'name='materialNomeInput'>";
                echo "<select id='materialDropdown' name='materialDropdown' ></select>";
                echo "<input type='hidden' id='materialNomeInput' name='materialNomeInput'></td>";
                echo "<td> Código do Cliente: </td>";
                echo "<td><input type='text' name='cliente_id' value='" . $row["cliente_id"] . "'></td>";
                

            }

            echo "</tbody>";
            echo "</table>";
            echo "</div>";
            
            // Segunda tabela   
            echo "<div class='tabela-container'>";
            echo "<h2>Análise ou Ensaios</h2>";
            echo "<table style='float: left;'>";
            echo "<tbody>";
            
            // Reinicie o resultado e itere novamente para a segunda tabela
            mysqli_data_seek($result, 0);
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>Análise Macrográfica:</td>";
                echo "<td><input type='text' name='analise_falhas' value='" . $row["analise_falhas"] . "'></td>";
                echo "<td>Analise Macrografica:</td>";
                echo "<td><input type='text' name='analise_macrografica' value='" . $row["analise_macrografica"] . "'></td>";
                echo "<td>Macrografia ASMED1:</td>";
                echo "<td><input type='text' name='macrografia_ASMED1' value='" . $row["macrografia_ASMED1"] . "'></td>";
                echo "</tr>";
            
                echo "<tr>";
                echo "<td>Macrografia ASME IX:</td>";
                echo "<td><input type='text' name='macrografica_ASME_IX' value='" . $row["macrografica_ASME_IX"] . "'></td>";
                echo "<td>Análise Metalográfica:</td>";
                echo "<td><input type='text' name='analise_metalografica' value='" . $row["analise_metalografica"] . "'></td>";
                echo "<td>Análise Química:</td>";
                echo "<td><input type='text' name='analise_quimica' value='" . $row["analise_quimica"] . "'></td>";
                echo "</tr>";
            
                echo "<tr>";
                echo "<td>Camada Endurecida:</td>";
                echo "<td><input type='text' name='camada_endurecida' value='" . $row["camada_endurecida"] . "'></td>";
                echo "<td>Impacto Charpy:</td>";
                echo "<td><input type='text' name='impacto_charpy' value='" . $row["impacto_charpy"] . "'></td>";
                // Adicione mais campos aqui, se necessário
                echo "</tr>";
            }
            

            echo "</tbody>";
            echo "</table>";
            echo "</div>";

            // Segunda tabela
            echo "<div class='tabela-container'>";
            echo "<h2>Análise ou Ensaios</h2>";
            echo "<table style='float: left;'>";
            echo "<tbody>";

            // Reinicie o resultado e itere novamente para a segunda tabela
            mysqli_data_seek($result, 0);
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>Ensaio de Achatamento:</td>";
                echo "<td><input type='text' name='ensaio_achatamento' value='" . $row["ensaio_achatamento"] . "'></td>";
                echo "<td>Ensaio de Achatamento Reverso:</td>";
                echo "<td><input type='text' name='ensaio_achatamento_reverso' value='" . $row["ensaio_achatamento_reverso"] . "'></td>";
                echo "<td>Ensaio de Corrosão G36:</td>";
                echo "<td><input type='text' name='ensaio_corrosao_G36' value='" . $row["ensaio_corrosao_G36"] . "'></td>";
                echo "<td>Ensaio de Corrosão G48:</td>";
                echo "<td><input type='text' name='ensaio_corrosão_G48' value='" . $row["ensaio_corrosão_G48"] . "'></td>";
                echo "</tr>";
            
                echo "<tr>";
                echo "<td>Ensaio de Dobramento Face Raiz AWSD1:</td>";
                echo "<td><input type='text' name='ensaio_dobramento_face_raiz_AWSD1' value='" . $row["ensaio_dobramento_face_raiz_AWSD1"] . "'></td>";
                echo "<td>Ensaio de Dobramento Face Raiz ASME:</td>";
                echo "<td><input type='text' name='ensaio_dobramento_face_raiz_ASME' value='" . $row["ensaio_dobramento_face_raiz_ASME"] . "'></td>";
                echo "<td>Ensaio de Dobramento Lateral ASME:</td>";
                echo "<td><input type='text' name='ensaio_dobramento_lateral_ASME' value='" . $row["ensaio_dobramento_lateral_ASME"] . "'></td>";
                echo "<td>Ensaio de Dobramento Lateral AWSD1:</td>";
                echo "<td><input type='text' name='ensaio_dobramento_lateral_AWSD1' value='" . $row["ensaio_dobramento_lateral_AWSD1"] . "'></td>";
                echo "</tr>";
            }
            
            

            echo "</tbody>";
            echo "</table>";
            echo "</div>";

            // Segunda tabela
            echo "<div class='tabela-container'>";
            echo "<h2>Análise ou Ensaios</h2>";
            echo "<table style='float: left;'>";
            echo "<tbody>";

            // Reinicie o resultado e itere novamente para a segunda tabela
            mysqli_data_seek($result, 0);
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>Ensaio de Desgaste:</td>";
                echo "<td><input type='text' name='ensaio_desgaste' value='" . $row["ensaio_desgaste"] . "'></td>";
                echo "<td>Ensaio de Dureza HRC:</td>";
                echo "<td><input type='text' name='ensaio_durezaHRC' value='" . $row["ensaio_durezaHRC"] . "'></td>";
                echo "<td>Ensaio de Dureza HB:</td>";
                echo "<td><input type='text' name='ensaio_durezaHB' value='" . $row["ensaio_durezaHB"] . "'></td>";
                echo "<td>Ensaio de Dureza HV:</td>";
                echo "<td><input type='text' name='ensaio_durezaHV' value='" . $row["ensaio_durezaHV"] . "'></td>";
                echo "<td>Ensaio de Dureza N133 HV:</td>";
                echo "<td><input type='text' name='ensaio_dureza_N133_HV' value='" . $row["ensaio_dureza_N133_HV"] . "'></td>";
                echo "</tr>";
            
                echo "<tr>";
                echo "<td>Ensaio de Expansão:</td>";
                echo "<td><input type='text' name='ensaio_expansao' value='" . $row["ensaio_expansao"] . "'></td>";
                echo "<td>Ensaio de Flangamento:</td>";
                echo "<td><input type='text' name='ensaio_flangamento' value='" . $row["ensaio_flangamento"] . "'></td>";
                echo "<td>Ensaio de Nick Breack:</td>";
                echo "<td><input type='text' name='ensaio_nick_breack' value='" . $row["ensaio_nick_breack"] . "'></td>";
                echo "<td>Ensaio de Tração:</td>";
                echo "<td><input type='text' name='ensaio_tracao' value='" . $row["ensaio_tracao"] . "'></td>";
                echo "</tr>";
            }
            
            

            echo "</tbody>";
            echo "</table>";
            echo "</div>";

            // Segunda tabela
            echo "<div class='tabela-container'>";
            echo "<h2>Análise ou Ensaios</h2>";
            echo "<table style='float: left;'>";
            echo "<tbody>";

            // Reinicie o resultado e itere novamente para a segunda tabela
            mysqli_data_seek($result, 0);
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
            
                echo "<td>Ensaio de Tração Solda AWSD1:</td>";
                echo "<td><input type='text' name='ensaio_tracao_solda_AWSD1' value='" . $row["ensaio_tracao_solda_AWSD1"] . "'></td>";
                echo "<td>Ensaio de Tração Solda ASME IX:</td>";
                echo "<td><input type='text' name='ensaio_tracao_solda_ASME_IX' value='" . $row["ensaio_tracao_solda_ASME_IX"] . "'></td>";
                echo "<td>Teste de Fratura ASME IX:</td>";
                echo "<td><input type='text' name='teste_de_fratura_ASME_IX' value='" . $row["teste_de_fratura_ASME_IX"] . "'></td>";
                echo "<td>Teste de Fratura AWS1:</td>";
                echo "<td><input type='text' name='teste_fratura_AWS1' value='" . $row["teste_fratura_AWS1"] . "'></td>";
                echo "</tr>";
            
                echo "<tr>";
                echo "<td>Tratamento Térmico CPS:</td>";
                echo "<td><input type='text' name='tratamento_térmico_CPS' value='" . $row["tratamento_térmico_CPS"] . "'></td>";
                echo "<td>Medição de Camada de Endurecimento:</td>";
                echo "<td><input type='text' name='medicao_camada_endurecimento' value='" . $row["medicao_camada_endurecimento"] . "'></td>";
                echo "<td>Qualificação:</td>";
                echo "<td><input type='text' name='qualificação' value='" . $row["qualificação"] . "'></td>";
                echo "<td>Especificação:</td>";
                echo "<td><input type='text' name='especificacao' value='" . $row["especificacao"] . "'></td>";
            
                echo "</tr>";
            }
            

            echo "</tbody>";
            echo "</table>";
            echo "</div>";
            
            // Segunda tabela
            echo "<div class='tabela-container'>";
            echo "<h2>Detalhes :</h2>";
            echo "<table style='float: left;'>";
            echo "<tbody>";
            
            // Reinicie o resultado e itere novamente para a segunda tabela
            mysqli_data_seek($result, 0);
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td> Prioridade: </td>";
                echo "<td><input type='text' name='prioridade' value='" . $row["prioridade"] . "'></td>";
                echo "<td> Técnico Responsável: </td>";
                echo "<td><input type='text' name='tecnico_responsavel' value='" . $row["tecnico_responsavel"] . "'></td>";
                echo "<td> Mês: </td>";
                echo "<td><input type='text' name='mes' value='" . $row["mes"] . "'></td>";
                echo "<td> Data de Entrada: </td>";
                echo "<td><input type='text' name='data_entrada' value='" . $row["data_entrada"] . "'></td>";
                echo "<td> Data Prevista: </td>";
                echo "<td><input type='text' name='data_prevista' value='" . $row["data_prevista"] . "'></td>";
                echo "<td> Data de Saída: </td>";
                echo "<td><input type='text' name='data_saida' value='" . $row["data_saida"] . "'></td>";
                echo "</tr>";
            }

            echo "</tbody>";
            echo "</table>";
            echo "</div>";

        }

    } else {
        // Se o campo numeroversao não foi enviado, exiba uma mensagem de erro
        echo "O campo 'numeroversao' não foi enviado.";
    }
} else {
    // Se o formulário não foi enviado, exiba uma mensagem de erro
    echo "O formulário não foi enviado.";
}
echo "<input type='hidden' name='numeroversao' value='" . $numeroversao . "'>"; // Adicione um campo oculto para armazenar a versão atual
echo "<td><input class='bts'  type='submit' value='Save Changes'></td>"; // Adicionar um botão de envio
echo "</form>"; 
echo '<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>'; // Carregar jQuery antes de tudo

echo '<script>';
echo '$(document).ready(function() {';
echo '    var selectedClientId;';
echo '    $("#clientDropdown").change(function(){';
echo '        selectedClientId = $(this).find(":selected").data("client-id");';
echo '        $("#clientCode").text(selectedClientId);';
echo '        $("#numOsInput").val(selectedClientId);';
echo '    });';
echo '    $("#client").on("input", function() {';
echo '        const searchTerm = $(this).val();';
echo '        if (searchTerm.length >= 1) {';
echo '            $.ajax({';
echo '                url: "select_clients.php",';
echo '                type: "GET",';
echo '                data: { search: searchTerm, clientId: selectedClientId },';
echo '                success: function(response) {';
echo '                    $("#clientDropdown").html(response);';
echo '                    selectedClientId = $("#clientDropdown").find(":selected").data("client-id");';
echo '                    $("#clientCode").text(selectedClientId);';
echo '                    $("#numOsInput").val(selectedClientId);';
echo '                },';
echo '                error: function(jqXHR, textStatus, errorThrown) {';
echo '                    console.log(textStatus, errorThrown);';
echo '                }';
echo '            });';
echo '        } else {';
echo '            $("#clientDropdown").empty();';
echo '            $("#clientCode").empty();';
echo '            $("#numOsInput").val("");';
echo '        }';
echo '    });';
echo '});';
echo '</script>';

echo '<script>';
echo '$(document).ready(function() {';
echo "    var selectedMaterialId;"; // Defina a variável fora do escopo das funções";
echo "    $('#materialDropdown').change(function() {";
echo "        selectedMaterialId = $(this).find(':selected').data('material-id');";
echo "        $('#IdmaterialInput').text(selectedMaterialId);";//18 ";
echo "        $('#Idmaterial_').val(selectedMaterialId);";
echo "        $('#idMaterial').text(selectedMaterialId);";
echo "        $('#IdmaterialInput_').val(selectedMaterialId);";
echo "    });";
echo "    $('#material').on('input', function() {";
echo "        const searchTerm = $(this).val();";
echo "        if (searchTerm.length >= 1) {";
echo "            $.ajax({";
echo "                url: 'select_metais.php',";
echo "                type: 'GET',";
echo "                data: {";
echo "                    search: searchTerm,";
echo "                    materialId: selectedMaterialId";
echo "                },";
echo "                success: function(response) {";
echo "                    $('#materialDropdown').html(response);";
echo "                    selectedMaterialId = $('#materialDropdown').find(':selected').data('material-id');";
echo "                    $('#IdmaterialInput').text(selectedMaterialId);";//18 ";
echo "                    $('#Idmaterial_').val(selectedMaterialId);";
echo "                    $('#idMaterial').text(selectedMaterialId);";
echo "                    $('#materialIdInput').text(selectedMaterialId);";
echo "                    $('#Idmaterial').val(selectedMaterialId);";
echo "                    $('#secreto').val(selectedMaterialId);";
echo "                },";
echo "                error: function(jqXHR, textStatus, errorThrown) {";
echo "                    console.log(textStatus, errorThrown);";
echo "                }";
echo "            });";
echo "        } else {";
echo "            $('#IdmaterialInput').val('');"; // aqui acontece ";
echo "            $('#Idmaterial_').val('');";
echo "            $('#materialDropdown').empty();";
echo "            $('#idMaterial').text(''); ";// Limpar o ID do material no formulário quando a pesquisa está vazia";
echo "        }";
echo "    });";
echo "    $('#material').keypress(function(event) {";
echo "        if (event.which === 13) {"; // Verifica se a tecla pressionada foi Enter";
echo "            $(this).text(selectedMaterialId);";
echo "        }";
echo "    });";
echo "    $('#material').blur(function() {";
echo "        $(this).text(selectedMaterialId);";
echo "    });";
echo "});";

echo "</script>";
?>