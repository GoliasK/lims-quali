<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php
// Inclua o arquivo de conexão com o banco de dados
require_once "conectorM.php";
echo "<header class='cabecalho'>";
echo     "<nav class='cabecalho__menu'>";
echo     "<a class='cabecalho__menu__link' href='banco_de_metais.html'> Banco dos Metais</a>";
echo "<form method='post' action='process_edits_metais.php'>"; // Adicione um formulário e especifique a ação e o método
// Verifique se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verifique se o campo numeroversao foi enviado
    if(isset($_POST['numeroversao'])) {
        // Receba o valor do campo numeroversao do formulário
        $numeroversao = $_POST['numeroversao'];

        $sql = "SELECT * 
        FROM especificacao 
        WHERE versao = (
            SELECT MAX(versao) 
            FROM especificacao 
            WHERE CODM = '$numeroversao'
        );";

       // Executar a consulta SQL usando a conexão previamente estabelecida
       $result = mysqli_query($conn, $sql);
       $conn->close();
       // Verificar se a consulta retornou algum resultado
       if ($result && mysqli_num_rows($result) > 0) {
           // Iterar sobre os resultados da consulta


           while ($row = $result->fetch_assoc()) {


echo <<<'CSS'
<style>
:root  {
  --primary: #2563eb;         /* azul principal */
  --primary-dark: #1e3a8a;
  --surface: #ffffff;         /* fundo dos cards */
  --background: #f1f5f9;      /* fundo geral */
  --border: #e2e8f0;
  --text: #1f2937;
  --radius: 8px;
  --shadow: 0 2px 6px rgba(0,0,0,0.1);
}

body {
  background: var(--background);
  color: var(--text);
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  padding: 24px;
}

/* Títulos */
h2 {
  color: var(--primary-dark);
  font-size: 1.2rem;
  margin: 10px 0;
  text-align: center;
}

/* Container das tabelas como cards */
.tabela-container {
  background: var(--surface);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  padding: 16px;
  margin: 16px auto;
  display: inline-block;
  min-width: 90%;
}

/* Tabelas leves */
table {
  width: 100%;
  border-collapse: collapse;
}
td {
  padding: 6px 10px;
  font-size: 0.9rem;
  vertical-align: middle;
}
td:first-child {
  font-weight: 500;
  color: var(--primary-dark);
}

/* Inputs modernos */
input[type="text"],
input[type="number"] {
  width: 100px;
  padding: 6px 8px;
  border: 1px solid var(--border);
  border-radius: var(--radius);
  background: #fff;
  font-size: 0.9rem;
  color: var(--text);
  box-shadow: inset 0 1px 2px rgba(0,0,0,0.05);
  transition: all 0.2s;
}
input[type="text"]:focus,
input[type="number"]:focus {
  border-color: var(--primary);
  outline: none;
  box-shadow: 0 0 0 3px rgba(37,99,235,0.2);
}

/* Botão moderno */
input[type="submit"] {
  background: var(--primary);
  color: #fff;
  padding: 10px 20px;
  border: none;
  border-radius: var(--radius);
  font-size: 1rem;
  cursor: pointer;
  display: block;
  margin: 24px auto 0 auto;
  transition: background 0.3s ease;
}
input[type="submit"]:hover {
  background: var(--primary-dark);
}
</style>
CSS;
            // Iterar sobre os resultados da consulta
echo "<div class='tabela-container'>";
echo "<h2>Análise ou Ensaios</h2>";

echo "<tr>";
echo "<td>CODM: </td>";
echo "<td><input type='text' name='CODM' value='" . $row["CODM"] . "'></td>";

echo "<tr>";
echo "<td> Versão: </td>";
echo "<td><input type='text' name='versao' value='" . $row["versao"] . "'> </td>";

echo "<tr>";
echo "<td> Amostra: </td>";
echo "<td><input type='text' name='amostra' value='" . $row["amostra"] . "'> </td>";

echo "<tr>";
echo "<td>fornecedor: </td>";
echo "<td><input type='text' name='fornecedor' value='" . $row["fornecedor"] . "'></td>";
echo "</tr>";
echo "</tr>";
}

echo "</tbody>";
echo "</table>";
echo "</div>";

// Segunda tabela
echo "<div class='tabela-container'>";
echo "<h2>Composição (% peso)</h2>";
echo "<table style='float: left;'>";
echo "<tbody>";

// Reinicie o resultado e itere novamente para a segunda tabela
mysqli_data_seek($result, 0);
while ($row = $result->fetch_assoc()) {
    echo "<tr>";

    echo "<td>C_min: </td>";
    echo "<td><input type='text' name='C_min' value='" . $row["C_min"] . "'></td>";
    
    echo "<td>Mn_min: </td>";
    echo "<td><input type='text' name='Mn_min' value='" . $row["Mn_min"] . "'></td>";
    
    echo "<td>P_min: </td>";
    echo "<td><input type='text' name='P_min' value='" . $row["P_min"] . "'></td>";
    
    echo "<td>S_min: </td>";
    echo "<td><input type='text' name='S_min' value='" . $row["S_min"] . "'></td>";
    
    echo "<td>Si_min: </td>";
    echo "<td><input type='text' name='Si_min' value='" . $row["Si_min"] . "'></td>";
    
    echo "<td>Cr_min: </td>";
    echo "<td><input type='text' name='Cr_min' value='" . $row["Cr_min"] . "'></td>";
    
    echo "<td>Ni_min: </td>";
    echo "<td><input type='text' name='Ni_min' value='" . $row["Ni_min"] . "'></td>";
    
    echo "<td>Mo_min: </td>";
    echo "<td><input type='text' name='Mo_min' value='" . $row["Mo_min"] . "'></td>";
    
    echo "<td>Cu_min: </td>";
    echo "<td><input type='text' name='Cu_min' value='" . $row["Cu_min"] . "'></td>";
    
    echo "<td>N_min: </td>";
    echo "<td><input type='text' name='N_min' value='" . $row["N_min"] . "'></td>";
    
    echo "<td>Al_min: </td>";
    echo "<td><input type='text' name='Al_min' value='" . $row["Al_min"] . "'></td>";
    
    echo "<td>V_min: </td>";
    echo "<td><input type='text' name='V_min' value='" . $row["V_min"] . "'></td>";

    echo "<td>W_min: </td>";
    echo "<td><input type='text' name='W_min' value='" . $row["W_min"] . "'></td>";
    
   echo "</tr>";
    
}

echo "</tbody>";
echo "</table>";
echo "</div>";

// Segunda tabela
echo "<div class='tabela-container'>";

echo "<table style='float: left;'>";
echo "<tbody>";

// Reinicie o resultado e itere novamente para a segunda tabela
mysqli_data_seek($result, 0);
while ($row = $result->fetch_assoc()) {
    echo "<tr>";

    echo "<td>C_max: </td>";
    echo "<td><input type='text' name='C_max' value='" . $row["C_max"] . "'></td>";
    
    echo "<td>Mn_max: </td>";
    echo "<td><input type='text' name='Mn_max' value='" . $row["Mn_max"] . "'></td>";
    
    echo "<td>P_max: </td>";
    echo "<td><input type='text' name='P_max' value='" . $row["P_max"] . "'></td>";
    
    echo "<td>S_max: </td>";
    echo "<td><input type='text' name='S_max' value='" . $row["S_max"] . "'></td>";
    
    echo "<td>Si_max: </td>";
    echo "<td><input type='text' name='Si_max' value='" . $row["Si_max"] . "'></td>";
    
    echo "<td>Cr_max: </td>";
    echo "<td><input type='text' name='Cr_max' value='" . $row["Cr_max"] . "'></td>";
    
    echo "<td>Ni_max: </td>";
    echo "<td><input type='text' name='Ni_max' value='" . $row["Ni_max"] . "'></td>";
    
    echo "<td>Mo_max: </td>";
    echo "<td><input type='text' name='Mo_max' value='" . $row["Mo_max"] . "'></td>";
    
    echo "<td>Cu_max: </td>";
    echo "<td><input type='text' name='Cu_max' value='" . $row["Cu_max"] . "'></td>";
    
    echo "<td>N_max: </td>";
    echo "<td><input type='text' name='N_max' value='" . $row["N_max"] . "'></td>";
    
    echo "<td>Al_max: </td>";
    echo "<td><input type='text' name='Al_max' value='" . $row["Al_max"] . "'></td>";
    
    echo "<td>V_max: </td>";
    echo "<td><input type='text' name='V_max' value='" . $row["V_max"] . "'></td>"; 

    echo "<td>W_max: </td>";
    echo "<td><input type='text' name='W_max' value='" . $row["W_max"] . "'></td>";
    

    
}

echo "</tbody>";
echo "</table>";
echo "</div>";

// Segunda tabela
echo "<div class='tabela-container'>";
echo "<h2>Composição (% peso)</h2>";
echo "<table style='float: left;'>";
echo "<tbody>";

// Reinicie o resultado e itere novamente para a segunda tabela
mysqli_data_seek($result, 0);
while ($row = $result->fetch_assoc()) {
    echo "<tr>";

    echo "<td>Co_min: </td>";
    echo "<td><input type='text' name='Co_min' value='" . $row["Co_min"] . "'></td>";
    
    echo "<td>Ti_min: </td>";
    echo "<td><input type='text' name='Ti_min' value='" . $row["Ti_min"] . "'></td>";
    
    echo "<td>Pb_min: </td>";
    echo "<td><input type='text' name='Pb_min' value='" . $row["Pb_min"] . "'></td>";
    
    echo "<td>B_min: </td>";
    echo "<td><input type='text' name='B_min' value='" . $row["B_min"] . "'></td>";
    
    echo "<td>Ca_min: </td>";
    echo "<td><input type='text' name='Ca_min' value='" . $row["Ca_min"] . "'></td>";
    
    echo "<td>Mg_min: </td>";
    echo "<td><input type='text' name='Mg_min' value='" . $row["Mg_min"] . "'></td>";
    
    echo "<td>Ce_min: </td>";
    echo "<td><input type='text' name='Ce_min' value='" . $row["Ce_min"] . "'></td>";
    
    echo "<td>Zr_min: </td>";
    echo "<td><input type='text' name='Zr_min' value='" . $row["Zr_min"] . "'></td>";
    
    echo "<td>Ta_min: </td>";
    echo "<td><input type='text' name='Ta_min' value='" . $row["Ta_min"] . "'></td>";
    
    echo "<td>Sn_min: </td>";
    echo "<td><input type='text' name='Sn_min' value='" . $row["Sn_min"] . "'></td>";
    

    
    echo "</tr>";
    
}

echo "</tbody>";
echo "</table>";
echo "</div>";

// Segunda tabela
echo "<div class='tabela-container'>";
echo "<table style='float: left;'>";
echo "<tbody>";

// Reinicie o resultado e itere novamente para a segunda tabela
mysqli_data_seek($result, 0);
while ($row = $result->fetch_assoc()) {
    echo "<tr>";

    echo "<td>Co_max: </td>";
    echo "<td><input type='text' name='Co_max' value='" . $row["Co_max"] . "'></td>";
    
    echo "<td>Ti_max: </td>";
    echo "<td><input type='text' name='Ti_max' value='" . $row["Ti_max"] . "'></td>";
    
    echo "<td>Pb_max: </td>";
    echo "<td><input type='text' name='Pb_max' value='" . $row["Pb_max"] . "'></td>";
    
    echo "<td>B_max: </td>";
    echo "<td><input type='text' name='B_max' value='" . $row["B_max"] . "'></td>";
    
    echo "<td>Ca_max: </td>";
    echo "<td><input type='text' name='Ca_max' value='" . $row["Ca_max"] . "'></td>";
    
    echo "<td>Mg_max: </td>";
    echo "<td><input type='text' name='Mg_max' value='" . $row["Mg_max"] . "'></td>";
    
    echo "<td>Ce_max: </td>";
    echo "<td><input type='text' name='Ce_max' value='" . $row["Ce_max"] . "'></td>";
    
    echo "<td>Zr_max: </td>";
    echo "<td><input type='text' name='Zr_max' value='" . $row["Zr_max"] . "'></td>";
    
    echo "<td>Ta_max: </td>";
    echo "<td><input type='text' name='Ta_max' value='" . $row["Ta_max"] . "'></td>";
    
    echo "<td>Sn_max: </td>";
    echo "<td><input type='text' name='Sn_max' value='" . $row["Sn_max"] . "'></td>";

    
    echo "</tr>";
    
}

echo "</tbody>";
echo "</table>";
echo "</div>";

// Segunda tabela
echo "<div class='tabela-container'>";
echo "<h2>Ensaio de Tração</h2>";
echo "<table style='float: left;'>";
echo "<tbody>";

// Reinicie o resultado e itere novamente para a segunda tabela
mysqli_data_seek($result, 0);
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    
    echo "<td>Limite_Resistencia_min: </td>";
    echo "<td><input type='text' name='Limite_Resistencia_min' value='" . $row["Limite_Resistencia_min"] . "'></td>";
    
    echo "<td>Limite_Escoamento_min: </td>";
    echo "<td><input type='text' name='Limite_Escoamento_min' value='" . $row["Limite_Escoamento_min"] . "'></td>";
    
    echo "<td>Alongamento_min: </td>";
    echo "<td><input type='text' name='Alongamento_min' value='" . $row["Alongamento_min"] . "'></td>";
    
    echo "<td>Reducao_Area_min: </td>";
    echo "<td><input type='text' name='Reducao_Area_min' value='" . $row["Reducao_Area_min"] . "'></td>";
    

        
    echo "</tr>";
    
}

echo "</tbody>";
echo "</table>";
echo "</div>";

// Segunda tabela
echo "<div class='tabela-container'>";
echo "<table style='float: left;'>";
echo "<tbody>";

// Reinicie o resultado e itere novamente para a segunda tabela
mysqli_data_seek($result, 0);
while ($row = $result->fetch_assoc()) {
    echo "<tr>";

    
    echo "<td>Limite_Resistencia_max: </td>";
    echo "<td><input type='text' name='Limite_Resistencia_max' value='" . $row["Limite_Resistencia_max"] . "'></td>";
    
    echo "<td>Limite_Escoamento_max: </td>";
    echo "<td><input type='text' name='Limite_Escoamento_max' value='" . $row["Limite_Escoamento_max"] . "'></td>";
    
    echo "<td>Alongamento_max: </td>";
    echo "<td><input type='text' name='Alongamento_max' value='" . $row["Alongamento_max"] . "'></td>";
    
    echo "<td>Reducao_Area_max: </td>";
    echo "<td><input type='text' name='Reducao_Area_max' value='" . $row["Reducao_Area_max"] . "'></td>";
    
    

    echo "</tr>";
    
}

echo "</tbody>";
echo "</table>";
echo "</div>";

// Segunda tabela
echo "<div class='tabela-container'>";
echo "<h2>Ensaio de Dureza - Núcleo</h2>";
echo "<table style='float: left;'>";
echo "<tbody>";

// Reinicie o resultado e itere novamente para a segunda tabela
mysqli_data_seek($result, 0);
while ($row = $result->fetch_assoc()) {
    echo "<tr>";

    echo "<td>Dureza_Brinell_min: </td>";
    echo "<td><input type='text' name='Dureza_Brinell_min' value='" . $row["Dureza_Brinell_min"] . "'></td>";
    
    echo "<td>Dureza_Rockwell_C_min: </td>";
    echo "<td><input type='text' name='Dureza_Rockwell_C_min' value='" . $row["Dureza_Rockwell_C_min"] . "'></td>";
    
    echo "<td>Dureza_Rockwell_A_min: </td>";
    echo "<td><input type='text' name='Dureza_Rockwell_A_min' value='" . $row["Dureza_Rockwell_A_min"] . "'></td>";
    
    echo "<td>Dureza_Vickers_min: </td>";
    echo "<td><input type='text' name='Dureza_Vickers_min' value='" . $row["Dureza_Vickers_min"] . "'></td>";
    
}

echo "</tbody>";
echo "</table>";
echo "</div>";

// Segunda tabela
echo "<div class='tabela-container'>";
echo "<table style='float: left;'>";
echo "<tbody>";

// Reinicie o resultado e itere novamente para a segunda tabela
mysqli_data_seek($result, 0);
while ($row = $result->fetch_assoc()) {
    echo "<tr>";


    echo "<td>Dureza_BrinellN_min: </td>";
    echo "<td><input type='text' name='Dureza_BrinellN_min' value='" . $row["Dureza_BrinellN_min"] . "'></td>";
    
    echo "<td>Dureza_RockwellN_C_min: </td>";
    echo "<td><input type='text' name='Dureza_RockwellN_C_min' value='" . $row["Dureza_RockwellN_C_min"] . "'></td>";
    
    echo "<td>Dureza_RockwellN_A_min: </td>";
    echo "<td><input type='text' name='Dureza_RockwellN_A_min' value='" . $row["Dureza_RockwellN_A_min"] . "'></td>";
    
    echo "<td>Dureza_VickersN_min: </td>";
    echo "<td><input type='text' name='Dureza_VickersN_min' value='" . $row["Dureza_VickersN_min"] . "'></td>";
    
    echo "</tr>";
    
    
}

echo "</tbody>";
echo "</table>";
echo "</div>";

// Segunda tabela
echo "<div class='tabela-container'>";
echo "<h2>Ensaio de Dureza - Núcleo</h2>";
echo "<table style='float: left;'>";
echo "<tbody>";

// Reinicie o resultado e itere novamente para a segunda tabela
mysqli_data_seek($result, 0);
while ($row = $result->fetch_assoc()) {
    echo "<tr>";

    echo "<td>Dureza_Brinell_max: </td>";
    echo "<td><input type='text' name='Dureza_Brinell_max' value='" . $row["Dureza_Brinell_max"] . "'></td>";
    
    echo "<td>Dureza_Rockwell_C_max: </td>";
    echo "<td><input type='text' name='Dureza_Rockwell_C_max' value='" . $row["Dureza_Rockwell_C_max"] . "'></td>";
    
    echo "<td>Dureza_Rockwell_A_max: </td>";
    echo "<td><input type='text' name='Dureza_Rockwell_A_max' value='" . $row["Dureza_Rockwell_A_max"] . "'></td>";
    
    echo "<td>Dureza_Vickers_max: </td>";
    echo "<td><input type='text' name='Dureza_Vickers_max' value='" . $row["Dureza_Vickers_max"] . "'></td>";
    
}

echo "</tbody>";
echo "</table>";
echo "</div>";

// Segunda tabela
echo "<div class='tabela-container'>";
echo "<table style='float: left;'>";
echo "<tbody>";

// Reinicie o resultado e itere novamente para a segunda tabela
mysqli_data_seek($result, 0);
while ($row = $result->fetch_assoc()) {
    echo "<tr>";


    echo "<td>Dureza_BrinellN_max: </td>";
    echo "<td><input type='text' name='Dureza_BrinellN_max' value='" . $row["Dureza_BrinellN_max"] . "'></td>";
    
    echo "<td>Dureza_RockwellN_C_max: </td>";
    echo "<td><input type='text' name='Dureza_RockwellN_C_max' value='" . $row["Dureza_RockwellN_C_max"] . "'></td>";
    
    echo "<td>Dureza_RockwellN_A_max: </td>";
    echo "<td><input type='text' name='Dureza_RockwellN_A_max' value='" . $row["Dureza_RockwellN_A_max"] . "'></td>";
    
    echo "<td>Dureza_VickersN_max: </td>";
    echo "<td><input type='text' name='Dureza_VickersN_max' value='" . $row["Dureza_VickersN_max"] . "'></td>";
    
    echo "</tr>";
    
    
    
}

echo "</tbody>";
echo "</table>";
echo "</div>";

// Segunda tabela
echo "<div class='tabela-container'>";
echo "<h2>Ensaio de Dureza - Superfície</h2>";
echo "<table style='float: left;'>";
echo "<tbody>";

// Reinicie o resultado e itere novamente para a segunda tabela
mysqli_data_seek($result, 0);
while ($row = $result->fetch_assoc()) {
    echo "<tr>";

    echo "<td>Dureza_BrinellS_min: </td>";
    echo "<td><input type='text' name='Dureza_BrinellS_min' value='" . $row["Dureza_BrinellS_min"] . "'></td>";
    
    echo "<td>Dureza_RockwellS_C_min: </td>";
    echo "<td><input type='text' name='Dureza_RockwellS_C_min' value='" . $row["Dureza_RockwellS_C_min"] . "'></td>";
    
    echo "<td>Dureza_RockwellS_A_min: </td>";
    echo "<td><input type='text' name='Dureza_RockwellS_A_min' value='" . $row["Dureza_RockwellS_A_min"] . "'></td>";
    
    echo "<td>Dureza_VickersS_min: </td>";
    echo "<td><input type='text' name='Dureza_VickersS_min' value='" . $row["Dureza_VickersS_min"] . "'></td>";
    
    echo "<td>Impacto_Charpy_min: </td>";
    echo "<td><input type='text' name='Impacto_Charpy_min' value='" . $row["Impacto_Charpy_min"] . "'></td>";
    
    echo "<td>Camada_Endurecida_min: </td>";
    echo "<td><input type='text' name='Camada_Endurecida_min' value='" . $row["Camada_Endurecida_min"] . "'></td>";
    
    
    echo "</tr>";
    

}

echo "</tbody>";
echo "</table>";
echo "</div>";

// Segunda tabela
echo "<div class='tabela-container'>";
echo "<table style='float: left;'>";
echo "<tbody>";

// Reinicie o resultado e itere novamente para a segunda tabela
mysqli_data_seek($result, 0);
while ($row = $result->fetch_assoc()) {
    echo "<tr>";

    echo "<td>Dureza_BrinellS_max: </td>";
    echo "<td><input type='text' name='Dureza_BrinellS_max' value='" . $row["Dureza_BrinellS_max"] . "'></td>";
    
    echo "<td>Dureza_RockwellS_C_max: </td>";
    echo "<td><input type='text' name='Dureza_RockwellS_C_max' value='" . $row["Dureza_RockwellS_C_max"] . "'></td>";
    
    echo "<td>Dureza_RockwellS_A_max: </td>";
    echo "<td><input type='text' name='Dureza_RockwellS_A_max' value='" . $row["Dureza_RockwellS_A_max"] . "'></td>";
    
    echo "<td>Dureza_VickersS_max: </td>";
    echo "<td><input type='text' name='Dureza_VickersS_max' value='" . $row["Dureza_VickersS_max"] . "'></td>";
    
    echo "<td>Impacto_Charpy_max: </td>";
    echo "<td><input type='text' name='Impacto_Charpy_max' value='" . $row["Impacto_Charpy_max"] . "'></td>";
        
    echo "<td>Camada_Endurecida_max: </td>";
    echo "<td><input type='text' name='Camada_Endurecida_max' value='" . $row["Camada_Endurecida_max"] . "'></td>";
    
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
echo "<td><input type='submit' value='Save Changes'></td>"; // Adicionar um botão de envio
echo "</form>"; 

?>