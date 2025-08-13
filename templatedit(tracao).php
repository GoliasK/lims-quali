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

$stmtm = $monn->prepare("SELECT Limite_Resistencia_min, Limite_Escoamento_min, Alongamento_min, Reducao_Area_min, Limite_Resistencia_max, Limite_Escoamento_max, Alongamento_max, Reducao_Area_max FROM especificacao WHERE amostra = ? AND versao = (SELECT MAX(versao) FROM especificacao WHERE amostra = ?)");
$stmtm->bind_param("ss", $_SESSION['material'], $_SESSION['material']);

$stmtm->execute();
$stmtm->bind_result( $Limite_Resistencia_min, $Limite_Escoamento_min, $Alongamento_min, $Reducao_Area_min, $Limite_Resistencia_max, $Limite_Escoamento_max, $Alongamento_max, $Reducao_Area_max);

if ($stmtm->fetch()) {
    $_SESSION['Limite_Resistencia_min'] = $Limite_Resistencia_min;
    $_SESSION['Limite_Escoamento_min']  =  $Limite_Escoamento_min;
    $_SESSION['Alongamento_min']        =        $Alongamento_min;
    $_SESSION['Reducao_Area_min']       =       $Reducao_Area_min;
    $_SESSION['Limite_Resistencia_max'] = $Limite_Resistencia_max;
    $_SESSION['Limite_Escoamento_max']  =  $Limite_Escoamento_max; // Corrigido o nome da variável
    $_SESSION['Alongamento_max']        =        $Alongamento_max;
    $_SESSION['Reducao_Area_max']       =       $Reducao_Area_max; // Corrigido o nome da variável
 
} else {
    echo "Error: 1" . $stmtm->error;
}
$ano = date("y"); // Obtém o ano atual
$cliente_id = str_pad($_SESSION['cliente_id'], 4, "0", STR_PAD_LEFT); // Código do cliente formatado com 4 dígitos
$os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT); // Número da ordem de serviço formatado com 4 dígitos
$cod_teste = 14; // Código do teste (fixo neste caso)

$sql_revisao = "SELECT MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia, responsavel, ensaio_tracao, endereco, Limite_Resistencia, Limite_Escoamento, Alongamento, Reducao_Area, conclusao, comentarios, procediment, prioridade, prioridade1, prioridade2, prioridade3, prioridade4 
                FROM ensaio_tracao 
                WHERE id = '$ordem_servico' 
                AND sequencia = (SELECT MAX(sequencia) FROM ensaio_tracao WHERE id = '$ordem_servico')";
$result_revisao = $ronn->query($sql_revisao);
    
if ($result_revisao) {
    $row = $result_revisao->fetch_assoc();
    // Verifica se a consulta retornou algum resultado
    if ($row['max_revisao'] !== null) {
        // Incrementa o valor máximo da revisão em 1
        $max_revisao = $row['max_revisao'] + 1;
    } else {
        $max_revisao = 1;
    }
    function substituir_php_por_hifen($string) {
        return empty($string) ? '-' : $string;
    }
    $responsavel      =  $row['responsavel'];
    $ensaio_tracao    =$row['ensaio_tracao'];
        $endereco     =     $row['endereco'];
        $conclusao    =    $row['conclusao'];
        $comentarios  =  $row['comentarios'];
        $procediment  =  $row['procediment'];
        $prioridade   =   $row['prioridade'];
        $prioridade1  =  $row['prioridade1'];
        $prioridade2  =  $row['prioridade2'];
        $prioridade3  =  $row['prioridade3'];
        $prioridade4  =  $row['prioridade4'];
        $Alongamento  = (float) substituir_php_por_hifen($row['Alongamento']);
        $Reducao_Area = (float) substituir_php_por_hifen($row['Reducao_Area']);
        $Limite_Resistencia = (float) substituir_php_por_hifen($row['Limite_Resistencia']);
        $Limite_Escoamento  =  (float) substituir_php_por_hifen($row['Limite_Escoamento']);
    $revisao = $max_revisao;
} else {
    echo "Erro ao executar a consulta: " . $conn->error;
}
$_SESSION['revisao'] = $max_revisao;

$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R00$revisao";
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
        $procediment_ = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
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
          $prioridade_1 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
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
          $prioridade_2 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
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
          $prioridade_3 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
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
          $prioridade_4 = "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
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
    
    // Recebe o parâmetro que identifica o registro (neste exemplo, 'versao_maquina')
    $versao_maquina_param = isset($_GET['versao_maquina']) ? $_GET['versao_maquina'] : '';
    $versao_maquina_param = $ronn->real_escape_string($versao_maquina_param);
    
    // Query para buscar o registro atual na tabela 'ensaio_tracao'
    $sql = "SELECT 
                CODM,
                versao_maquina,
                maquina_de_ensaio_universal_ensaio_tracao,
                modelo_maquina_de_ensaio,
                certificado_de_calibracao_maquina_de_ensaio,
                paquimetro_universal,
                certificado_de_calibracao_paquimetro_universal,
                termohigrometro,
                certificado_de_calibracao_termohigrometro
            FROM ensaio_tracao
            
            ORDER BY CODM DESC
            LIMIT 1";
    
    
    $result = $ronn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        // Se encontrou, armazena os dados do registro
        $row = $result->fetch_assoc();
    
        $codm = $row['CODM'];
        $versao_maquina = $row['versao_maquina'];
        $maquina_de_ensaio_universal_ensaio_tracao   = $row['maquina_de_ensaio_universal_ensaio_tracao'];
        $modelo_maquina_de_ensaio = $row['modelo_maquina_de_ensaio'];
        $certificado_de_calibracao_maquina_de_ensaio = $row['certificado_de_calibracao_maquina_de_ensaio'];
        $paquimetro_universal = $row['paquimetro_universal'];
        $certificado_de_calibracao_paquimetro_universal = $row['certificado_de_calibracao_paquimetro_universal'];
        $termohigrometro  = $row['termohigrometro'];
        $certificado_de_calibracao_termohigrometro   = $row['certificado_de_calibracao_termohigrometro'];
    } else {
        // Caso não encontre o registro, define variáveis vazias ou exibe uma mensagem
        $codm = $versao_maquina = $maquina_de_ensaio_universal_ensaio_tracao = $modelo_maquina_de_ensaio =
        $certificado_de_calibracao_maquina_de_ensaio = $paquimetro_universal =
        $certificado_de_calibracao_paquimetro_universal = $termohigrometro =
        $certificado_calibracao_termohigrometro = $certificado_de_calibracao_termohigrometro = "";
        echo "<p>Registro não encontrado.</p>";
    }
 
?>
<form id="pdfForm" method="POST" action="retesticidaedit.php">

    <div class="header-relatorio"><h1>Ensaio de Tração.</h1>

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
    <th></th>

        <th>Limite de Resistência (MPa)   </th>
            <th>Limite de Escoamento (MPa)</th>
            <th>Alongamento (%)           </th>
            <th>Redução de Área (%)       </th>
        </tr>
    <tr>
            <td>Min.</td>
            <td><?php echo $Limite_Resistencia_min; ?></td>
            <td><?php echo $Limite_Escoamento_min ; ?></td>
            <td><?php echo $Alongamento_min ;       ?></td>
            <td><?php echo $Reducao_Area_min ;      ?></td>
        </tr>
        <tr>
            <td>Max.</td>
            <td><?php echo $Limite_Resistencia_max ; ?></td>
            <td><?php echo $Limite_Escoamento_max ;  ?></td>
            <td><?php echo $Alongamento_max ;        ?></td>
            <td><?php echo $Reducao_Area_max ;       ?></td>
        </tr>
        
        <tr>
            <td>Obtido.</td>
            <td><input type="number" id="Limite_Resistencia" name="Limite_Resistencia" maxlength="7"    value="<?php echo htmlspecialchars($Limite_Resistencia); ?>"  step="0.001" max="9999.99" 
            oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
            <td><input type="number" id="Limite_Escoamento"  name="Limite_Escoamento"  maxlength="7"    value="<?php echo $Limite_Escoamento; ?>"    step="0.001" max="9999.99" 
            oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
            <td><input type="number" id="Alongamento"        name="Alongamento"        maxlength="7"    value="<?php echo $Alongamento; ?>"          step="0.001" max="9999.99" 
            oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
            <td><input type="number" id="Reducao_Area"       name="Reducao_Area"       maxlength="7"    value="<?php echo $Reducao_Area; ?>"         step="0.001" max="9999.99" 
            oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
        </tr>
    </table>

    <h2>Conclusão/Observação</h2>

    <label for="conclusao">Conclusão:</label><br>
    <input type="text" id="conclusao"   name="conclusao"   maxlength="196"  value="<?php echo $conclusao; ?>" required><br>
    <label for="comentarios">Comentários:</label><br>
    <input type="text" id="comentarios" name="comentarios" maxlength="196"  value="<?php echo $comentarios; ?> " ><br><br>
    
        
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
            <td>▪ <?php echo htmlspecialchars($maquina_de_ensaio_universal_ensaio_tracao ); ?></td>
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