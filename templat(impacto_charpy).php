<?php
// template_impch.php
// Versão melhorada do formulário de Ensaio de Impacto Charpy
// Colocar este PHP/HTML em UTF-8 sem BOM

// --- DEBUG (remover em produção) ---
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Inicia sessão antes de qualquer saída
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// --- Configurações de banco ---
$servername = "localhost";
$username   = "root";
$password   = "";
$port       = 3306; // ajustar se necessário

// Fallbacks de sessão (evitar "undefined index")
$ordem_servico = $_SESSION['ordem_servico'] ?? 0;
$versao        = $_SESSION['versao'] ?? '';
$cliente       = $_SESSION['cliente'] ?? '';
$endEmpresa    = $_SESSION['END_EMPRESA'] ?? '';
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$dataEntrada   = $_SESSION['data_entrada'] ?? null;
$dataPrevista  = $_SESSION['data_prevista'] ?? null;

// Conexões (tratando exceções do mysqli)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $dbCadastro   = new mysqli($servername, $username, $password, "cadastro", $port);
    $dbRelatorios = new mysqli($servername, $username, $password, "relatorios", $port);
    $dbMaterial   = new mysqli($servername, $username, $password, "material", $port);
    $dbMaquinas   = new mysqli($servername, $username, $password, "maquinas", $port);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Erro de conexão com o banco de dados.");
}

// --- Revisão / Número do relatório ---
$cod_teste = 4; // código do teste
$num_revisoes = 0;
$max_revisao = 0;
$revisao = 0;

try {
    $sql_revisao = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao FROM impacto_charpy WHERE id = ?";
    $stmt = $dbRelatorios->prepare($sql_revisao);
    $stmt->bind_param("i", $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $num_revisoes = (int)$row['total_revisoes'];
        $max_revisao  = $row['max_revisao'] !== null ? (int)$row['max_revisao'] : 0;
        $revisao = ($num_revisoes <= 1) ? 0 : $max_revisao;
    }
} catch (Throwable $e) {
    // prosseguir com revisao = 0 em caso de erro
    $revisao = 0;
}

$ano = date("y");
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";

// --- Buscar último registro de impacto_charpy (maquinas DB) ---
$pindulo = $modelo_pindulo = $certificado_de_calibracao_pindulo = "";
$paquimetro_universal = $certificado_de_calibracao_paquimetro_universal = "";
$termohigrometro = $certificado_de_calibracao_termohigrometro = "";

try {
    $sql = "SELECT CODM, pindulo, modelo_pindulo, certificado_de_calibracao_pindulo,
                   paquimetro_universal, certificado_de_calibracao_paquimetro_universal,
                   termohigrometro, certificado_de_calibracao_termohigrometro
            FROM impacto_charpy
            ORDER BY CODM DESC
            LIMIT 1";
    $result = $dbMaquinas->query($sql);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $pindulo = $row['pindulo'] ?? '';
        $modelo_pindulo = $row['modelo_pindulo'] ?? '';
        $certificado_de_calibracao_pindulo = $row['certificado_de_calibracao_pindulo'] ?? '';
        $paquimetro_universal = $row['paquimetro_universal'] ?? '';
        $certificado_de_calibracao_paquimetro_universal = $row['certificado_de_calibracao_paquimetro_universal'] ?? '';
        $termohigrometro = $row['termohigrometro'] ?? '';
        $certificado_de_calibracao_termohigrometro = $row['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // seguir em branco se erro na consulta
}

// Fechar conexões se desejar (opcional)
// $dbMaquinas->close(); ... etc

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Ensaio de Impacto Charpy - Formulário</title>
<link rel="stylesheet" href="style.css">
<style>
  /* Reaproveitei o estilo moderno padrão (cards, grids, inputs) */
  :root{
    --bg:#d0d1d4;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e5e7eb;
    --primary:#2563eb;--primary-2:#1e40af;--radius:12px;
    --shadow:0 1px 2px rgba(16,24,40,.08),0 2px 10px rgba(16,24,40,.06);
  }
  *{box-sizing:border-box} body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:var(--text);margin:0;padding:0}
  .cabecalho{position:sticky;top:0;background:var(--card);border-bottom:1px solid var(--border);z-index:10}
  .cabecalho__menu{max-width:1100px;margin:0 auto;padding:10px 16px;display:flex;gap:10px;flex-wrap:wrap}
  .cabecalho__menu__link{padding:8px 12px;border-radius:8px;text-decoration:none;color:var(--text)}
  .cabecalho__menu__link:hover{background:#f1f5f9}
  .container{max-width:1100px;margin:24px auto;padding:0 16px}
  .card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:18px;margin-bottom:16px}
  .header-relatorio{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:8px}
  .header-relatorio h1{margin:0;font-size:22px}
  label{display:block;color:var(--muted);margin-bottom:6px}
  input[type="text"], input[type="number"], select, textarea, input[type="file"]{width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;background:#fff}
  input[type="number"]{max-width:140px}
  .small-input{width:30%;display:inline-block;margin-right:6px}
  textarea{min-height:90px}
  input:focus,select:focus,textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.12)}
  .grid{display:grid;gap:12px}
  @media(min-width:768px){ .grid-2{grid-template-columns:1fr 1fr;display:grid;gap:12px} }
  .table{width:100%;border-collapse:collapse;margin:12px 0;font-size:0.95rem}
  .table th, .table td{padding:10px;border:1px solid var(--border);text-align:left}
  .table thead th{background:#f8fafc}
  .table thead th.center, .table td.center {text-align:center}
  .bts{background:var(--primary);color:#fff;padding:10px 16px;border-radius:10px;border:none;cursor:pointer}
  .muted{color:var(--muted)}
  .dim-row{display:flex;gap:6px;align-items:center}
</style>
</head>
<body>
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

  <form id="pdfForm" method="POST" action="reimpchapi.php" autocomplete="off">
    <div class="header-relatorio card">
      <h1>Ensaio de Impacto Charpy</h1>
      <div>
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
      <p class="muted">Teste(s)/Análise(s): Ensaio de Impacto Charpy</p>
    </section>

    <section class="card">
      <h2>Resultados — Energia Absorvida (J)</h2>

      <table class="table" aria-label="Energia Absorvida">
        <thead>
          <tr>
            <th class="center">SET</th>
            <th class="center">CP 01</th>
            <th class="center">CP 02</th>
            <th class="center">CP 03</th>
            <th class="center">Média (J)</th>
            <th class="center">Dimensões dos CP (mm) — Entalhe V</th>
            <th class="center">Especificado mínimo (J)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="center">
              <input type="number" id="nimpacset" name="impacset" step="0.001" min="0" max="9999.99" placeholder="-" />
            </td>
            <td class="center">
              <input type="number" id="nimpaccp1" name="impaccp1" step="0.001" min="0" max="9999.99" placeholder="-" />
            </td>
            <td class="center">
              <input type="number" id="nimpaccp2" name="impaccp2" step="0.001" min="0" max="9999.99" placeholder="-" />
            </td>
            <td class="center">
              <input type="number" id="nimpaccp3" name="impaccp3" step="0.001" min="0" max="9999.99" placeholder="-" />
            </td>
            <td class="center">
              <input type="number" id="nimpacmed" name="impacmed" step="0.001" readonly />
            </td>
            <td>
              <div class="dim-row">
                <input class="small-input" type="number" id="nlargcp" name="largcp" step="0.001" min="0" max="9999.99" placeholder="L" />
                <span>x</span>
                <input class="small-input" type="number" id="ncompcp" name="compcp" step="0.001" min="0" max="9999.99" placeholder="C" />
                <span>x</span>
                <input class="small-input" type="number" id="naltcp"  name="altcp"  step="0.001" min="0" max="9999.99" placeholder="A" />
              </div>
            </td>
            <td class="center">
              <input type="number" id="nimpacesp" name="impacesp" step="0.001" min="0" max="999999.99" placeholder="-" />
            </td>
          </tr>
        </tbody>
      </table>
    </section>

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <div class="grid grid-2">
        <div>
          <label for="conclusao">Conclusão</label>
          <input type="text" id="conclusao" name="conclusao" maxlength="196" value="">
        </div>
        <div>
          <label for="comentarios">Comentários</label>
          <input type="text" id="comentarios" name="comentarios" maxlength="196" value="">
        </div>
      </div>
    </section>

    <section class="grid grid-2">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>▪ <?php echo htmlspecialchars($pindulo); ?></td><td>Modelo: <?php echo htmlspecialchars($modelo_pindulo); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($certificado_de_calibracao_pindulo); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($paquimetro_universal); ?></td><td></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($certificado_de_calibracao_paquimetro_universal); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($termohigrometro); ?></td><td></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($certificado_de_calibracao_termohigrometro); ?></td></tr>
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
          <select id="procedimentInput" name="procediment" >
                            <option value=" ">Selecione o procedimento: </option>
                            <option value="1"> Os corpos de prova foram ensaiados conforme procedimento Interno IT 006, ASTM E 23, ASTM A 370</option>
                            <option value="2">Preparação dos corpos de prova para o ensaio de impacto conforme procedimento Interno IT 007, ASTM E 23, ASTM A 370 e API-RP-2A.</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                        </select>
        </div>
        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <option value=" ">Selecione o procedimento: </option>
                            <option value="1"> Os corpos de prova foram ensaiados conforme procedimento Interno IT 006, ASTM E 23, ASTM A 370</option>
                            <option value="2">Preparação dos corpos de prova para o ensaio de impacto conforme procedimento Interno IT 007, ASTM E 23, ASTM A 370 e API-RP-2A.</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
          </select>
        </div>
      <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2">
            <option value=" ">Selecione o procedimento: </option>
                            <option value="1"> Os corpos de prova foram ensaiados conforme procedimento Interno IT 006, ASTM E 23, ASTM A 370</option>
                            <option value="2">Preparação dos corpos de prova para o ensaio de impacto conforme procedimento Interno IT 007, ASTM E 23, ASTM A 370 e API-RP-2A.</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
          </select>
        </div>
        <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="prioridade3Input" name="prioridade3">
            <option value=" ">Selecione o procedimento: </option>
                            <option value="1"> Os corpos de prova foram ensaiados conforme procedimento Interno IT 006, ASTM E 23, ASTM A 370</option>
                            <option value="2">Preparação dos corpos de prova para o ensaio de impacto conforme procedimento Interno IT 007, ASTM E 23, ASTM A 370 e API-RP-2A.</option>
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
            <td>Leonardo Martins T.<br><span class="muted">Técnico de Laboratório</span></td>
            <td>Johnny A. Pereira<br><span class="muted">Técnico Responsável</span><br>CREA SP 5063009411</td>
          </tr>
        </tbody>
      </table>

      <p class="muted" style="margin-top:12px">
        Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório.
        Formulário n° QS-LAB-002 Rev.: 00<?php echo htmlspecialchars((string)$revisao); ?>
      </p>
    </section>

    <div style="text-align:center; margin-bottom:40px">
      <button class="bts" type="submit" name="submit">Cadastrar</button>
    </div>
  </form>
</main>

<script>
  // JS: calcula média dos 3 CPs e limita valores (0..9999.99)
  function clampValue(el, min, max) {
    if (!el) return;
    let val = parseFloat(el.value);
    if (isNaN(val) || el.value === '') return;
    if (val < min) el.value = min;
    if (val > max) el.value = max;
  }

  function calculateAverage() {
    const ids = ['nimpaccp1','nimpaccp2','nimpaccp3'];
    let sum = 0, count = 0;
    ids.forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      clampValue(el, 0, 9999.99);
      const v = parseFloat(el.value);
      if (!isNaN(v)) { sum += v; count++; }
    });
    const avgEl = document.getElementById('nimpacmed');
    if (avgEl) avgEl.value = count > 0 ? (sum / count).toFixed(3) : '';
  }

  document.addEventListener('DOMContentLoaded', function() {
    ['nimpaccp1','nimpaccp2','nimpaccp3'].forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      el.addEventListener('input', calculateAverage);
      el.addEventListener('blur', function(){ clampValue(el,0,9999.99); calculateAverage(); });
    });

    // Clamping for other numeric inputs
    ['nimpacset','nlargcp','ncompcp','naltcp','nimpacesp'].forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      el.addEventListener('blur', function(){ clampValue(el, 0, 999999.99); });
    });
  });
</script>
</body>
</html>
