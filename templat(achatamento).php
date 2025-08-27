<?php
// enxerto padrão para dev — remova display_errors em produção
ini_set('display_errors', '1');
error_reporting(E_ALL);

// 1) start session BEFORE any output
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// 2) configurações de DB (ajuste se necessário)
$servername = "localhost";
$username   = "root";
$password   = "";
$port       = 3306;

// 3) conectar aos bancos (cada DB em uma variável)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $dbCadastro   = new mysqli($servername, $username, $password, "cadastro",   $port);
    $dbRelatorios = new mysqli($servername, $username, $password, "relatorios", $port);
    $dbMaterial   = new mysqli($servername, $username, $password, "material",   $port);
    $dbMaquinas   = new mysqli($servername, $username, $password, "maquinas",   $port);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Erro de conexão com o banco de dados. Consulte o administrador.");
}

// 4) sessão segura e fallbacks
$ordem_servico = (int)($_SESSION['ordem_servico'] ?? 0);
$versao        = $_SESSION['versao']        ?? '';
$cliente       = $_SESSION['cliente']       ?? '';
$endEmpresa    = $_SESSION['END_EMPRESA']   ?? '';
$materialSess  = $_SESSION['material']      ?? '';
$dataEntrada   = $_SESSION['data_entrada']  ?? null;
$dataPrevista  = $_SESSION['data_prevista'] ?? null;
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$cod_teste     = 5; // conforme seu código original (Ensaio de Achatamento)

// 5) calcular revisão de forma consistente
$revisao = 0;
try {
    $stmt = $dbRelatorios->prepare("
        SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao
        FROM ensaio_achatamento
        WHERE id = ?
    ");
    $stmt->bind_param("i", $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc() ?: ['total_revisoes' => 0, 'max_revisao' => null];
    $total_revisoes = (int)$row['total_revisoes'];
    $max_revisao = $row['max_revisao'] !== null ? (int)$row['max_revisao'] : 0;

    // regra: se houver menos de 2 registros, revisao = 0 (primeiras entradas)
    // caso contrário, incrementa a partir do maior valor existente.
    if ($total_revisoes < 2) {
        $revisao = 0;
    } else {
        $revisao = $max_revisao + 1;
    }
} catch (Throwable $e) {
    // se der erro, mantém $revisao = 0 e segue (log em produção)
    $revisao = 0;
}

// 6) numero de relatório
$ano = date("y");
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";

// 7) buscar o último registro de ensaio_achatamento (se existir)
$maquina_de_ensaio          = '';
$modelo_maquina_de_ensaio   = '';
$cert_calib_maquina         = '';
$paquimetro_universal       = '';
$cert_calib_paquimetro      = '';
$termohigrometro            = '';
$cert_calib_termohigrometro = '';
$codm                       = '';
$database   = "maquinas";

$ronn = new mysqli($servername, $username, $password, $database);
if ($ronn->connect_error) {
    die("Connection failed: " . $ronn->connect_error);
}
// Recebe o parâmetro que identifica o registro (neste exemplo, 'versao_maquina')
$versao_maquina_param = isset($_GET['pindulo']) ? $_GET['pindulo'] : '';
$versao_maquina_param = $ronn->real_escape_string($versao_maquina_param);

// Query para buscar o registro atual na tabela 'ensaio_achatamento'
$sql = "SELECT 
            CODM,
            versao_maquina,
            maquina_de_ensaio_universal_ensaio_achatamento,
            modelo_maquina_de_ensaio,
            certificado_de_calibracao_maquina_de_ensaio,
            paquimetro_universal,
            termohigrometro,
            certificado_de_calibracao_paquimetro_universal,
            termohigrometro,
            certificado_de_calibracao_termohigrometro
        FROM ensaio_achatamento
        
        ORDER BY CODM DESC
        LIMIT 1";


$result = $ronn->query($sql);

if ($result && $result->num_rows > 0) {
    // Se encontrou, armazena os dados do registro
    $row = $result->fetch_assoc();

    $codm = $row['CODM'];
    $certificado_de_calibracao_maquina_de_ensaio    = $row['certificado_de_calibracao_maquina_de_ensaio'];                   
    $maquina_de_ensaio_universal_ensaio_achatamento = $row['maquina_de_ensaio_universal_ensaio_achatamento'];
    $modelo_maquina_de_ensaio = $row['modelo_maquina_de_ensaio'];
    $paquimetro_universal     = $row['paquimetro_universal'];
    $certificado_de_calibracao_paquimetro_universal = $row['certificado_de_calibracao_paquimetro_universal'];
    $termohigrometro          = $row['termohigrometro'];
    $certificado_de_calibracao_termohigrometro      = $row['certificado_de_calibracao_termohigrometro'];
} else {
    // Caso não encontre o registro, define variáveis vazias ou exibe uma mensagem
    $codm = $versao_maquina = $maquina_de_ensaio_universal_durometro_de_bancada_modelo = 
    $modelo_maquina_de_ensaio = $certificado_de_calibracao_maquina_de_ensaio = 
    $paquimetro_universal = $certificado_de_calibracao_paquimetro_universal = 
    $termohigrometro = $certificado_calibracao_termohigrometro = 
    $certificado_de_calibracao_termohigrometro = "";
    echo "<p>Registro não encontrado.</p>";
}

try {
    $sql = "SELECT 
                CODM,
                versao_maquina,
                maquina_de_ensaio_universal_ensaio_achatamento,
                modelo_maquina_de_ensaio,
                certificado_de_calibracao_maquina_de_ensaio,
                paquimetro_universal,
                certificado_de_calibracao_paquimetro_universal,
                termohigrometro,
                certificado_de_calibracao_termohigrometro
            FROM ensaio_achatamento
            ORDER BY CODM DESC
            LIMIT 1";
    $res = $dbRelatorios->query($sql);
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $codm                       = $row['CODM'] ?? '';
        $maquina_de_ensaio          = $row['maquina_de_ensaio_universal_ensaio_achatamento'] ?? '';
        $modelo_maquina_de_ensaio   = $row['modelo_maquina_de_ensaio'] ?? '';
        $cert_calib_maquina         = $row['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $paquimetro_universal       = $row['paquimetro_universal'] ?? '';
        $cert_calib_paquimetro      = $row['certificado_de_calibracao_paquimetro_universal'] ?? '';
        $termohigrometro            = $row['termohigrometro'] ?? '';
        $cert_calib_termohigrometro = $row['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // em caso de erro, mantemos as variáveis vazias
}

// fim do bloco PHP preparatório — agora a saída HTML única e limpa
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Ensaio de Achatamento - Formulário</title>
<link rel="stylesheet" href="style.css">
<style>
  :root{
    --bg:#d0d1d4;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e5e7eb;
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
  textarea{min-height:90px;resize:vertical}
  input:focus,select:focus,textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.18)}
  .grid{display:grid;gap:12px}.grid-2{grid-template-columns:1fr}@media(min-width:768px){.grid-2{grid-template-columns:1fr 1fr}}
  .table{width:100%;border-collapse:separate;border-spacing:0;font-size:.95rem}
  .table thead th{background:#f8fafc;font-weight:600;text-align:left;padding:12px;border-top:1px solid var(--border);border-left:1px solid var(--border);border-right:1px solid var(--border)}
  .table tbody td{padding:12px;border-left:1px solid var(--border);border-right:1px solid var(--border);vertical-align:top}
  .table tbody tr+tr td{border-top:1px solid var(--border)}
  .tabela-titulo{text-align:center;font-weight:600;padding:8px 0}
  .bts{background:var(--primary);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer;font-weight:600;transition:transform .05s ease,background .2s ease}
  .bts:hover{background:var(--primary-2)} .bts:active{transform:translateY(1px)}
  .muted{color:var(--muted)} .mb-0{margin-bottom:0}
</style>
</head>
<body class="apresentacao">

<header class="cabecalho">
  <nav class="cabecalho__menu">
    <a class="cabecalho__menu__link" href="index.html">Home</a>
    <a class="cabecalho__menu__link" href="cadastro.html">Cadastro</a>
    <a class="cabecalho__menu__link" href="banco-de-dados.html">Banco de dados</a>
    <a class="cabecalho__menu__link" href="editar.html">Editar Amostras</a>
    <a class="cabecalho__menu__link" href="selecionaros.html">Relatórios</a>
  </nav>
</header>

<main class="container">
  <?php if (!empty($_SESSION['mensagem'])): ?>
    <div class="card" style="border-left:4px solid #f59e0b">
      <?php echo $_SESSION['mensagem']; unset($_SESSION['mensagem']); ?>
    </div>
  <?php endif; ?>

  <form id="pdfForm" method="POST" action="reachamento.php" enctype="multipart/form-data">
    <div class="header-relatorio card">
      <h1 class="mb-0">Ensaio de Achatamento</h1>
      <div class="responsavel">
        <label for="responsavel">Responsável pelo Relatório</label>
        <select id="responsavel" name="responsavel" required>
          <option value="">Selecione um responsável</option>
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
      <p class="muted">Versão: <?php echo htmlspecialchars($versao); ?></p>
      <p class="muted">Nome do Cliente: <?php echo htmlspecialchars($cliente); ?></p>
      <p class="muted">Endereço: <?php echo htmlspecialchars($endEmpresa); ?></p>
      <h3>Número de Relatório: <?php echo htmlspecialchars($num_relatorio); ?></h3>
      <h2>Teste Solicitado</h2>
      <p class="muted">Teste(s)/Análise(s): Ensaio de Achatamento</p>
    </section>

    <section class="card">
      <h2>Resultados (imagens)</h2>
      <div class="grid grid-2">
        <div>
          <label>Imagem 1 — Foto 01: Aspecto visual após 1ª etapa</label>
          <input type="file" name="image1" accept="image/*">
        </div>
        <div>
          <label>Imagem 2 — Foto 02: Aspecto visual após 2ª etapa</label>
          <input type="file" name="image2" accept="image/*">
        </div>
      </div>
    </section>

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <div class="grid grid-2">
        <div>
          <label for="conclusao">Conclusão</label>
          <input type="text" id="conclusao" name="conclusao" maxlength="194" value="">
        </div>
        <div>
          <label for="comentarios">Comentários</label>
          <input type="text" id="comentarios" name="comentarios" maxlength="188" value="">
        </div>
      </div>
    </section>

    <section class="grid grid-2">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>▪ <?php echo htmlspecialchars($maquina_de_ensaio); ?></td><td>Modelo: <?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($cert_calib_maquina); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($paquimetro_universal); ?></td><td><?php echo htmlspecialchars($cert_calib_paquimetro); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($termohigrometro); ?></td><td><?php echo htmlspecialchars($cert_calib_termohigrometro); ?></td></tr>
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
          <select id="procedimentInput" name="prioridade1" >
            <option value=" ">Selecione o procedimento: </option>
            <option value="1">Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.</option>
            <option value="2">ASTM E 3 e ASTM E 112.</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select>
        </div>
        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1Input" >
            <option value=" ">Selecione o procedimento: </option>
            <option value="1">Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.</option>
            <option value="2">ASTM E 3 e ASTM E 112.</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select>
        </div>
        <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2" >
        <option value=" ">Selecione o procedimento: </option>
            <option value="1">Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.</option>
            <option value="2">ASTM E 3 e ASTM E 112.</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select>
        </div>
        <div>
          <label for="prioridade3Input">Prioridade 3</label>
           <select id="prioridade3Input" name="prioridade3" >
        <option value=" ">Selecione o procedimento: </option>
            <option value="1">Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.</option>
            <option value="2">ASTM E 3 e ASTM E 112.</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select>
        </div>
      </div>
    </section>



    <section class="card">
      <div class="tabela-titulo">Datas de Recepção, Conclusão e Responsáveis Técnicos</div>
      <table class="table">
        <thead>
          <tr><th>Data de Recepção</th><th>Data de Conclusão</th><th>Responsável Técnico 1</th><th>Responsável Técnico 2</th></tr>
        </thead>
        <tbody>
          <tr>
            <td><?php echo $dataEntrada ? htmlspecialchars(date('d/m/Y', strtotime($dataEntrada))) : '-'; ?></td>
            <td><?php echo $dataPrevista ? htmlspecialchars(date('d/m/Y', strtotime($dataPrevista))) : '-'; ?></td>
            <td>Leonardo Martins T.<br><span class="small">Técnico de Laboratório</span></td>
            <td>Johnny A. Pereira<br><span class="small">Técnico Responsável</span><br>CREA SP 5063009411</td>
          </tr>
        </tbody>
      </table>

      <p class="small" style="margin-top:12px;">
        Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório.
        Formulário n° QS-LAB-002 Rev.: 00<?php echo htmlspecialchars((string)$revisao); ?>
      </p>
    </section>

    <div style="text-align:center; margin-bottom:40px;">
      <button class="bts" type="submit" name="submit">Cadastrar</button>
    </div>
  </form>
</main>

</body>
</html>