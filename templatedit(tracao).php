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
        width: 1600px;
        margin: 10px;
        align-items: baseline
    }
    .tabela_maquina{
    border-collapse: collapse;

    width: 800; /* Ajuste conforme necessário */
        margin-right: 10px; /* Espaço entre as tabelas */
        display: inline-block;
    }
    th, td {
        border: 1px solid black;
        padding: 8px;
        text-align: left;
    }
    .ativa{
        border: 0px;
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
// Variáveis do PHP
$ano = date("y"); // Obtém o ano atual
$cliente_id = str_pad($_SESSION['cliente_id'], 4, "0", STR_PAD_LEFT); // Código do cliente formatado com 4 dígitos
$os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT); // Número da ordem de serviço formatado com 4 dígitos
$cod_teste = 1; // Código do teste (fixo neste caso)

$sql_revisao = "SELECT MAX(revisao) AS max_revisao, ensaio_tracao, endereco, Limite_Resistencia, Limite_Escoamento, Alongamento, Reducao_Area, conclusao, comentarios, procediment, prioridade, prioridade1, prioridade2, prioridade3, prioridade4 
                FROM ensaio_tracao 
                WHERE id = '$ordem_servico' 
                AND revisao = (SELECT MAX(revisao) FROM ensaio_tracao WHERE id = '$ordem_servico')";
$result_revisao = $ronn->query($sql_revisao);
    
if ($result_revisao) {
    $row = $result_revisao->fetch_assoc();
    // Verifica se a consulta retornou algum resultado
    if ($row['max_revisao'] !== null) {
        // Incrementa o valor máximo da revisão em 1
        $max_revisao = $row['max_revisao'] + 1;
    } else {
        // Se não houver registros correspondentes, define a revisão como 1
        $max_revisao = 1;
    }
        // Armazena também o valor de ensaio_tracao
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
        $Alongamento  = $row['Alongamento'];
        $Reducao_Area = $row['Reducao_Area'];
        $Limite_Resistencia = $row['Limite_Resistencia'];
        $Limite_Escoamento  = $row['Limite_Escoamento'];
        

    // Agora você pode usar $max_revisao e $ensaio_tracao como desejado
    $revisao = $max_revisao;
} else {
    // Se houver um erro na consulta
    echo "Erro ao executar a consulta: " . $conn->error;
}

$_SESSION['revisao'] = $max_revisao;
echo $_SESSION['revisao']  .  '<br>';
echo  $_SESSION['ordem_servico'];

// Número de relatório
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R00$revisao";

 echo ' Esse fulano mora na ' .     $endereco .          '<br>';
 echo ' o ensaio de tração :' .     $ensaio_tracao .     '<br>';
 echo ' o Limite de Resistência :' .$Limite_Resistencia .'<br>';
 echo ' o Limite_Escoamento :' .    $Limite_Escoamento . '<br>';
 echo ' o Alongamento :' .          $Alongamento .       '<br>';
 echo ' a Reducao_Area :' .         $Reducao_Area .      '<br>';
 echo ' a conclusão foi: '  .       $conclusao .         '<br>';
 echo ' o comentarios :' .          $comentarios .       '<br>';
 echo ' a prioridade: ' .           $prioridade .        '<br>';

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
  
 // seguinte se ele fizer a parte de conseguir fazer o select do endereço mass caso isso aconteça 
?>

<form id="pdfForm" method="POST" action="retesticidaedit.php">

                <h1>Ensaio de Tração</h1>
                <h2>Informações do Cliente</h2>    
                <p>Versão: <?php echo htmlspecialchars($_SESSION['versao'] ); ?></p>
                <p>Nome do Cliente: <?php echo htmlspecialchars($_SESSION['cliente'] ); ?></p>
                <label for="endereso">Endereço:</label>
                <input type="text" id="endereco" name="endereco" value=" <?php echo $endereco; ?> " required><br>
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
                        <td><input type="number" id="Limite_Resistencia" name="Limite_Resistencia" placeholder=" <?php echo $Limite_Resistencia; ?> "  step="0.001" ></td>
                        <td><input type="number" id="Limite_Escoamento"  name="Limite_Escoamento"  placeholder=" <?php echo $Limite_Escoamento; ?>"    step="0.001" ></td>
                        <td><input type="number" id="Alongamento"        name="Alongamento"        placeholder=" <?php echo $Alongamento; ?>"          step="0.001" ></td>
                        <td><input type="number" id="Reducao_Area"       name="Reducao_Area"       placeholder=" <?php echo $Reducao_Area; ?>"         step="0.001" ></td>
                    </tr>
                </table>
        
                <h2>Conclusão/Observação</h2>
        
                <label for="conclusao">Conclusão:</label><br>
                <input type="text" id="conclusao" name="conclusao" value="   <?php echo $conclusao; ?>" required><br>
                <label for="comentarios">Comentários:</label><br>
                <input type="text" id="comentarios" name="comentarios" value="  <?php echo $comentarios; ?> " ><br><br>
                
        
                <div class="table-container">
        <!-- Tabela de Equipamentos -->
        <table class="tabela_maquina">
            <td class="ativa">Equipamentos Utilizados na Realização dos Ensaios</td>
            <tbody>
                <tr>
                    <td>▪ Máquina de Ensaio Universal</td>
                    <td>EQ-QS: 006</td>
                    <td>Modelo: UPB-20</td>
                </tr>
                <tr>
                    <td>Certificado de Calibração n°</td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>▪ Paquímetro Universal</td>
                    <td>EQ-QS: 008</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Certificado de Calibração n°</td>
                    <td></td>
                    <td>35929</td>
                </tr>
                <tr>
                    <td>▪ Termohigrômetro</td>
                    <td>EQ-QS: 012</td>
                    <td></td>
                </tr>
                <tr>
                    <td>Certificado de Calibração n°</td>
                    <td></td>
                    <td>C/0535/19</td>
                </tr>
            </tbody>
        </table>

        <!-- Tabela de Condições Ambientais -->

        <table class="tabela_maquina">
            <td class="ativa">Condições Ambientais dos Ensaios</td>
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

                <!-- <h2>Data de Recebimento & Responsabilidade Técnica</h2>
                <p>Data de Recebimento: <?php echo htmlspecialchars($_SESSION['data_entrada'] ); ?></p>
                <p>Data de Conclusão: <?php echo htmlspecialchars($_SESSION['data_prevista'] ); ?></p>
                <p>Pessoal Técnico: <?// por enquanto vai ter que ser um Leo "Leonardo" ?></p> -->
                <table>
                <thead>
                <td class="ativa">Datas de Recepção, Conclusão e Responsáveis Técnicos</td>
    
            <tr>
                <th>Data de Recepção</th>
                <th>Data de Conclusão</th>
                <th>Responsáveis Técnicos</th>
                <th>Responsáveis Técnicos</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($_SESSION['data_entrada']))); ?></td>
                <td><?php echo htmlspecialchars(date('d/m/Y', strtotime($_SESSION['data_prevista']))); ?></td>
                <td>"Leonardo Martins T.<br>Técnico de Laboratório"
                <td>"Johnny A. Pereira<br>Técnico Responsável<br>CREA SP 5063009411"</td>
            </tr>
        </tbody>
    </table>
    <h4>Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório.																	

    </h4>

<!-- ainda preciso ver oque disso realmente é importante  -->
<h5>'Formulário n° QS-LAB-002 Rev.: 00<?php echo $revisao?>'</h5>

<button class="bts" type="submit" name="submit">Cadastrar</button>
    </form>
</div>














</body>
</html>