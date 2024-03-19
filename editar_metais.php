<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<!DOCTYPE html>
<html>
<head>
    <title>Registro Geral de Material</title>
    <style>
        table {
            width: 100%;
            border-collapse: separate;
        }
        td, th {
            text-align: center;
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f0f0f0;
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        </style>
</head>
<body>
    <h1>Lembre de Apertar ENTER para salvar !!</h1>
    <table id="tabela"> 
        <tr>
            <th>Amostra</th>
            <th>Fornecedor</th>
            <th>C_min</th>
            <th>Mn</th>
<th>P</th>
<th>S</th>
<th>Si</th>
<th>Cr</th>
<th>Ni</th>
<th>Mo</th>
<th>Cu</th>
<th>N</th>
<th>Al</th>
<th>V</th>
<th>W</th>

<th>Co</th>
<th>Ti</th>
<th>Pb</th>
<th>B</th>
<th>Ca</th>
<th>Mg</th>
<th>Ce</th>
<th>Zr</th>
<th>Ta</th>
<th>Sn</th>

<th>Lim_Res</th>
<th>Lim_Esc</th>
<th>Alongam</th>
<th>Red_Are</th>

<th>Dur_Bri</th>
<th>Dur_Roc_C</th>
<th>Dur_Roc_A</th>
<th>Dur_Vics</th>

<th>Dur_BriN</th>
<th>Dur_RocN_C</th>
<th>Dur_RocN_A</th>
<th>Dur_VicN</th>

<th>Dur_BriS</th>
<th>Dur_RocS_C</th>
<th>Dur_RocS_A</th>
<th>Dur_VicS</th>

<th>Imp_Charpy</th>

<th>Camada_End</th>


    </tr>

    <?php
    // Conexão com o banco de dados
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "material";

    // Criar conexão
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Verificar conexão
    if ($conn->connect_error) {
        die("Falha na conexão: " . $conn->connect_error);
    }

    // Consulta SQL para selecionar todos os registros
    $sql = "SELECT * FROM `especificacao` ORDER BY `amostra` DESC;";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Output dos dados em formato de tabela
        while ($row = $result->fetch_assoc()) {
            
            echo "<tr>";
        echo '<td rowspan="2" style="vertical-align: middle; text-align: center;" contenteditable="true">' . $row['amostra'] . '</td>';
        echo '<td rowspan="2" style="vertical-align: middle; text-align: center;" contenteditable="true">' . $row['fornecedor'] . '</td>';     
        echo '<td contenteditable="true">' . $row['C_min'] . '</td>';
    echo '<td contenteditable="true">' . $row["Mn_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["P_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["S_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Si_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Cr_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Ni_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Mo_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Cu_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["N_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Al_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["V_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["W_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Co_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Ti_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Pb_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["B_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Ca_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Mg_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Ce_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Zr_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Ta_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Sn_min"] . '</td>';

    echo '<td contenteditable="true">' . $row["Limite_Resistencia_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Limite_Escoamento_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Alongamento_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Reducao_Area_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Dureza_Brinell_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Dureza_Rockwell_C_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Dureza_Rockwell_A_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Dureza_Vickers_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Dureza_BrinellN_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Dureza_RockwellN_C_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Dureza_RockwellN_A_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Dureza_VickersN_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Dureza_BrinellS_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Dureza_RockwellS_C_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Dureza_RockwellS_A_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Dureza_VickersS_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Impacto_Charpy_min"] . '</td>';
    echo '<td contenteditable="true">' . $row["Camada_Endurecida_min"] . '</td>';


                echo "</tr>";
        
                // Segunda linha para os valores máximos
                echo "<tr>";
            
                echo '<td contenteditable="true">' . $row["C_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Mn_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["P_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["S_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Si_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Cr_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Ni_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Mo_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Cu_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["N_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Al_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["V_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["W_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Co_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Ti_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Pb_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["B_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Ca_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Mg_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Ce_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Zr_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Ta_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Sn_max"] . '</td>';
                

                echo '<td contenteditable="true">' . $row["Limite_Resistencia_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Limite_Escoamento_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Alongamento_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Reducao_Area_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Dureza_Brinell_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Dureza_Rockwell_C_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Dureza_Rockwell_A_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Dureza_Vickers_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Dureza_BrinellN_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Dureza_RockwellN_C_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Dureza_RockwellN_A_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Dureza_VickersN_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Dureza_BrinellS_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Dureza_RockwellS_C_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Dureza_RockwellS_A_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Dureza_VickersS_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Impacto_Charpy_max"] . '</td>';
                echo '<td contenteditable="true">' . $row["Camada_Endurecida_max"] . '</td>';
                
                
                echo "</tr>";
    }};
    ?>
    </table>


    <script src='https://code.jquery.com/jquery-3.6.0.min.js'></script> 
    <script>
        $(document).ready(function() {
            $('#tabela td[contenteditable="true"]').blur(function() {
                var conteudoAnterior = $(this).text().trim();
                $(this).html('<input type="text" value="' + conteudoAnterior + '">');
                $(this).children('input').focus();
                $(this).children('input').blur(function() {
                    var novoConteudo = $(this).val().trim();
                    var novoConteudoEscapado = htmlspecialchars(novoConteudo);
                    var campo = $(this).closest('td').index();
                    var linha = $(this).closest('tr').index();
                    $.ajax({
                    url: 'salvar_metais.php',
                    type: 'POST',
                    data: {
                        linha: linha,
                        campo: campo,
                        novoValor: novoConteudoEscapado,
                        amostra: $('tr').eq(linha).find('td').eq(0).text().trim()
                    },
                    success: function(response) {
                        console.log('Dados salvos com sucesso!');
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error('Erro ao salvar dados:', textStatus, errorThrown);
                    }
                });
                });
            });
        });
    </script> 
</body> 
</html>