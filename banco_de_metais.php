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
         td {
            flex box-sizing: 1;
            text-align:  left;
            font-size: 20px;
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            text-align: center;
            height: 20px;

        }
        th {
            background-color: #f                                                                                                                                             2f2f2;
            font-size: 20px;
            font-weight: bold;
            color: #333; /* cor do texto */
            background-color: #f0f0f0; /* cor de fundo */
            padding: 5px;
            text-align: center;
            height: 20px;
       
    min-width: 30px; /* Largura mínima de 30 pixels */
    width: auto; /* Define a largura como automática para se ajustar ao conteúdo */
}

            
            
        
        tr:nth-child(even) {
            background-color: #f2f2f2;
            

        }
        tr:hover {
            background-color: #ddd;
            
        }
                .cabecalho {
    position: sticky;
    top: 0;
    background-color: white; /* Fundo branco para não ficar transparente */
    z-index: 1000; /* Para manter-se acima dos outros elementos */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Opcional: um sombreamento suave */
}
h1 {
    position: sticky;
    top: 60px;
    background-color: white;
    z-index: 900;
    padding: 10px 0;
}
.barra-pesquisa-minimalista {
    position: fixed;
    top: 70px;
    right: 20px;
    z-index: 1000;
    display: flex;
    align-items: center;
    background-color: #1e1e1e;
    border: 1px solid #444;
    border-radius: 8px;
    padding: 6px 10px;
    width: 240px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.4);
}

.barra-pesquisa-minimalista input {
    background: transparent;
    border: none;
    outline: none;
    color: #eee;
    font-size: 14px;
    flex-grow: 1;
    padding-left: 8px;
}

.barra-pesquisa-minimalista input::placeholder {
    color: #777;
}

.barra-pesquisa-minimalista .icone-lupa {
    color: #aaa;
    font-size: 16px;
}
.barra-pesquisa-minimalista {
    position: fixed;
    top: 70px;
    right: 20px;
    z-index: 1000;
    display: flex;
    align-items: center;
    background-color: #1e1e1e;
    border: 1px solid #444;
    border-radius: 8px;
    padding: 6px 10px;
    width: 240px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.4);
}

.barra-pesquisa-minimalista input {
    background: transparent;
    border: none;
    outline: none;
    color: #eee;
    font-size: 14px;
    flex-grow: 1;
    padding-left: 8px;
}

.barra-pesquisa-minimalista input::placeholder {
    color: #777;
}

.barra-pesquisa-minimalista .icone-lupa {
    color: #aaa;
    font-size: 16px;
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
        <tr>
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

        </tr>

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
