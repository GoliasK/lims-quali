<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<!DOCTYPE html>
<html>
<head>
    <title>Registro Geral de Material</title>
    <style>
    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #1e1e1e;
        color: #eee;
        font-family: Arial, sans-serif;
        margin-top: 20px;
    }
    th, td {
        padding: 10px;
        text-align: center;
        border: 1px solid #444;
        font-size: 14px;
    }
    th {
        background-color: #535353ff;
        color:rgb(0, 0, 0);
        font-weight: bold;
        white-space: nowrap;
        text-overflow: ellipsis;
        overflow: hidden;
    }
    tr:nth-child(even) {
        background-color: #2b2b2b;
    }
    tr:hover {
        background-color: #333;
    }


    </style>
</head>
<body>
    <h1>Banco de Materiais</h1>
    <form class="barra-pesquisa-minimalista">
    <span class="icone-lupa">🔍</span>
    <input type="text" id="filtro" placeholder="Buscar amostra...">
</form>

    <table id="tabela">
        <thead><tr>
    <th>Amostra</th>
            <th>Fornecedor</th>
            <th>Id</th>
            <th>Versão</th>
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

        </tr></thead>

        <?php
        // Conexão com o banco de dados
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "material";

        // Criar a conexão
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Verificar conexão
        if ($conn->connect_error) {
            die("Falha na conexão: " . $conn->connect_error);
        }

        // Consulta SQL para selecionar todos os registros
        $sql = "SELECT * FROM `especificacao` ORDER BY `versao` DESC;";
        $result = $conn->query($sql);

        if ($result->num_rows> 0) {
         // Output dos dados em formato de tabela
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo '<td rowspan="2" style="vertical-align: middle; text-align: center;">' . $row['amostra'] . '</td>';
        echo '<td rowspan="2" style="vertical-align: middle; text-align: center;">' . $row['fornecedor'] . '</td>';
        echo '<td rowspan="2" style="vertical-align: middle; text-align: center;">' . $row['CODM'] . '</td>';
        echo '<td rowspan="2" style="vertical-align: middle; text-align: center;">' . $row['versao'] . '</td>';
        echo '<td>' . $row['C_min'] . '</td>';
        echo '<td>' . $row["Mn_min"] . '</td>';
        echo '<td>' . $row["P_min"] . '</td>';
        echo '<td>' . $row["S_min"] . '</td>';
        echo '<td>' . $row["Si_min"] . '</td>';
        echo '<td>' . $row["Cr_min"] . '</td>';
        echo '<td>' . $row["Ni_min"] . '</td>';
        echo '<td>' . $row["Mo_min"] . '</td>';
        echo '<td>' . $row["Cu_min"] . '</td>';
        echo '<td>' . $row["N_min"] . '</td>';
        echo '<td>' . $row["Al_min"] . '</td>';
        echo '<td>' . $row["V_min"] . '</td>';
        echo '<td>' . $row["W_min"] . '</td>';

        echo '<td>' . $row["Co_min"] . '</td>';
        echo '<td>' . $row["Ti_min"] . '</td>';
        echo '<td>' . $row["Pb_min"] . '</td>';
        echo '<td>' . $row["B_min"] . '</td>';
        echo '<td>' . $row["Ca_min"] . '</td>';
        echo '<td>' . $row["Mg_min"] . '</td>';
        echo '<td>' . $row["Ce_min"] . '</td>';
        echo '<td>' . $row["Zr_min"] . '</td>';
        echo '<td>' . $row["Ta_min"] . '</td>';
        echo '<td>' . $row["Sn_min"] . '</td>';

        echo '<td>' . $row["Limite_Resistencia_min"] . '</td>';
        echo '<td>' . $row["Limite_Escoamento_min"] . '</td>';
        echo '<td>' . $row["Alongamento_min"] . '</td>';
        echo '<td>' . $row["Reducao_Area_min"] . '</td>';
        
    echo '<td>' . $row["Dureza_Brinell_min"] . '</td>';
    echo '<td>' . $row["Dureza_Rockwell_C_min"] . '</td>';
    echo '<td>' . $row["Dureza_Rockwell_A_min"] . '</td>';
    echo '<td>' . $row["Dureza_Vickers_min"] . '</td>';
    echo '<td>' . $row["Dureza_BrinellN_min"] . '</td>';
    echo '<td>' . $row["Dureza_RockwellN_C_min"] . '</td>';
    echo '<td>' . $row["Dureza_RockwellN_A_min"] . '</td>';
    echo '<td>' . $row["Dureza_VickersN_min"] . '</td>';
    echo '<td>' . $row["Dureza_BrinellS_min"] . '</td>';
    echo '<td>' . $row["Dureza_RockwellS_C_min"] . '</td>';
    echo '<td>' . $row["Dureza_RockwellS_A_min"] . '</td>';
    echo '<td>' . $row["Dureza_VickersS_min"] . '</td>';
    echo '<td>' . $row["Impacto_Charpy_min"] . '</td>';
    echo '<td>' . $row["Camada_Endurecida_min"] . '</td>';


                echo "</tr>";
        
                // Segunda linha para os valores máximos
                echo "<tr>";
            
                echo '<td>' . $row["C_max"] . '</td>';
                echo '<td>' . $row["Mn_max"] . '</td>';
                echo '<td>' . $row["P_max"] . '</td>';
                echo '<td>' . $row["S_max"] . '</td>';
                echo '<td>' . $row["Si_max"] . '</td>';
                echo '<td>' . $row["Cr_max"] . '</td>';
                echo '<td>' . $row["Ni_max"] . '</td>';
                echo '<td>' . $row["Mo_max"] . '</td>';
                echo '<td>' . $row["Cu_max"] . '</td>';
                echo '<td>' . $row["N_max"] . '</td>';
                echo '<td>' . $row["Al_max"] . '</td>';
                echo '<td>' . $row["V_max"] . '</td>';
                echo '<td>' . $row["W_max"] . '</td>';
                echo '<td>' . $row["Co_max"] . '</td>';
                echo '<td>' . $row["Ti_max"] . '</td>';
                echo '<td>' . $row["Pb_max"] . '</td>';
                echo '<td>' . $row["B_max"] . '</td>';
                echo '<td>' . $row["Ca_max"] . '</td>';
                echo '<td>' . $row["Mg_max"] . '</td>';
                echo '<td>' . $row["Ce_max"] . '</td>';
                echo '<td>' . $row["Zr_max"] . '</td>';
                echo '<td>' . $row["Ta_max"] . '</td>';
                echo '<td>' . $row["Sn_max"] . '</td>';
                

                echo '<td>' . $row["Limite_Resistencia_max"] . '</td>';
                echo '<td>' . $row["Limite_Escoamento_max"] . '</td>';
                echo '<td>' . $row["Alongamento_max"] . '</td>';
                echo '<td>' . $row["Reducao_Area_max"] . '</td>';
                echo '<td>' . $row["Dureza_Brinell_max"] . '</td>';
                echo '<td>' . $row["Dureza_Rockwell_C_max"] . '</td>';
                echo '<td>' . $row["Dureza_Rockwell_A_max"] . '</td>';
                echo '<td>' . $row["Dureza_Vickers_max"] . '</td>';
                echo '<td>' . $row["Dureza_BrinellN_max"] . '</td>';
                echo '<td>' . $row["Dureza_RockwellN_C_max"] . '</td>';
                echo '<td>' . $row["Dureza_RockwellN_A_max"] . '</td>';
                echo '<td>' . $row["Dureza_VickersN_max"] . '</td>';
                echo '<td>' . $row["Dureza_BrinellS_max"] . '</td>';
                echo '<td>' . $row["Dureza_RockwellS_C_max"] . '</td>';
                echo '<td>' . $row["Dureza_RockwellS_A_max"] . '</td>';
                echo '<td>' . $row["Dureza_VickersS_max"] . '</td>';
                echo '<td>' . $row["Impacto_Charpy_max"] . '</td>';
                echo '<td>' . $row["Camada_Endurecida_max"] . '</td>';
                
                
                echo "</tr>";
    }};
    ?>
    </table>
    </body> 
    <script>
    document.getElementById('filtro').addEventListener('keyup', function () {
        const filtro = this.value.toUpperCase();
        const linhas = document.querySelectorAll('#tabela tbody tr');

        linhas.forEach(function (linha) {
            const textoLinha = linha.textContent.toUpperCase();
            linha.style.display = textoLinha.includes(filtro) ? '' : 'none';
        });
    });
</script>

</html>
