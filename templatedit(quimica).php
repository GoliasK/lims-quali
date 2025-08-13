<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Gerar PDF com imagem</title>
<link rel='stylesheet' href='style.css'>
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
    background-color: #706a94ff; /* Define a cor de fundo */
    color: #000000ff; /* Define a cor do texto para ser a mesma do fundo */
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
    border: 1px solid #ccc;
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
    border: 2px solid #ccc;
}

.tabela_maquina td, .tabela_maquina th {
    word-wrap: normal; /* Impede a quebra automática de palavras */
   border: 1px solid black;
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
    border: 1px solid black;
}

table th, table td {
    border: 1px solid #ddd;
    padding: 8px;
    border: 1px solid black;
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
.apresentacao {
color: rgb(0, 0, 0);
    background-color: #e8e1e1;

}

</style>
</head>
    <body class="apresentacao">

<?php
session_start();
echo "<header class='cabecalho'>";
            echo "<nav class='cabecalho__menu'>";
                echo "<a class='cabecalho__menu__link' href='index.html'>Home</a>";
                echo "<a class='cabecalho__menu__link' href='cadastro.html'>Cadastro</a>";
                echo "<a class='cabecalho__menu__link' href='banco-de-dados.html'>Banco de dados</a>";
                echo "<a class='cabecalho__menu__link' href='editar.html'> Editar Amostras</a>";
                echo "<a class='cabecalho__menu__link btn' href='selecionaros.html'>Relatórios</a>";

            echo "</nav>";
echo "</header>"; 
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

$stmtm = $monn->prepare("SELECT C_min, Mn_min, P_min, S_min, Si_min, Cr_min, Ni_min, Mo_min, Cu_min, N_min, Al_min, V_min, W_min,  C_max, Mn_max, P_max, S_max, Si_max, Cr_max, Ni_max, Mo_max, Cu_max, N_max, Al_max, V_max, W_max, Co_min, Ti_min, Pb_min, B_min, Ca_min, Mg_min, Ce_min, Zr_min, Ta_min, Sn_min, Co_max, Ti_max, Pb_max, B_max, Ca_max, Mg_max, Ce_max, Zr_max, Ta_max, Sn_max 
FROM especificacao 
WHERE amostra = ? 
AND versao = (SELECT MAX(versao) 
FROM especificacao
 WHERE amostra = ?)");
$stmtm->bind_param("ss", $_SESSION['material'], $_SESSION['material']);

$stmtm->execute();
$stmtm->bind_result($C_min, $Mn_min, $P_min, $S_min, $Si_min, $Cr_min, $Ni_min, $Mo_min, $Cu_min, $N_min, $Al_min, $V_min, $W_min,  $C_max, $Mn_max, $P_max, $S_max, $Si_max, $Cr_max,  $Ni_max, $Mo_max, $Cu_max, $N_max, $Al_max, $V_max, $W_max, $Co_min, $Ti_min, $Pb_min, $B_min, $Ca_min, $Mg_min, $Ce_min, $Zr_min, $Ta_min, $Sn_min,$Co_max, $Ti_max, $Pb_max, $B_max, $Ca_max, $Mg_max, $Ce_max, $Zr_max, $Ta_max, $Sn_max);

if ($stmtm->fetch()) {
    
    $_SESSION['C_min']  =  $C_min;
    $_SESSION['Mn_min'] = $Mn_min;
    $_SESSION['P_min']  =  $P_min;
    $_SESSION['S_min']  =  $S_min;
    $_SESSION['Si_min'] = $Si_min;
    $_SESSION['Cr_min'] = $Cr_min;  
    $_SESSION['Ni_min'] = $Ni_min;
    $_SESSION['Mo_min'] = $Mo_min; 
    $_SESSION['Cu_min'] = $Cu_min;
    $_SESSION['N_min']  =  $N_min; 
    $_SESSION['Al_min'] = $Al_min;
    $_SESSION['V_min']  =  $V_min; 
    $_SESSION['W_min']  =  $W_min;
    $_SESSION['C_max']  =  $C_max; 
    $_SESSION['Mn_max'] = $Mn_max;
    $_SESSION['P_max']  =  $P_max;  
    $_SESSION['S_max']  =  $S_max; 
    $_SESSION['Si_max'] = $Si_max;
    $_SESSION['Cr_max'] = $Cr_max; 
    $_SESSION['Ni_max'] = $Ni_max;
    $_SESSION['Mo_max'] = $Mo_max;  
    $_SESSION['Cu_max'] = $Cu_max; 
    $_SESSION['N_max']  =  $N_max;
    $_SESSION['Al_max'] = $Al_max; 
    $_SESSION['V_max']  =  $V_max;
    $_SESSION['W_max']  =  $W_max; 
    $_SESSION['Co_min'] = $Co_min;
    $_SESSION['Ti_min'] = $Ti_min;
    $_SESSION['Pb_min'] = $Pb_min;
    $_SESSION['B_min']  =  $B_min;
    $_SESSION['Ca_min'] = $Ca_min;
    $_SESSION['Mg_min'] = $Mg_min;
    $_SESSION['Ce_min'] = $Ce_min;
    $_SESSION['Zr_min'] = $Zr_min;
    $_SESSION['Ta_min'] = $Ta_min;
    $_SESSION['Sn_min'] = $Sn_min;
    $_SESSION['Co_max'] = $Co_max;
    $_SESSION['Ti_max'] = $Ti_max;
    $_SESSION['Pb_max'] = $Pb_max;
    $_SESSION['B_max']  =  $B_max;
    $_SESSION['Ca_max'] = $Ca_max;
    $_SESSION['Mg_max'] = $Mg_max;
    $_SESSION['Ce_max'] = $Ce_max;
    $_SESSION['Zr_max'] = $Zr_max;
    $_SESSION['Ta_max'] = $Ta_max;
    $_SESSION['Sn_max'] = $Sn_max;

} else {
    echo "Error: " . $stmtm->error; 
}
$ano = date("y"); // Obtém o ano atual
$cliente_id = str_pad($_SESSION['cliente_id'], 4, "0", STR_PAD_LEFT); // Código do cliente formatado com 4 dígitos
$os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT); // Número da ordem de serviço formatado com 4 dígitos
$cod_teste = 3; // Código do teste (fixo neste caso)
$sql_revisao = "SELECT MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia, responsavel, analise_quimica, conclusao, comentarios, procediment, prioridade, prioridade1, prioridade2, prioridade3, prioridade4, endereco, C, Mn, P, S, Si, Cr, Ni, Mo, Cu, N, Al, V, W, Co, Ti, Pb, B, Ca, Mg, Ce, Zr, Ta, Sn 
                 FROM analise_quimica 
                WHERE id = '$ordem_servico' 
                AND sequencia = (SELECT MAX(sequencia) FROM analise_quimica WHERE id = '$ordem_servico')";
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
    $responsavel     =  $row['responsavel'];
    $analise_quimica = $row['analise_quimica'];
        $conclusao   =    $row['conclusao'];
        $comentarios =  $row['comentarios'];
        $procediment =  $row['procediment'];
        $prioridade  =   $row['prioridade'];
        $prioridade1 =  $row['prioridade1'];
        $prioridade2 =  $row['prioridade2'];
        $prioridade3 =  $row['prioridade3'];
        $prioridade4 =  $row['prioridade4'];
        $endereco    =     $row['endereco'];
    
        $C  =  substituir_php_por_hifen($row['C']);
        $Mn =  substituir_php_por_hifen($row['Mn']);
        $P  =  substituir_php_por_hifen($row['P']);
        $S  =  substituir_php_por_hifen($row['S']);
        $Si =  substituir_php_por_hifen($row['Si']);
        $Cr =  substituir_php_por_hifen($row['Cr']);
        $Ni =  substituir_php_por_hifen($row['Ni']);
        $Mo =  substituir_php_por_hifen($row['Mo']);
        $Cu =  substituir_php_por_hifen($row['Cu']);
        $N  =  substituir_php_por_hifen($row['N']);
        $Al =  substituir_php_por_hifen($row['Al']);
        $V  =  substituir_php_por_hifen($row['V']);
        $W  =  substituir_php_por_hifen($row['W']);
        $Co =  substituir_php_por_hifen($row['Co']);
        $Ti =  substituir_php_por_hifen($row['Ti']);
        $Pb =  substituir_php_por_hifen($row['Pb']);
        $B  =  substituir_php_por_hifen($row['B']);
        $Ca =  substituir_php_por_hifen($row['Ca']);
        $Mg =  substituir_php_por_hifen($row['Mg']);
        $Ce =  substituir_php_por_hifen($row['Ce']);
        $Zr =  substituir_php_por_hifen($row['Zr']);
        $Ta =  substituir_php_por_hifen($row['Ta']);
        $Sn =  substituir_php_por_hifen($row['Sn']);

    // Agora você pode usar $max_revisao e $ensaio_tracao como desejado
    $revisao = $max_revisao;
} else {
    // Se houver um erro na consulta
    echo "Erro ao executar a consulta: " . $conn->error;
}
// Número de relatório
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";


 $procediment_ = '';
 $prioridade_1 = '';
 $prioridade_2 = '';
 $prioridade_3 = '';
 $prioridade_4 = '';

 switch ($procediment) {
    case 1:
        $procediment_ = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
        break;
    case 2:
        $procediment_ = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
        break;
    case 3:
        $procediment_ = "procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
        break;
    case 4:
      $procediment_ ="O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
        break;
      case 5:
        $procediment_="Procedimento interno IT 001.";
    default:
        echo  " ";
        break;
  }
  switch ($prioridade1) {
      case 1:
          $prioridade_1 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
          break;
      case 2:
          $prioridade_1 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
          break;
      case 3:
          $prioridade_1 = "procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
          break;
      case 4:
          $prioridade_1 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
          break;
      case 5:
          $prioridade_1 = "Procedimento interno IT 001.";
      default:
          echo " ";
          break;
    }
    switch ($prioridade2) {
      case 1:
          $prioridade_2 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
          break;
      case 2:
          $prioridade_2 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
          break;
      case 3:
          $prioridade_2 = "procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
          break;
      case 4:
          $prioridade_2 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
          break;
      case 5:
          $prioridade_2 = "Procedimento interno IT 001.";
      default:
          echo "";
          break;
    }
    switch ($prioridade3) {
      case 1:
          $prioridade_3 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
          break;
      case 2:
          $prioridade_3 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
          break;
      case 3:
          $prioridade_3 = "procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
          break;
      case 4:
          $prioridade_3 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
          break;
      case 5:
          $prioridade_3 = "Procedimento interno IT 001.";
      default:
          echo "";
          break;
    }
    switch ($prioridade4) {
      case 1:
          $prioridade_4 = "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
          break;
      case 2:
          $prioridade_4 = "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
          break;
      case 3:
          $prioridade_4 = "procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
          break;
      case 4:
          $prioridade_4 = "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
          break;
      case 5:
          $prioridade_4 = "Procedimento interno IT 001.";
      default:
          echo "";
          break;
    } 
    $database   = "maquinas";

    $ronn = new mysqli($servername, $username, $password, $database);
    if ($ronn->connect_error) {
        die("Connection failed: " . $ronn->connect_error);
    }
    $sql = "SELECT 
                CODM,
                versao_maquina,
                maquina_de_ensaio_universal_analise_quimica,
                modelo_maquina_de_ensaio,
                certificado_de_calibracao_maquina_de_ensaio,
                termohigrometro,
                certificado_de_calibracao_termohigrometro
            FROM analise_quimica
            
            ORDER BY CODM DESC
            LIMIT 1";
    
    
    $result = $ronn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        // Se encontrou, armazena os dados do registro
        $row = $result->fetch_assoc();
    
        $codm           = $row['CODM'];
        $versao_maquina = $row['versao_maquina'];
        $maquina_de_ensaio_universal = $row['maquina_de_ensaio_universal_analise_quimica'];
        $modelo_maquina_de_ensaio    = $row['modelo_maquina_de_ensaio'];
        $certificado_de_calibracao_maquina_de_ensaio = $row['certificado_de_calibracao_maquina_de_ensaio'];
        $termohigrometro = $row['termohigrometro'];
        $certificado_de_calibracao_termohigrometro   = $row['certificado_de_calibracao_termohigrometro'];
    } else {
        // Caso não encontre o registro, define variáveis vazias ou exibe uma mensagem
        $codm = $versao_maquina = $maquina_de_ensaio_universal = 
        $modelo_maquina_de_ensaio = $certificado_de_calibracao_maquina_de_ensaio                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        = $termohigrometro =
        $certificado_calibracao_termohigrometro = $certificado_de_calibracao_termohigrometro = "";
        echo "<p>Registro não encontrado.</p>";
    }
?>

<form id="pdfForm" method="POST" action="requinstidaedits.php">

            <div class="header-relatorio"><h1>Análise Química.</h1>

            <div class="responsavel">
    <label for="responsavel">Responsável pelo Relatório:</label>
    <select id="responsavel" name="responsavel" required >
    <option value="<?php echo $responsavel; ?>"><?php echo $responsavel; ?></option>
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
    <label for="endereco">Endereço: <?php echo htmlspecialchars($_SESSION['END_EMPRESA'] ); ?></label>
            <h3>Número de Relatório: <?php echo $num_relatorio; ?></h3>
            <h2>Teste Solicitado</h2>  
            <p>Teste(s)/Análise(s) Solicitado(a): Ensaio de Tração</p>
    
            <h2>Resultados</h2>
    <table>
        <tr> <?php echo $_SESSION['material']; ?> <tr>
        <tr>Composição (% peso)<tr>
    <th></th>
            <th>C </th>
            <th>Mn</th>
            <th>P </th>
            <th>S </th>
            <th>Si</th>
            <th>Cr</th>
            <th>Ni</th>
            <th>Mo</th>
            <th>Cu</th>
            <th>N </th>
            <th>Al</th>
            <th>V </th>
            <th>W </th>
        </tr>
    <tr>
<td>Min.        
        </td>
            <td><?php echo $C_min  ;?></td>
            <td><?php echo $Mn_min ;?></td>
            <td><?php echo $P_min  ;?></td>
            <td><?php echo $S_min  ;?></td>
            <td><?php echo $Si_min ;?></td>
            <td><?php echo $Cr_min ;?></td>
            <td><?php echo $Ni_min ;?></td>
            <td><?php echo $Mo_min ;?></td>
            <td><?php echo $Cu_min ;?></td>
            <td><?php echo $N_min  ;?></td>
            <td><?php echo $Al_min ;?></td>
            <td><?php echo $V_min  ;?></td>
            <td><?php echo $W_min  ;?></td>
        </tr>
        <tr>
<td>Max.        
        </td>
            <td><?php echo $C_max  ;?></td>
            <td><?php echo $Mn_max ;?></td>
            <td><?php echo $P_max  ;?></td>
            <td><?php echo $S_max  ;?></td>
            <td><?php echo $Si_max ;?></td>
            <td><?php echo $Cr_max ;?></td>
            <td><?php echo $Ni_max ;?></td>
            <td><?php echo $Mo_max ;?></td>
            <td><?php echo $Cu_max ;?></td>
            <td><?php echo $N_max  ;?></td>
            <td><?php echo $Al_max ;?></td>
            <td><?php echo $V_max  ;?></td>
            <td><?php echo $W_max  ;?></td>
        </tr>
        <tr>
                <td>Obtido.</td>
                    <td><input type="number" id="C"  name="C"  maxlength="7"  value="<?php echo $C; ?>" step="0.001"  max="9999.99" 
                    oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
                    <td><input type="number" id="Mn"  name="Mn"  maxlength="7"  value="<?php echo $Mn; ?>" step="0.001"  max="9999.99" 
                    oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
                    <td><input type="number" id="P"  name="P"  maxlength="7"  value="<?php echo $P; ?>" step="0.001"  max="9999.99" 
                    oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
                    <td><input type="number" id="S"  name="S"  maxlength="7"  value="<?php echo $S; ?>" step="0.001"  max="9999.99" 
                    oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>  
                    <td><input type="number" id="Si"  name="Si"  maxlength="7"  value="<?php echo $Si; ?>" step="0.001"  max="9999.99" 
                    oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
                    <td><input type="number" id="Cr"  name="Cr"  maxlength="7"  value="<?php echo $Cr; ?>" step="0.001"  max="9999.99" 
                    oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
                    <td><input type="number" id="S"  name="Ni"  maxlength="Ni"  value="<?php echo $Ni; ?>" step="0.001"  max="9999.99" 
                    oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
                    <td><input type="number" id="Mo"  name="Mo"  maxlength="7"  value="<?php echo $Mo; ?>" step="0.001"  max="9999.99" 
                    oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>                        
                    <td><input type="number" id="Cu"  name="Cu"  maxlength="7"  value="<?php echo $Cu; ?>" step="0.001"  max="9999.99" 
                    oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
                    <td><input type="number" id="N"  name="N"  maxlength="7"  value="<?php echo $N; ?>" step="0.001"  max="9999.99" 
                    oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>  
                    <td><input type="number" id="Al"  name="Al"  maxlength="7"  value="<?php echo $Al; ?>" step="0.001"  max="9999.99" 
                    oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>      
                    <td><input type="number" id="V"  name="V"  maxlen9gth="7"  value="<?php echo $V; ?>" step="0.001"  max="9999.99" 
                    oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>  
                    <td><input type="number" id="W"  name="W"  maxlength="7"  value="<?php echo $W; ?>" step="0.001"  max="9999.99" 
                    oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
        
                </tr>
            </table>
            <table>
        <tr> Composição (% peso)<tr>
    <th></th>

            <th>Co</th>
            <th>Ti</th>
            <th>Pb</th>
            <th>B </th>
            <th>Ca</th>
            <th>Mg</th>
            <th>Ce</th>
            <th>Zr</th>
            <th>Ta</th>
            <th>Sn</th>

        </tr>
    <tr>
<td>Min.</td>
            <td><?php echo $Co_min ;?></td>
            <td><?php echo $Ti_min ;?></td>
            <td><?php echo $Pb_min ;?></td>
            <td><?php echo $B_min  ;?></td>
            <td><?php echo $Ca_min ;?></td>
            <td><?php echo $Mg_min ;?></td>
            <td><?php echo $Ce_min ;?></td>
            <td><?php echo $Zr_min ;?></td>
            <td><?php echo $Ta_min ;?></td>
            <td><?php echo $Sn_min ;?></td>
    </tr>
    <tr>
<td>Max.</td>
            <td><?php echo $Co_max ;?></td>
            <td><?php echo $Ti_max ;?></td>
            <td><?php echo $Pb_max ;?></td>
            <td><?php echo $B_max  ;?></td>
            <td><?php echo $Ca_max ;?></td>
            <td><?php echo $Mg_max ;?></td>
            <td><?php echo $Ce_max ;?></td>
            <td><?php echo $Zr_max ;?></td>
            <td><?php echo $Ta_max ;?></td>
            <td><?php echo $Sn_max ;?></td>

</tr>

<tr>
<td>Obtido.     </td>
            <td><input type="number" id="Co"  name="Co"  maxlength="7"  value="<?php echo $Co; ?>" step="0.001"  max="9999.99" 
            oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
            <td><input type="number" id="Ti"  name="Ti"  maxlength="7"  value="<?php echo $Ti; ?>" step="0.001" max="9999.99" 
            oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
            <td><input type="number" id="Pb"  name="Pb"  maxlength="7"  value="<?php echo $Pb; ?>" step="0.001" max="9999.99" 
            oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
            <td><input type="number" id="B"   name="B"   maxlength="7"  value="<?php echo $B;  ?>" step="0.001" max="9999.99" 
            oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
            <td><input type="number" id="Ca"  name="Ca"  maxlength="7"  value="<?php echo $Ca; ?>" step="0.001" max="9999.99" 
            oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
            <td><input type="number" id="Mg"  name="Mg"  maxlength="7"  value="<?php echo $Mg; ?>" step="0.001" max="9999.99" 
            oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
            <td><input type="number" id="Ce"  name="Ce"  maxlength="7"  value="<?php echo $Ce; ?>" step="0.001" max="9999.99" 
            oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
            <td><input type="number" id="Zr"  name="Zr"  maxlength="7"  value="<?php echo $Zr; ?>" step="0.001" max="9999.99" 
            oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td>                        
            <td><input type="number" id="Ta"  name="Ta"  maxlength="7"  value="<?php echo $Ta; ?>" step="0.001" max="9999.99" 
            oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
            <td><input type="number" id="Sn"  name="Sn"  maxlength="7"  value="<?php echo $Sn; ?>" step="0.001" max="9999.99" 
            oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
        </tr>
        </table>
        <h2>Conclusão/Observação</h2>
            <label for="conclusao">Conclusão:</label><br>
            <input type="text" id="conclusao" name="conclusao"     maxlength="196"    value="<?php echo $conclusao; ?>" required><br>
            <label for="comentarios">Comentários:</label><br>
            <input type="text" id="comentarios" name="comentarios" maxlength="196"    value="<?php echo $comentarios; ?> " ><br><br>
<div class="table-container">
    <!-- Tabela de Equipamentos -->
    <table class="tabela_maquina">
    <thead>
            <tr>
                <th colspan="3" class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>▪ <?php echo $maquina_de_ensaio_universal ;?></td>
                <td><?php echo $modelo_maquina_de_ensaio ;?></td>
            </tr>
            <tr>
                <td>Certificado de Calibração n°</td>
                <td><?php echo $certificado_de_calibracao_maquina_de_ensaio ;?></td>
            </tr>
            <tr>
                <td>▪ <?php echo $termohigrometro ;?></td>
                <td></td>
            </tr>
            <tr>
                <td>Certificado de Calibração n°</td>
                <td><?php echo $certificado_de_calibracao_termohigrometro ;?></td>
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
    <td><label class="escolha_titulo" for="procedimentInput">Procedimentos/Métodos:</label></td><br>
        <td> <select id="procedimentInput" name="procediment" >
                <option value="<?php echo $procediment; ?>"> <?php echo $procediment_; ?> </option>
                <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</option>
                <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                <option value="3">Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)</option>
                <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                <option value="5">Procedimento interno IT 001.</option>
            </select></td><br>
            <td> <select id="prioridade1Input" name="prioridade1" >
            <option value="<?php echo $prioridade1; ?>"><?php echo $prioridade_1; ?></option>
                <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</option>
                <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                <option value="3">Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)</option>
                <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                <option value="5">Procedimento interno IT 001.</option>
            </select></td><br>
            <td> <select id="prioridade2Input" name="prioridade2" >
            <option value="<?php echo $prioridade2; ?>"><?php echo $prioridade_2; ?> </option>
                <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</option>
                <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                <option value="3">Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)</option>
                <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                <option value="5">Procedimento interno IT 001.</option>
            </select></td><br>
            <td> <select id="prioridade3Input" name="prioridade3" >
            <option value="<?php echo $prioridade3; ?>"><?php echo $prioridade_3; ?> </option>
                <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</option>
                <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                <option value="3">Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)</option>
                <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                <option value="5">Procedimento interno IT 001.</option>
            </select></td><br>
            <td> <select id="prioridade4Input" name="prioridade4" >
            <option value="<?php echo $prioridade4; ?>"><?php echo $prioridade_4; ?> </option>
                <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</option>
                <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                <option value="3">Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)</option>
                <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                <option value="5">Procedimento interno IT 001.</option>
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