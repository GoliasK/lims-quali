    <!DOCTYPE html>
    <html lang="pt-br">
    <head>
    <meta charset="UTF-8">
    <title>Gerar PDF com imagem</title>
    <link rel='stylesheet' href='style.css'>
    <style>
    :root{
        --bg:#f6f7fb;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e5e7eb;
        --primary:#2563eb;--primary-2:#1e40af;--radius:12px;
        --shadow:0 1px 2px rgba(16,24,40,.08),0 2px 10px rgba(16,24,40,.06);
    }
    *{box-sizing:border-box} html{scroll-behavior:smooth}
    body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:var(--text);margin:0;line-height:1.35}
    .cabecalho{position:sticky;top:0;z-index:10;background:var(--card);border-bottom:1px solid var(--border)}
    .cabecalho__menu{max-width:1100px;margin:0 auto;padding:10px 16px;display:flex;gap:10px;flex-wrap:wrap}
    .cabecalho__menu__link{padding:8px 12px;border-radius:10px;text-decoration:none;color:var(--text);border:1px solid transparent}
    .cabecalho__menu__link:hover{background:#f1f5f9;border-color:var(--border)}
    .container{max-width:1100px;margin:24px auto;padding:0 16px}
    .card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:18px;margin-bottom:16px}
    .header-relatorio{display:flex;justify-content:space-between;align-items:center;gap:16px;border:none;padding:0;margin-bottom:8px}
    .header-relatorio h1{margin:0;font-size:24px}
    .responsavel label{font-size:.9rem;color:var(--muted)}
    h1,h2,h3{margin:8px 0 12px} h2{font-size:18px} h3{font-size:16px;color:var(--muted)}
    label{display:block;font-size:.9rem;color:var(--muted);margin-bottom:6px}
    input[type=text],input[type=number],select,textarea,input[type=file]{width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:10px;background:#fff;font-size:.95rem}
    input[type=number]{text-align:center}
    textarea{min-height:90px;resize:vertical}
    input:focus,select:focus,textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.18)}
    .grid{display:grid;gap:12px}.grid-2{grid-template-columns:1fr}@media(min-width:768px){.grid-2{grid-template-columns:1fr 1fr}}
    .table{width:100%;border-collapse:separate;border-spacing:0;font-size:.95rem}
    .table thead th{background:#f8fafc;font-weight:600;text-align:left;padding:12px;border-top:1px solid var(--border);border-left:1px solid var(--border);border-right:1px solid var(--border)}
    .table tbody td{padding:12px;border-left:1px solid var(--border);border-right:1px solid var(--border);vertical-align:top;text-align:center}
    .table tbody tr+tr td{border-top:1px solid var(--border);text-align:center}
    .tabela-titulo{text-align:center;font-weight:600;padding:8px 0}
    .bts{background:var(--primary);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer;font-weight:600;transition:transform .05s ease,background .2s ease}
    .bts:hover{background:var(--primary-2)} .bts:active{transform:translateY(1px)}
    .muted{color:var(--muted)} .mb-0{margin-bottom:0}
    .composition-table th, .composition-table td { text-align:center; padding:8px; border:1px solid var(--border); text-align:center}
    .centro{ text-align:center; }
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
    <main class="container">
    <form id="pdfForm" method="POST" action="retesticidaedit.php">

        <div class="header-relatorio card">
      <h1 class="mb-0">Ensaio de Tração.</h1>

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
     <section class="card">
        <h2>Informações do Cliente</h2>    
        <p>Versão: <?php echo htmlspecialchars($_SESSION['versao'] ); ?></p>
        <p>Nome do Cliente: <?php echo htmlspecialchars($_SESSION['cliente'] ); ?></p>
        <label for="endereco">Endereço: <?php echo htmlspecialchars($_SESSION['END_EMPRESA'] ); ?></label>
        <h3>Número de Relatório: <?php echo $num_relatorio; ?></h3>
        <h2>Teste Solicitado</h2>  
        <p>Teste(s)/Análise(s) Solicitado(a): Ensaio de Tração</p>
</section>

         <section class="card">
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
                <td class="centro"><?php echo $Limite_Resistencia_min; ?></td>
                <td class="centro"><?php echo $Limite_Escoamento_min ; ?></td>
                <td class="centro"><?php echo $Alongamento_min ;       ?></td>
                <td class="centro"><?php echo $Reducao_Area_min ;      ?></td>
            </tr>
            <tr>
                <td>Max.</td>
                <td class="centro"><?php echo $Limite_Resistencia_max ; ?></td>
                <td class="centro"><?php echo $Limite_Escoamento_max ;  ?></td>
                <td class="centro"><?php echo $Alongamento_max ;        ?></td>
                <td class="centro"><?php echo $Reducao_Area_max ;       ?></td>
            </tr>
            
            <tr>
                <td>Obtido.</td>
                <td><input type="number" id="Limite_Resistencia" name="Limite_Resistencia" maxlength="7"     value="<?php echo htmlspecialchars($Limite_Resistencia); ?>"  step="0.001" max="9999.99" 
                oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
                <td><input type="number" id="Limite_Escoamento"  name="Limite_Escoamento"  maxlength="7"    value="<?php echo $Limite_Escoamento; ?>"    step="0.001" max="9999.99" 
                oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
                <td><input type="number" id="Alongamento"        name="Alongamento"        maxlength="7"    value="<?php echo $Alongamento; ?>"          step="0.001" max="9999.99" 
                oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
                <td><input type="number" id="Reducao_Area"       name="Reducao_Area"       maxlength="7"    value="<?php echo $Reducao_Area; ?>"         step="0.001" max="9999.99" 
                oninput="if(this.value > 9999.99) this.value = 9999.99; if(this.value < 0) this.value = '';"></td> 
            </tr>
        </table>
</section>
<section class="card"> 
        <h2>Conclusão/Observação</h2>

        <label for="conclusao">Conclusão:</label><br>
        <input type="text" id="conclusao"   name="conclusao"   maxlength="196"  value="<?php echo $conclusao; ?>" required><br>
        <label for="comentarios">Comentários:</label><br>
        <input type="text" id="comentarios" name="comentarios" maxlength="196"  value="<?php echo $comentarios; ?> " ><br><br>
        </section>

    <section class="grid grid-2">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>▪ <?php echo htmlspecialchars($maquina_de_ensaio_universal_ensaio_tracao); ?></td><td>Modelo: <?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($certificado_de_calibracao_maquina_de_ensaio); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($paquimetro_universal); ?></td><td><?php echo htmlspecialchars($certificado_de_calibracao_paquimetro_universal); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($termohigrometro); ?></td><td><?php echo htmlspecialchars($certificado_de_calibracao_termohigrometro); ?></td></tr>
          </tbody>
        </table>
      </div>

      <div class="card">
        <div class="tabela-titulo">Condições Ambientais dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>Temperatura de realização do ensaio/análise</td><td>22°C</td></tr>
            <tr><td>Condições Ambientais</td><td></td></tr>
            <tr><td>Temperatura</td><td>22°C</td></tr>
            <tr><td>Umidade</td><td>50%</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <section class="card">
      <h2>Procedimentos / Métodos</h2>
      <div class="grid grid-2">
        <div>
          <label for="procedimentInput">Procedimento principal</label>
          <select id="procedimentInput" name="procediment">
            <?php if ($procediment): ?>
              <option value="<?php echo htmlspecialchars($procediment); ?>">
                <?php echo htmlspecialchars($procediment_label ?: $procediment); ?>
              </option>
            <?php else: ?>
              <option value="">Selecione o procedimento</option>
            <?php endif; ?>
            <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</option>
                        <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                        <option value="3">Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)</option>
                        <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                        <option value="5">Procedimento interno IT 001.</option>
          </select>
        </div>
        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <?php if ($prioridade1): ?>
              <option value="<?php echo htmlspecialchars($prioridade1); ?>">
                <?php echo htmlspecialchars($prioridade1_label ?: $prioridade1); ?>
              </option>
            <?php else: ?>
              <option value="">Selecione o procedimento</option>
            <?php endif; ?>
            <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</option>
            <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
            <option value="3">Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)</option>
            <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
            <option value="5">Procedimento interno IT 001.</option>
          </select>
        </div>
        <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2">
            <?php if ($prioridade2): ?>
              <option value="<?php echo htmlspecialchars($prioridade2); ?>">
                <?php echo htmlspecialchars($prioridade2_label ?: $prioridade2); ?>
              </option>
            <?php else: ?>
              <option value="">Selecione o procedimento</option>
            <?php endif; ?>
 <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</option>
                        <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                        <option value="3">Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)</option>
                        <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                        <option value="5">Procedimento interno IT 001.</option>
          </select>
        </div>
        <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="prioridade3Input" name="prioridade3">
            <?php if ($prioridade3): ?>
              <option value="<?php echo htmlspecialchars($prioridade3); ?>">
                <?php echo htmlspecialchars($prioridade3_label ?: $prioridade3); ?>
              </option>
            <?php else: ?>
              <option value="">Selecione o procedimento</option>
            <?php endif; ?>
<option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</option>
                        <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                        <option value="3">Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)</option>
                        <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                        <option value="5">Procedimento interno IT 001.</option>
          </select>
        </div>
      </div>
    </section>

        <section class="card">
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
<!--     
 teve que sacrificar o braço para conseguir dar um ataque a mais, e de forma quase que milagrosa, ela no ultimo ataque
         -->
    <button class="bts" type="submit" name="submit">Cadastrar</button>
        </form>
    </div>
    </body>
    </html>
