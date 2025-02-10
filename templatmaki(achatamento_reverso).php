maquina_de_ensaio_universal                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               /.<?php
// Arquivo: atualizar_maquinas.php

// Conexão com o banco de dados "maquinas"
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "maquinas";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Recebe o parâmetro que identifica o registro (neste exemplo, 'versao_maquina')
$versao_maquina_param = isset($_GET['versao_maquina']) ? $_GET['versao_maquina'] : '';
$versao_maquina_param = $conn->real_escape_string($versao_maquina_param);

// Query para buscar o registro atual na tabela 'analise_macrografica'
$sql = "SELECT 
            CODM,
            versao_maquina,
            maquina_de_ensaio_universal_ensaio_achatamento_reverso,
            modelo_maquina_de_ensaio,
            certificado_de_calibracao_maquina_de_ensaio,
            paquimetro_universal,
            certificado_de_calibracao_paquimetro_universal,
            termohigrometro,
            certificado_de_calibracao_termohigrometro
        FROM ensaio_achatamento_reverso
        
        ORDER BY CODM DESC
        LIMIT 1";


$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    // Se encontrou, armazena os dados do registro
    $row = $result->fetch_assoc();

    $codm                                           = $row['CODM'];
    $versao_maquina                                 = $row['versao_maquina'];
    $maquina_de_ensaio_universal                    = $row['maquina_de_ensaio_universal_ensaio_achatamento_reverso'];
    $modelo_maquina_de_ensaio                       = $row['modelo_maquina_de_ensaio'];
    $certificado_de_calibracao_maquina_de_ensaio    = $row['certificado_de_calibracao_maquina_de_ensaio'];
    $paquimetro_universal                           = $row['paquimetro_universal'];
    $certificado_de_calibracao_paquimetro_universal = $row['certificado_de_calibracao_paquimetro_universal'];
    $termohigrometro                                = $row['termohigrometro'];
    $certificado_de_calibracao_termohigrometro      = $row['certificado_de_calibracao_termohigrometro'];
} else {
    // Caso não encontre o registro, define variáveis vazias ou exibe uma mensagem
    $codm = $versao_maquina = $maquina_de_ensaio_universal = $modelo_maquina_de_ensaio =
    $certificado_de_calibracao_maquina_de_ensaio = $paquimetro_universal =
    $certificado_de_calibracao_paquimetro_universal = $termohigrometro =
    $certificado_calibracao_termohigrometro = "";
    $certificado_de_calibracao_termohigrometro = "";
    

    echo "<p>Registro não encontrado.</p>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Atualizar Máquinas</title>
    <style>
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    border: 1px solid #dddddd;
    text-align: left;
    padding: 10px;
    height: 30px;
}

.table-container {
    display: flex;
    justify-content: space-between;
    margin-top: 8px;
    margin-left: 250px;
    margin-right: 250px;
    max-width: 1000px; 
}
.table-container table {
    width: 100%;
}
input[type="number"] {
    width: 55px; /* Define a largura desejada */
    height: 22px; /* Define a altura desejada */
    border: none; /* Remove a borda */
    text-align: center; /* Centraliza o texto horizontalmente */
    padding: 0; /* Remove o preenchimento interno */
    background-color: #221d1d; /* Define a cor de fundo */
    color: #1f1d1d; /* Define a cor do texto para ser a mesma do fundo */
}
body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f0f0f0; /* Defina a cor de fundo da página */
}
table {
    width: 100%;
    max-width: 1920px; /* Defina o tamanho máximo da tabela */
    margin: 0 auto; /* Centraliza a tabela na página */
    border-collapse: collapse;
}
table td {
    padding: 10px; /* Espaçamento entre as células */
    border: 1px solid #ccc; /* Borda entre as células */
    text-align: left;
}
input[type="text"] {
    width: calc(100% - 20px); /* Define a largura máxima do campo de entrada */
    background-color:rgb(22, 20, 20); /* Defina a cor de fundo dos campos de entrada */
    text-align: left; /* Alinha o texto centralmente */
}
.titulo-destaque{
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.left-column, .right-column {
    width: 50%;
    text-align: center; /* Centraliza o conteúdo na coluna */
}
.bts{
    background-color: transparent;
    border: 1px solid #ccc;
    color: #555;
    padding: 10px 20px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    cursor: pointer;
    border-radius: 4px;
    transition: background-color 0.3s, color 0.3s, border-color 0.3s;
}
.escolha_titulo{
    font-size: 32px;
}
.table-container {
    display: flex;
    justify-content: space-between;
    width: 100%;
    margin: 20px auto;
    gap: 20px;
    padding: 10px;
    box-sizing: border-box;
}

.tabela_maquina td {
    white-space: nowrap; /* Garante que o conteúdo fique em uma única linha */
    overflow: hidden;    /* Impede o conteúdo de ultrapassar os limites da célula */
    text-overflow: ellipsis; /* Adiciona "..." caso o texto exceda o espaço */
}

.tabela_maquina td, .tabela_maquina th {
    word-wrap: normal; /* Impede a quebra automática de palavras */
}


th, td {
    border: 1px solid black;
    padding: 8px;
    text-align: left;
}
button {
  float: left;         /* Alinha o botão à esquerda */
  font-size: 1.2em;     /* Aumenta o tamanho da fonte em 20% */
  padding: 10px 20px;   /* Ajusta o espaçamento interno para deixar o botão maior */
 
  float: right;
  background-color:rgb(22, 20, 20); 
}




.tabela-titulo {
    text-align: center;
    font-weight: bold;
    background-color: #f0f0f0;
    padding: 10px;
    border: 1px solid black;
    font-size: 16px;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 16px;
    text-align: center; /* Centraliza o texto horizontalmente */
}

table th, table td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: Left; /* Centraliza o texto horizontalmente */
    vertical-align: middle; /* Centraliza o texto verticalmente */
}

table thead td {
    font-weight: bold;
    text-align: center;
    padding: 10px;
}



table tr:nth-child(even) {
    background-color: #f2f2f2;
}

table tr:hover {
    background-color: #ddd;
}

table td[colspan] {
    text-align: left;
    font-size: 18px;
    font-weight: bold;
}

    </style>
</head>
<body>
    <h1>Atualizar Máquinas da Analise Achatamento Reverso</h1>

    <!-- Exibe os dados atuais do registro -->
    <h2>Dados Atuais</h2>
    <table>
        <tr>
            <td><strong>CODM:</strong></td>
            <td><?php echo htmlspecialchars($codm); ?></td>
        </tr>
        <tr>
            <td><strong>Versão da Máquina:</strong></td>
            <td><?php echo htmlspecialchars($versao_maquina); ?></td>
        </tr>
        <tr>
            <td><strong>Máquina de Ensaio:</strong></td>
            <td><?php echo htmlspecialchars($maquina_de_ensaio_universal); ?></td>
        </tr>
        <tr>
            <td><strong>Modelo da Máquina de Ensaio:</strong></td>
            <td><?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?></td>
        </tr>
        <tr>
            <td><strong>Certificado de Calibração da Máquina:</strong></td>
            <td><?php echo htmlspecialchars($certificado_de_calibracao_maquina_de_ensaio); ?></td>
        </tr>
        <tr>
            <td><strong>Paquímetro:</strong></td>
            <td><?php echo htmlspecialchars($paquimetro_universal); ?></td>
        </tr>
        <tr>
            <td><strong>Certificado de Calibração do Paquímetro:</strong></td>
            <td><?php echo htmlspecialchars($certificado_de_calibracao_paquimetro_universal); ?></td>
        </tr>
        <tr>
            <td><strong>Termohigrômetro:</strong></td>
            <td><?php echo htmlspecialchars($termohigrometro); ?></td>
        </tr>
        <tr>
            <td><strong>Certificado de Calibração do Termohigrômetro:</strong></td>
            <td><?php echo htmlspecialchars($certificado_de_calibracao_termohigrometro); ?></td>
        </tr>
    </table>

    <form id="pdfForm" method="POST" action="makiachamentoreverso.php" enctype="multipart/form-data">



        <h2>Dados que serão Atualizados</h2>
        <table>
        <tr>
            <td><strong><label for="versao_maquinaN">Versão da Maquina:</label><br></strong></td>
            <td><input type="text" id="versao_maquinaN" name="versao_maquinaN" maxlength="188"          value="<?php echo htmlspecialchars($versao_maquina); ?>" ><br><br></td>
        </tr>
        <tr>
            <td><strong> <label for="maquina_de_ensaio_universalN">Maquina do Ensaio:</label><br></strong></td>
            <td><input type="text" id="maquina_de_ensaio_universalN"   name="maquina_de_ensaio_universalN"   maxlength="194"          value="<?php echo htmlspecialchars($maquina_de_ensaio_universal); ?>" ><br></td>
        </tr>
                <tr>
            <td><strong><label for="modelo_maquina_de_ensaioN">Modelo da Maquina do Ensaio:</label><br></strong></td>
            <td>    <input type="text" id="modelo_maquina_de_ensaioN"   name="modelo_maquina_de_ensaioN"   maxlength="194"          value="<?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?>" ><br></td>
        </tr>
        <tr>
            <td><strong>    <label for="certificado_de_calibracao_maquina_de_ensaioN">Certificado da Maquina::</label><br></strong></td>
            <td>    <input type="text" id="certificado_de_calibracao_maquina_de_ensaioN" name="certificado_de_calibracao_maquina_de_ensaioN" maxlength="188"          value="<?php echo htmlspecialchars($certificado_de_calibracao_maquina_de_ensaio); ?>" ><br><br></td>
        </tr>
        <tr>
            <td><strong><label for="paquimetro_universalN">Paquimetro:</label><br></strong></td>
            <td>    <input type="text" id="paquimetro_universalN"   name="paquimetro_universalN"   maxlength="194"          value="<?php echo htmlspecialchars($paquimetro_universal); ?>" ><br></td>
        </tr>
        <tr>
            <td><strong><label for="certificado_de_calibracao_paquimetro_universalN">Certificado do Paquimetro:</label><br></strong></td>
            <td>    <input type="text" id="certificado_de_calibracao_paquimetro_universalN" name="certificado_de_calibracao_paquimetro_universalN" maxlength="188"          value="<?php echo htmlspecialchars($certificado_de_calibracao_paquimetro_universal); ?>" ><br><br></td>
        </tr>
        <tr>
            <td><strong> <label for="termohigrometroN">Termohigrometro:</label><br></strong></td>
            <td>    <input type="text" id="termohigrometroN"   name="termohigrometroN"   maxlength="194"          value="<?php echo htmlspecialchars($termohigrometro); ?>" ><br></td>
        </tr>
        <tr>
            <td><strong>   <label for="certificado_de_calibracao_termohigrometroN">Certificado do Termohigrometro:</label><br></strong></td>
            <td><input type="text" id="certificado_de_calibracao_termohigrometroN" name="certificado_de_calibracao_termohigrometroN" maxlength="188"          value="<?php echo htmlspecialchars($certificado_de_calibracao_termohigrometro); ?>" ><br><br>            </td>
        </tr>
        </table>


        <!-- Campos ocultos para enviar os dados atuais (caso precise usá-los na atualização) -->
        <input type="hidden" name="CODM" value="<?php echo htmlspecialchars($codm); ?>">
        <input type="hidden" name="versao_maquina" value="<?php echo htmlspecialchars($versao_maquina); ?>">
        <input type="hidden" name="maquina_de_ensaio_universal" value="<?php echo htmlspecialchars($maquina_de_ensaio_universal); ?>">
        <input type="hidden" name="modelo_maquina_de_ensaio" value="<?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?>">
        <input type="hidden" name="certificado_de_calibracao_maquina_de_ensaio" value="<?php echo htmlspecialchars($certificado_de_calibracao_maquina_de_ensaio); ?>">
        <input type="hidden" name="paquimetro_universal" value="<?php echo htmlspecialchars($paquimetro_universal); ?>">
        <input type="hidden" name="certificado_de_calibracao_paquimetro_universal" value="<?php echo htmlspecialchars($certificado_de_calibracao_paquimetro_universal); ?>">
        <input type="hidden" name="termohigrometro" value="<?php echo htmlspecialchars($termohigrometro); ?>">
        <input type="hidden" name="certificado_de_calibracao_termohigrometro" value="<?php echo htmlspecialchars($certificado_de_calibracao_termohigrometro); ?>">

        <br>
        <button type="submit">Salvar Atualizações</button>
    </form>

    <?php
    // Fecha a conexão
    $conn->close();
    ?>
</body>
</html>
