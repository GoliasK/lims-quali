 <!-- lembrar de colocar  Especificação: SFA-5.18/SFA-5.18M Classificação: ER70S-6 
 bem seguinte ainda hoje ainda tenho uqe dar uma olhada em algumas coisas, se conseguir eu poderia ir  
 -->

 <!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Gerar PDF com imagem</title>
<style>
table {
    width: 100%;
    border-collapse: collapse;
}
th, td {
    border: 1px solid #dddddd;
    text-align: center;
    padding: 10px;
    height: 30px;
}


input[type="number"] {
    width: 80px; /* Define a largura desejada */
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

input[type="text"] {
    width: calc(100% - 20px); /* Define a largura máxima do campo de entrada */
    background-color: #ffffff; /* Defina a cor de fundo dos campos de entrada */
    text-align: center; /* Alinha o texto centralmente */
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
    text-align: center;
}

table thead td {
    font-weight: bold;
        text-align: center;
    padding: 10px;
}

table th, table td {
    border: 1px solid #ddd;
    padding: 8px;
}

table tr:nth-child(even) {
    background-color: #f2f2f2;
}

table tr:hover {
    background-color: #ddd;
}

table td[colspan] {
    text-align: center;
    font-size: 18px;
    font-weight: bold;
}
.header-relatorio {
    display: flex;
    justify-content: space-between; /* Separa os elementos nas extremidades */
    align-items: center; /* Alinha verticalmente ao centro */
    margin-bottom: 20px;
    padding: 10px;
    border-bottom: 2px solid #333; /* Linha separadora */
}

.responsavel {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

select {
    margin-top: 5px;
    padding: 5px;
    border-radius: 4px;
    border: 1px solid #ccc;
}
    </style>
</head>
<body>

<?php
session_start();
$ordem_servico = $_SESSION['ordem_servico'];
$servername = "localhost";
$username = "root";
$password = "";
$database = "cadastro";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$database_relatorios = "relatorios";
$ronn = new mysqli($servername, $username, $password, $database_relatorios);

if ($ronn->connect_error) {
    die("Falha na conexão com o banco de dados 'relatorios': " . $ronn->connect_error);
}

$database_material = "material";
$port = 3306;
$monn = new mysqli($servername, $username, $password, $database_material, $port);

if ($monn->connect_error) {
    die("Falha na conexão com o banco de dados 'material': " . $monn->connect_error);
}
$sql_revisao = "SELECT MAX(revisao) AS max_revisao, ensaio_dobramento_face_raiz_asme FROM ensaio_dobramento_face_raiz_asme WHERE id = '$ordem_servico'";
$result_revisao = $ronn->query($sql_revisao);

if ($result_revisao) {
    $row = $result_revisao->fetch_assoc();
    if ($row['max_revisao'] !== null) {
        $max_revisao = $row['max_revisao'] + 1;
    } else {
        $max_revisao = 1;
    }
    $ensaio_dobramento_face_raiz_asme = $row['ensaio_dobramento_face_raiz_asme'];
    $revisao = $max_revisao;
} else {
    echo "Erro ao executar a consulta: " . $ronn->error;
}
$sql_revisao = "SELECT MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia, responsavel, ensaio_dobramento_face_raiz_ASME, endereco, conclusao, comentarios, procediment, prioridade1, prioridade2, prioridade3, prioridade4, dlc1, dlc2, dlc3, dlc4, tipo_dobramento1, tipo_dobramento2, tipo_dobramento3, tipo_dobramento4, largcp1, largcp2, largcp3, largcp4, compcp1, compcp2, compcp3, compcp4, altcp1, altcp2, altcp3, altcp4, diamecut1, diamecut2, diamecut3, diamecut4, distapoio1, distapoio2, distapoio3, distapoio4, Angapoio1, Angapoio2, Angapoio3, Angapoio4, descontinuidade1, descontinuidade2, descontinuidade3, descontinuidade4
                FROM ensaio_dobramento_face_raiz_ASME 
                WHERE id = '$ordem_servico' 
                AND sequencia = (SELECT MAX(sequencia) FROM ensaio_dobramento_face_raiz_ASME WHERE id = '$ordem_servico')";
$result_revisao = $ronn->query($sql_revisao);
if ($result_revisao) {
    $row = $result_revisao->fetch_assoc();
    if ($row['max_revisao'] !== null) {
        $max_revisao = $row['max_revisao'] + 1;
    } else {
        $max_revisao = 1;
    }
    function substituir_php_por_hifen($string) {
        return empty($string) ? '-' : $string;
    }
    $ensaio_dobramento_face_raiz_ASME = $row['ensaio_dobramento_face_raiz_ASME'];
        $responsavel  =$row['responsavel'];
        $endereco    =  $row['endereco'];
        $conclusao   =  $row['conclusao'];
        $comentarios =  $row['comentarios'];
        $procediment =  $row['procediment'];
        $prioridade1 =  $row['prioridade1'];
        $prioridade2 =  $row['prioridade2'];
        $prioridade3 =  $row['prioridade3'];
        $prioridade4 =  $row['prioridade4'];
        $dlc1 =  substituir_php_por_hifen($row['dlc1']);
        $dlc2 =  substituir_php_por_hifen($row['dlc2']);
        $dlc3 =  substituir_php_por_hifen($row['dlc3']);
        $dlc4 =  substituir_php_por_hifen($row['dlc4']);
        $tipo_dobramento1 =  $row['tipo_dobramento1'];
        $tipo_dobramento2 =  $row['tipo_dobramento2'];
        $tipo_dobramento3 =  $row['tipo_dobramento3'];
        $tipo_dobramento4 =  $row['tipo_dobramento4'];
        $largcp1 =  substituir_php_por_hifen($row['largcp1']);
        $largcp2 =  substituir_php_por_hifen($row['largcp2']);
        $largcp3 =  substituir_php_por_hifen($row['largcp3']);
        $largcp4 =  substituir_php_por_hifen($row['largcp4']);
        $compcp1 =  substituir_php_por_hifen($row['compcp1']);
        $compcp2 =  substituir_php_por_hifen($row['compcp2']);
        $compcp3 =  substituir_php_por_hifen($row['compcp3']);
        $compcp4 =  substituir_php_por_hifen($row['compcp4']);        
        $altcp1  =  substituir_php_por_hifen($row['altcp1']);
        $altcp2  =  substituir_php_por_hifen($row['altcp2']);
        $altcp3  =  substituir_php_por_hifen($row['altcp3']);        
        $altcp4  =  substituir_php_por_hifen($row['altcp4']);
        $diamecut1 =  substituir_php_por_hifen($row['diamecut1']);
        $diamecut2 =  substituir_php_por_hifen($row['diamecut2']);
        $diamecut3 =  substituir_php_por_hifen($row['diamecut3']);
        $diamecut4 =  substituir_php_por_hifen($row['diamecut4']);
        $distapoio1 =  substituir_php_por_hifen($row['distapoio1']);
        $distapoio2 =  substituir_php_por_hifen($row['distapoio2']);
        $distapoio3 =  substituir_php_por_hifen($row['distapoio3']);
        $distapoio4 =  substituir_php_por_hifen($row['distapoio4']);
        $Angapoio1 =  substituir_php_por_hifen($row['Angapoio1']);
        $Angapoio2 =  substituir_php_por_hifen($row['Angapoio2']);
        $Angapoio3 =  substituir_php_por_hifen($row['Angapoio3']);
        $Angapoio4 =  substituir_php_por_hifen($row['Angapoio4']);
        $descontinuidade1 =  $row['descontinuidade1'];
        $descontinuidade2 =  $row['descontinuidade2'];
        $descontinuidade3 =  $row['descontinuidade3'];
        $descontinuidade4 =  $row['descontinuidade4'];

    $revisao = $max_revisao;
} else {
    echo "Erro ao executar a consulta: " . $conn->error;
}

if ($max_revisao > 2) {
      $mensagem = "Aviso: O número máximo de revisões é menor que 2. <a href='index.html'>Ir para o index</a>";
      $_SESSION['mensagem'] = $mensagem;
if(isset($_SESSION['mensagem'])){
    echo '<div>' . $_SESSION['mensagem'] . '</div>';
    unset($_SESSION['mensagem']);
}}
$ano = date("y"); // Obtém o ano atual
$cliente_id = str_pad($_SESSION['cliente_id'], 4, "0", STR_PAD_LEFT); // Código do cliente formatado com 4 dígitos
$os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT); // Número da ordem de serviço formatado com 4 dígitos
$cod_teste = 7; // Código do teste (fixo neste caso)
$sql_revisao = "SELECT MAX(revisao) AS max_revisao FROM ensaio_dobramento_face_raiz_asme WHERE id = '$ordem_servico'";
$result_revisao = $ronn->query($sql_revisao);

if ($result_revisao) {
    $row = $result_revisao->fetch_assoc();
    if ($row['max_revisao'] !== null) {
        $max_revisao = $row['max_revisao'] + 1;
    } else {
        $max_revisao = 1;
    }
    $revisao = $max_revisao;
} else {
    echo "Erro ao executar a consulta: " . $conn->error;
}
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R00$revisao";

$procediment_ = '';
$prioridade_1 = '';
$prioridade_2 = '';
$prioridade_3 = '';
$prioridade_4 = '';

switch ($procediment) {
   case 1:
       $procediment_ = "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
       break;
   case 2:
       $procediment_ = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
       break;
   case 3:
       $procediment_ = "Procedimento interno IT 002.";
       break;
   case 4:
     $procediment_ ="4.";
       break;
     case 5:
       $procediment_="5.";
   default:
       echo  " ";
       break;
 }
 switch ($prioridade1) {
     case 1:
         $prioridade_1 = "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
         break;
     case 2:
         $prioridade_1 = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
         break;
     case 3:
         $prioridade_1 = "Procedimento interno IT 002.";
         break;
     case 4:
         $prioridade_1 = "4.";
         break;
     case 5:
         $prioridade_1 = "5.";
     default:
         echo " ";
         break;
   }
   switch ($prioridade2) {
     case 1:
         $prioridade_2 =  "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
         break;
     case 2:
         $prioridade_2 =  "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
         break;
     case 3:
         $prioridade_2 =  "Procedimento interno IT 002.";
         break;
     case 4:
         $prioridade_2 = "4.";
         break;
     case 5:
         $prioridade_2 = "5.";
     default:
         echo "";
         break;
   }
   switch ($prioridade3) {
     case 1:
         $prioridade_3 =  "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
         break;
     case 2:
         $prioridade_3 = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
         break;
     case 3:
         $prioridade_3 = "Procedimento interno IT 002.";
         break;
     case 4:
         $prioridade_3 = "4.";
         break;
     case 5:
         $prioridade_3 = "5.";
     default:
         echo "";
         break;
   }
   switch ($prioridade4) {
     case 1:
         $prioridade_4 =  "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
         break;
     case 2:
         $prioridade_4 =  "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
         break;
     case 3:
         $prioridade_4 =  "Procedimento interno IT 002.";
         break;
     case 4:
         $prioridade_4 = "4.";
         break;
     case 5:
         $prioridade_4 = "5.";
     default:
         echo "";
         break;
   }
   $database   = "maquinas";

   $ronn = new mysqli($servername, $username, $password, $database);
   if ($ronn->connect_error) {
       die("Connection failed: " . $ronn->connect_error);
   }
   
   // Recebe o parâmetro que identifica o registro (neste exemplo, 'versao_maquina')
   $versao_maquina_param = isset($_GET['versao_maquina']) ? $_GET['versao_maquina'] : '';
   $versao_maquina_param = $ronn->real_escape_string($versao_maquina_param);
   
   // Query para buscar o registro atual na tabela 'ensaio_dobramento_face_raiz_asme'
   $sql = "SELECT 
               CODM,
               versao_maquina,
               maquina_de_ensaio_universal_ensaio_dobramento_face_raiz_asme,
               modelo_maquina_de_ensaio,
               certificado_de_calibracao_maquina_de_ensaio,
               paquimetro_universal,
               certificado_de_calibracao_paquimetro_universal,
               termohigrometro,
               certificado_de_calibracao_termohigrometro
           FROM ensaio_dobramento_face_raiz_asme
           
           ORDER BY CODM DESC
           LIMIT 1";
   
   
   $result = $ronn->query($sql);
   
   if ($result && $result->num_rows > 0) {
       // Se encontrou, armazena os dados do registro
       $row = $result->fetch_assoc();
   
       $codm = $row['CODM'];
       $versao_maquina = $row['versao_maquina'];
       $maquina_de_ensaio_universal_ensaio_dobramento_face_raiz_asme = $row['maquina_de_ensaio_universal_ensaio_dobramento_face_raiz_asme'];
       $modelo_maquina_de_ensaio = $row['modelo_maquina_de_ensaio'];
       $certificado_de_calibracao_maquina_de_ensaio = $row['certificado_de_calibracao_maquina_de_ensaio'];
       $paquimetro_universal     = $row['paquimetro_universal'];
       $certificado_de_calibracao_paquimetro_universal = $row['certificado_de_calibracao_paquimetro_universal'];
       $termohigrometro = $row['termohigrometro'];
       $certificado_de_calibracao_termohigrometro   = $row['certificado_de_calibracao_termohigrometro'];
   } else {
       // Caso não encontre o registro, define variáveis vazias ou exibe uma mensagem
       $codm = $versao_maquina = $maquina_de_ensaio_universal_ensaio_dobramento_face_raiz_asme = 
       $modelo_maquina_de_ensaio = $certificado_de_calibracao_maquina_de_ensaio = 
       $paquimetro_universal = $certificado_de_calibracao_paquimetro_universal = 
       $termohigrometro = $certificado_calibracao_termohigrometro = 
       $certificado_de_calibracao_termohigrometro = "";
       echo "<p>Registro não encontrado.</p>";
   }
?>

<form id="pdfForm" method="POST" action="redobrafacasme.php">

            <div class="header-relatorio"><h1>Ensaio de Dobramento – Conforme norma CSA W47.1-09.</h1>

<div class="responsavel">
    <label for="responsavel">Responsável pelo Relatório:</label>
    <select id="responsavel" name="responsavel" required>
        <option value="<?php echo $responsavel; ?>"<?php echo $responsavel; ?>></option>
        <option value="Johnny Pereira">Johnny Pereira</option>
        <option value="Leonardo Martins">Leonardo Martins</option>
        <option value="Jean C. Santos">Jean C. Santos</option>
        <option value="Vinicius Santo">Vinicius Santo</option>
        <option value="Julia">Julia</option>
        <option value="Marizete">Marizete</option>
        <option value="Mateus">Mateus</option>
        <option value="Marcus P">Marcus P</option>
    </select>
</div>
</div>   

            <h2>Informações do Cliente</h2>    
            <p>Versão: <?php echo htmlspecialchars($_SESSION['versao'] ); ?></p>
            <p>Nome do Cliente: <?php echo htmlspecialchars($_SESSION['cliente'] ); ?></p>
            <label for="endereco">Endereço:</label>
            <input type="text" id="endereco" name="endereco" value="<?php echo $endereco; ?>" required><br>

            <h3>Número de Relatório: <?php echo $num_relatorio; ?></h3>
            <h2>Teste Solicitado</h2>  
            <p>Teste(s)/Análise(s) Solicitado(a):  Ensaio de Dobramento – Conforme norma CSA W47.1-09.</p>
    
            <h2>Resultados</h2>
            <table>
                <tr> <?php echo $_SESSION['material']; ?> <th>
            
            </table>
            <table>
                    <th>CP’s</th>
                    <th>Tipo de Dobramento</th>
                    <th>Dimensões (mm)</th>
                    <th>Diâmetro do cutelo (mm)</th>
                    <th>Distáncia entre apoios (mm) </th>
                    <th>Ángulo de Dobramento (°) </th>
                    <th>Comentários</th>
                </tr>
                <tr>
        <tr>
        <th>CP<input type="number" id="dlc1"      name="dlc1"        maxlength="7"  value="<?php echo $dlc1; ?>" step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th><input   type="text"   id="tipo_dobramento1" name="tipo_dobramento1" maxlength="10"  value="<?php echo $tipo_dobramento1; ?>" step="0.001"></th>
        <th>
        <input type="number" style="width: 20%; margin-right: 5px;" id="nlargcp1" maxlength="7" name="largcp1" value="<?php echo $largcp1; ?>" step="0.001" max="99899.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> X
        <input type="number" style="width: 20%; margin: 5px;"       id="ncompcp1" maxlength="7" name="compcp1" value="<?php echo $compcp1; ?>" step="0.001" max="99989.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> X
        <input type="number" style="width: 20%; margin-left:  5px;" id="naltcp1"  maxlength="7" name="altcp1"  value="<?php echo $altcp1; ?>"  step="0.001">
        </th> 
        <th><input type="number" id="diamecut1"   name="diamecut1"   maxlength="7"  value="<?php echo $diamecut1; ?>"  step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th><input type="number" id="distapoio1"  name="distapoio1"  maxlength="7"  value="<?php echo $distapoio1; ?>" step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th><input type="number" id="Angapoio1"   name="Angapoio1"   maxlength="7"  value="<?php echo $Angapoio1; ?>"  step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th>Apresenta descontinuidades:<input type="text" id="descontinuidade1"   name="descontinuidade1"   maxlength="7"    value="<?php echo $descontinuidade1; ?>" step="0.001"></th>
    </tr>
    <tr>
        <th>CP<input type="number" id="dlc2"      name="dlc2"        maxlength="7"  value="<?php echo $dlc2; ?>" step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th><input type="text" id="tipo_dobramento2" name="tipo_dobramento2" maxlength="10"  value="<?php echo $tipo_dobramento2; ?>" step="0.001"></th>
        <th>
        <input type="number" style="width: 20%; margin-right: 5px;" id="nlargcp2" name="largcp2" maxlength="7"  value="<?php echo $largcp2; ?>" step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td>  X
        <input type="number" style="width: 20%; margin: 5px;"       id="ncompcp2" name="compcp2" maxlength="7"  value="<?php echo $compcp2; ?>" step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td>  X
        <input type="number" style="width: 20%; margin-left:  5px;" id="naltcp2"  name="altcp2"  maxlength="7"  value="<?php echo $altcp2; ?>"  step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        </th> 
        <th><input type="number" id="diamecut2"   name="diamecut2"   maxlength="7"  value="<?php echo $diamecut2; ?>"  step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th><input type="number" id="distapoio2"  name="distapoio2"  maxlength="7"  value="<?php echo $distapoio2; ?>" step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th><input type="number" id="Angapoio2"   name="Angapoio2"   maxlength="7"  value="<?php echo $Angapoio2; ?>"  step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th>Apresenta descontinuidades:<input type="text" id="descontinuidade2"   name="descontinuidade2"   maxlength="7"   value="<?php echo $descontinuidade2; ?>" step="0.001"></th>
    </tr>
    <tr>
        <th>CP<input type="number" id="dlc3"             name="dlc3"             maxlength="7"  value="<?php echo $dlc3; ?>" step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th><input   type="text"   id="tipo_dobramento3" name="tipo_dobramento3" maxlength="10"  value="<?php echo $tipo_dobramento3; ?>" step="0.001"></th>
        <th>
        <input type="number" style="width: 20%; margin-right: 5px;" id="nlargcp3" name="largcp3" maxlength="7"  value="<?php echo $largcp3; ?>" step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td>  X
        <input type="number" style="width: 20%; margin: 5px;"       id="ncompcp3" name="compcp3" maxlength="7"  value="<?php echo $compcp3; ?>" step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td>  X
        <input type="number" style="width: 20%; margin-left:  5px;" id="naltcp3"  name="altcp3"  maxlength="7"  value="<?php echo $altcp3; ?>"  step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        </th> 
        <th><input type="number" id="diamecut3"   name="diamecut3"   maxlength="7"  value="<?php echo $diamecut3; ?>"  step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th><input type="number" id="distapoio3"  name="distapoio3"  maxlength="7"  value="<?php echo $distapoio3; ?>" step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th><input type="number" id="Angapoio3"   name="Angapoio3"   maxlength="7"  value="<?php echo $Angapoio3; ?>"  step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th>Apresenta descontinuidades:<input type="text" id="descontinuidade3"   name="descontinuidade3"   maxlength="7"    value="<?php echo $descontinuidade3; ?>" step="0.001"></th>
    </tr>
    <tr>
        <th>CP<input type="number" id="dlc4"         name="dlc4"             maxlength="7"  value="<?php echo $dlc4; ?>" step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th><input type="text" id="tipo_dobramento4" name="tipo_dobramento4" maxlength="10"  value="<?php echo $tipo_dobramento4; ?>" step="0.001"></th>
        <th>
        <input type="number" style="width: 20%; margin-right: 5px;" id="nlargcp4" name="largcp4" maxlength="7"  value="<?php echo $largcp4; ?>" step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td>  X
        <input type="number" style="width: 20%; margin: 5px;"       id="ncompcp4" name="compcp4" maxlength="7"  value="<?php echo $compcp4; ?>" step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td>  X
        <input type="number" style="width: 20%; margin-left:  5px;" id="naltcp4"  name="altcp4"  maxlength="7"  value="<?php echo $altcp4; ?>"  step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        </th> 
        <th><input type="number" id="diamecut4"   name="diamecut4"   maxlength="7"  value="<?php echo $diamecut4; ?>"  step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th><input type="number" id="distapoio4"  name="distapoio4"  maxlength="7"  value="<?php echo $distapoio4; ?>" step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th><input type="number" id="Angapoio4"   name="Angapoio4"   maxlength="7"  value="<?php echo $Angapoio4; ?>"  step="0.001" max="99999.99" 
        oninput="if(this.value > 99999.99) this.value = 99999.99; if(this.value < 0) this.value = '';"></td> 
        <th>Apresenta descontinuidades:<input type="text" id="descontinuidade4"   name="descontinuidade4"   maxlength="7"    value="<?php echo $descontinuidade4; ?>" step="0.001"></th>
    </tr>
</table>

            <h2>Conclusão/Observação</h2>
    
            <label for="conclusao">Conclusão:</label><br>
            <input type="text" id="conclusao"   name="conclusao"   maxlength="196"    value="<?php echo $conclusao;?>" ><br>
            <label for="comentarios">Comentários:</label><br>
            <input type="text" id="comentarios" name="comentarios" maxlength="196"    value="<?php echo $comentarios; ?>" ><br><br>
            
    
            <div class="table-container">
    <!-- Tabela de Equipamentos 
    -->
    <table class="tabela_maquina">
    <thead>
            <tr>
                <th colspan="3" class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</th>
            </tr>
        </thead>
        <tbody>
        <tr>
            <td>▪ <?php echo htmlspecialchars($maquina_de_ensaio_universal_ensaio_dobramento_face_raiz_asme ); ?></td>
            <td>Modelo: <?php echo htmlspecialchars($modelo_maquina_de_ensaio ); ?></td>
        </tr>
        <tr>
            <td>Certificado de Calibração n°</td>
            
            <td><?php echo htmlspecialchars($certificado_de_calibracao_maquina_de_ensaio ); ?></td>
        </tr>
        <tr>
            <td>▪ <?php echo htmlspecialchars($paquimetro_universal ); ?></td>
            <td></td>
        </tr>
        <tr>
            <td>Certificado de Calibração n°</td>
            <td><?php echo htmlspecialchars($certificado_de_calibracao_paquimetro_universal ); ?></td>
        </tr>
        <tr>
            <td>▪ <?php echo htmlspecialchars($termohigrometro ); ?></td>
            <td></td>
        </tr>
        <tr>
            <td>Certificado de Calibração n°</td>
            <td><?php echo htmlspecialchars($certificado_de_calibracao_termohigrometro ); ?></td>
        </tr>
    </tbody>
    </table>

    <!-- Tabela de Condições Ambientais -->

    <table class="tabela_maquina">
    <thead>
            <tr>
                <th colspan="2" class="tabela-titulo">Condições Ambientais dos Ensaios</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Temperatura de realização do ensaio/análise</td>
                <td>22°C</td>
            </tr>
            <tr>
                <td>Condições Ambientais</td>
                <td></td>
            </tr>
            <tr>
                <td>Temperatura</td>
                <td>22°C</td>
            </tr>
            <tr>
                <td>Umidade</td>
                <td>50%</td>
            </tr>
        </tbody>
    </table>
</div>
            <tbody>
                <tr>
            <!-- <h2>Procedimentos/Métodos</h2>
            <p>As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</p> -->
            <td><label class="escolha_titulo" for="procedimentInput">Procedimentos/Métodos:</label></td><br>
            <td> <select id="procedimentInput"    name="procediment" >
            <option value="<?php echo $procediment; ?>"> <?php echo $procediment_; ?> </option>
                        <option value="1">Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09;</option>
                        <option value="2">Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09;</option>
                        <option value="3">Procedimento interno IT 002</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select></td><br>
                    <td> <select id="prioridade1Input" name="prioridade1" >
                    <option value="<?php echo $prioridade1; ?>"><?php echo $prioridade_1; ?></option>
                        <option value="1">Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09;</option>
                        <option value="2">Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09;</option>
                        <option value="3">Procedimento interno IT 002</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select></td><br>
                    <td> <select id="prioridade2Input" name="prioridade2" >
                    <option value="<?php echo $prioridade2; ?>"><?php echo $prioridade_2; ?></option>
                        <option value="1">Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09;</option>
                        <option value="2">Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09;</option>
                        <option value="3">Procedimento interno IT 002</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select></td><br>
                    <td> <select id="prioridade3Input" name="prioridade3" >
                    <option value="<?php echo $prioridade3; ?>"><?php echo $prioridade_3; ?></option>
                        <option value="1">Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09;</option>
                        <option value="2">Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09;</option>
                        <option value="3">Procedimento interno IT 002</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select></td><br>
                    <td> <select id="prioridade4Input" name="prioridade4" >
                    <option value="<?php echo $prioridade4; ?>"><?php echo $prioridade_4; ?></option>
                        <option value="1">Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09;</option>
                        <option value="2">Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09;</option>
                        <option value="3">Procedimento interno IT 002</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select></td>
                    </tr>
            </tbody>
            <table>
    <thead>
        <tr>
            <td class="ativa" colspan="4">Datas de Recepção, Conclusão e Responsáveis Técnicos</td>
        </tr>
        <tr>
            <th>Data de Recepção</th>
            <th>Data de Conclusão</th>
            <th>Responsável Técnico 1</th>
            <th>Responsável Técnico 2</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($_SESSION['data_entrada']))); ?></td>
            <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($_SESSION['data_prevista']))); ?></td>
            <td>"Leonardo Martins T.<br>Técnico de Laboratório"</td>
            <td>"Johnny A. Pereira<br>Técnico Responsável<br>CREA SP 5063009411"</td>
        </tr>
    </tbody>
</table>

<h4>Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório Formulário n° QS-LAB-002 Rev.: 00<?php echo $revisao?>'</h4> 
  
<button class="bts" type="submit" name="submit">Cadastrar</button>
    </form>
</div>

</body>
</html>