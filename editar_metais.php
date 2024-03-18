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
    <table>
        <tr>
            <th>Amostra</th>
            <th>Fornecedor</th>
            <th>C_min</th>
<th>Mn_min</th>
<th>P_min</th>
<th>S_min</th>
<th>Si_min</th>
<th>Cr_min</th>
<th>Ni_min</th>
<th>Mo_min</th>
<th>Cu_min</th>
<th>N_min</th>
<th>Al_min</th>
<th>V_min</th>
<th>W_min</th>
<th>C_max</th>
<th>Mn_max</th>
<th>P_max</th>
<th>S_max</th>
<th>Si_max</th>
<th>Cr_max</th>
<th>Ni_max</th>
<th>Mo_max</th>
<th>Cu_max</th>
<th>N_max</th>
<th>Al_max</th>
<th>V_max</th>
<th>W_max</th>
<th>Co_min</th>
<th>Ti_min</th>
<th>Pb_min</th>
<th>B_min</th>
<th>Ca_min</th>
<th>Mg_min</th>
<th>Ce_min</th>
<th>Zr_min</th>
<th>Ta_min</th>
<th>Sn_min</th>
<th>Co_max</th>
<th>Ti_max</th>
<th>Pb_max</th>
<th>B_max</th>
<th>Mg_max</th>
<th>Ce_max</th>
<th>Zr_max</th>
<th>Ta_max</th>
<th>Sn_max</th>
<th>Limite_Resistencia_min</th>
<th>Limite_Escoamento_min</th>
<th>Alongamento_min</th>
<th>Reducao_Area_min</th>
<th>Limite_Resistencia_max</th>
<th>Limite_Escoamento_max</th>
<th>Alongamento_max</th>
<th>Reducao_Area_max</th>
<th>Dureza_Brinell_min</th>
<th>Dureza_Rockwell_C_min</th>
<th>Dureza_Rockwell_A_min</th>
<th>Dureza_Vickers_min</th>
<th>Dureza_Brinell_max</th>
<th>Dureza_Rockwell_C_max</th>
<th>Dureza_Rockwell_A_max</th>
<th>Dureza_Vickers_max</th>
<th>Dureza_BrinellN_min</th>
<th>Dureza_RockwellN_C_min</th>
<th>Dureza_RockwellN_A_min</th>
<th>Dureza_VickersN_min</th>
<th>Dureza_BrinellN_max</th>
<th>Dureza_RockwellN_C_max</th>
<th>Dureza_RockwellN_A_max</th>
<th>Dureza_VickersN_max</th>
<th>Dureza_BrinellS_min</th>
<th>Dureza_RockwellS_C_min</th>
<th>Dureza_RockwellS_A_min</th>
<th>Dureza_VickersS_min</th>
<th>Dureza_BrinellS_max</th>
<th>Dureza_RockwellS_C_max</th>
<th>Dureza_RockwellS_A_max</th>
<th>Dureza_VickersS_max</th>
<th>Impacto_Charpy_min</th>
<th>Impacto_Charpy_max</th>
<th>Camada_Endurecida_min</th>
<th>Camada_Endurecida_max</th>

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
        echo "<td>" . $row['amostra'] . "</td>";
        echo "<td>" . $row['fornecedor'] . "</td>";
        echo "<td>" . $row['C_min'] . "</td>";
            echo "<td>" . $row["Mn_min"] . "</td>";
            echo "<td>" . $row["P_min"] . "</td>";
            echo "<td>" . $row["S_min"] . "</td>";
            echo "<td>" . $row["Si_min"] . "</td>";
            echo "<td>" . $row["Cr_min"] . "</td>";
            echo "<td>" . $row["Ni_min"] . "</td>";
            echo "<td>" . $row["Mo_min"] . "</td>";
            echo "<td>" . $row["Cu_min"] . "</td>";
            echo "<td>" . $row["N_min"] . "</td>";
            echo "<td>" . $row["Al_min"] . "</td>";
            echo "<td>" . $row["V_min"] . "</td>";
            echo "<td>" . $row["W_min"] . "</td>";
            echo "<td>" . $row["C_max"] . "</td>";
            echo "<td>" . $row["Mn_max"] . "</td>";
            echo "<td>" . $row["P_max"] . "</td>";
            echo "<td>" . $row["S_max"] . "</td>";
            echo "<td>" . $row["Si_max"] . "</td>";
            echo "<td>" . $row["Cr_max"] . "</td>";
            echo "<td>" . $row["Ni_max"] . "</td>";
            echo "<td>" . $row["Mo_max"] . "</td>";
            echo "<td>" . $row["Cu_max"] . "</td>";
            echo "<td>" . $row["N_max"] . "</td>";
            echo "<td>" . $row["Al_max"] . "</td>";
            echo "<td>" . $row["V_max"] . "</td>";
            echo "<td>" . $row["W_max"] . "</td>";
            echo "<td>" . $row["Co_min"] . "</td>";
            echo "<td>" . $row["Ti_min"] . "</td>";
            echo "<td>" . $row["Pb_min"] . "</td>";
            echo "<td>" . $row["B_min"] . "</td>";
            echo "<td>" . $row["Ca_min"] . "</td>";
            echo "<td>" . $row["Mg_min"] . "</td>";
            echo "<td>" . $row["Ce_min"] . "</td>";
            echo "<td>" . $row["Zr_min"] . "</td>";
            echo "<td>" . $row["Ta_min"] . "</td>";
            echo "<td>" . $row["Sn_min"] . "</td>";
            echo "<td>" . $row["Co_max"] . "</td>";
            echo "<td>" . $row["Ti_max"] . "</td>";
            echo "<td>" . $row["Pb_max"] . "</td>";
            echo "<td>" . $row["B_max"] . "</td>";
            echo "<td>" . $row["Mg_max"] . "</td>";
            echo "<td>" . $row["Ce_max"] . "</td>";
            echo "<td>" . $row["Zr_max"] . "</td>";
            echo "<td>" . $row["Ta_max"] . "</td>";
            echo "<td>" . $row["Sn_max"] . "</td>";
            echo "<td>" . $row["Limite_Resistencia_min"] . "</td>";
            echo "<td>" . $row["Limite_Escoamento_min"] . "</td>";
            echo "<td>" . $row["Alongamento_min"] . "</td>";
            echo "<td>" . $row["Reducao_Area_min"] . "</td>";
            echo "<td>" . $row["Limite_Resistencia_max"] . "</td>";
            echo "<td>" . $row["Limite_Escoamento_max"] . "</td>";
            echo "<td>" . $row["Alongamento_max"] . "</td>";
            echo "<td>" . $row["Reducao_Area_max"] . "</td>";
            echo "<td>" . $row["Dureza_Brinell_min"] . "</td>";
            echo "<td>" . $row["Dureza_Rockwell_C_min"] . "</td>";
            echo "<td>" . $row["Dureza_Rockwell_A_min"] . "</td>";
            echo "<td>" . $row["Dureza_Vickers_min"] . "</td>";
            echo "<td>" . $row["Dureza_Brinell_max"] . "</td>";
            echo "<td>" . $row["Dureza_Rockwell_C_max"] . "</td>";
            echo "<td>" . $row["Dureza_Rockwell_A_max"] . "</td>";
            echo "<td>" . $row["Dureza_Vickers_max"] . "</td>";
            echo "<td>" . $row["Dureza_BrinellN_min"] . "</td>";
            echo "<td>" . $row["Dureza_RockwellN_C_min"] . "</td>";
            echo "<td>" . $row["Dureza_RockwellN_A_min"] . "</td>";
            echo "<td>" . $row["Dureza_VickersN_min"] . "</td>";
            echo "<td>" . $row["Dureza_BrinellN_max"] . "</td>";
            echo "<td>" . $row["Dureza_RockwellN_C_max"] . "</td>";
            echo "<td>" . $row["Dureza_RockwellN_A_max"] . "</td>";
            echo "<td>" . $row["Dureza_VickersN_max"] . "</td>";
            echo "<td>" . $row["Dureza_BrinellS_min"] . "</td>";
            echo "<td>" . $row["Dureza_RockwellS_C_min"] . "</td>";
            echo "<td>" . $row["Dureza_RockwellS_A_min"] . "</td>";
            echo "<td>" . $row["Dureza_VickersS_min"] . "</td>";
            echo "<td>" . $row["Dureza_BrinellS_max"] . "</td>";
            echo "<td>" . $row["Dureza_RockwellS_C_max"] . "</td>";
            echo "<td>" . $row["Dureza_RockwellS_A_max"] . "</td>";
            echo "<td>" . $row["Dureza_VickersS_max"] . "</td>";
            echo "<td>" . $row["Impacto_Charpy_min"] . "</td>";
            echo "<td>" . $row["Impacto_Charpy_max"] . "</td>";
            echo "<td>" . $row["Camada_Endurecida_min"] . "</td>";
            echo "<td>" . $row["Camada_Endurecida_max"] . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='100'>0 resultados</td></tr>";
    }

    $conn->close();
    ?>
</table>
</body>
</html>
            