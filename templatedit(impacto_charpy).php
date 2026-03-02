<!-- 
 
-->

<?php
// impacto_charpy_template.php
// Versão atualizada e limpa - sessão e consultas no topo

ini_set('display_errors', '1');
error_reporting(E_ALL);

// SESSION - deve ser iniciado antes de qualquer saída
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Conexões DB
$servername = "localhost";
$username   = "root";
$password   = "";
$port       = 3306;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $dbCadastro   = new mysqli($servername, $username, $password, "cadastro",   $port);
    $dbRelatorios = new mysqli($servername, $username, $password, "relatorios", $port);
    $dbMaterial   = new mysqli($servername, $username, $password, "material",   $port);
    $dbMaquinas   = new mysqli($servername, $username, $password, "maquinas",   $port);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Erro de conexão com o banco de dados.");
}

// Helpers
function safe_val($v) {
    return $v ?? '';
}
function num_or_empty($v) {
    return (is_numeric($v) || $v === "0" || $v === 0) ? (float)$v : '';
}

// Sessão / identificadores com fallback
$ordem_servico = (int)($_SESSION['ordem_servico'] ?? 0);
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$ano           = date("y");
$cod_teste     = 4; // Ensaio Charpy

// Consulta de revisão + dados do registro mais recente de impacto_charpy
$revisao = 0;
$responsavel = $supervisor = $impacto_charpy = $endereco = $conclusao = $comentarios = '';
$procediment = $prioridade1 = $prioridade2 = $prioridade3 = $prioridade4 = '';

$impacset = $impaccp1 = $impaccp2 = $impaccp3 = $impacmed = $impacesp = '';
$largcp = $compcp = $altcp = '';

try {
    $sql = "SELECT
                MAX(revisao) AS max_revisao,
                MAX(sequencia) AS max_sequencia,
                responsavel,
                supervisor,
                impacto_charpy,
                endereco,
                conclusao,
                comentarios,
                procediment,
                prioridade1,
                prioridade2,
                prioridade3,
                prioridade4,
                impacset,
                impaccp1,
                impaccp2,
                impaccp3,
                impacmed,
                impacesp,
                largcp,
                compcp,
                altcp
            FROM impacto_charpy
            WHERE id = ?
            AND sequencia = (SELECT MAX(sequencia) FROM impacto_charpy WHERE id = ?)";
    $stmt = $dbRelatorios->prepare($sql);
    $stmt->bind_param("ii", $ordem_servico, $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $max_revisao = $row['max_revisao'] !== null ? (int)$row['max_revisao'] + 1 : 1;
        $revisao = $max_revisao;

        $responsavel = safe_val($row['responsavel']);
        $supervisor = safe_val($row['supervisor']);
        $impacto_charpy = safe_val($row['impacto_charpy']);
        $endereco = safe_val($row['endereco']);
        $conclusao = safe_val($row['conclusao']);
        $comentarios = safe_val($row['comentarios']);
        $procediment = safe_val($row['procediment']);
        $prioridade1 = safe_val($row['prioridade1']);
        $prioridade2 = safe_val($row['prioridade2']);
        $prioridade3 = safe_val($row['prioridade3']);
        $prioridade4 = safe_val($row['prioridade4']);

        $impacset = num_or_empty($row['impacset']);
        $impaccp1 = num_or_empty($row['impaccp1']);
        $impaccp2 = num_or_empty($row['impaccp2']);
        $impaccp3 = num_or_empty($row['impaccp3']);
        $impacmed = num_or_empty($row['impacmed']);
        $impacesp = num_or_empty($row['impacesp']);
        $largcp   = num_or_empty($row['largcp']);
        $compcp   = num_or_empty($row['compcp']);
        $altcp    = num_or_empty($row['altcp']);
    } else {
        // sem registro -> valores vazios / defaults
        $revisao = 1;
    }
    $_SESSION['revisao'] = $revisao;
} catch (Throwable $e) {
    // erro silencioso (em produção logar)
    $revisao = 1;
    $_SESSION['revisao'] = $revisao;
}

 switch ($procediment) {
    case 1:
        $procediment_ = "Os corpos de prova foram ensaiados conforme procedimento Interno IT 006, ASTM E 23, ASTM A 370.";
        break;
    case 2:
        $procediment_ = "Preparação dos corpos de prova para o ensaio de impacto conforme procedimento Interno IT 007, ASTM E 23, ASTM A 370 e API-RP-2A.";
        break;
    case 3:
        $procediment_ = "3";
        break;
    case 4:
      $procediment_ ="4";
        break;
      case 5:
        $procediment_="5";
    default:
        echo  " ";
        break;
    }
  switch ($prioridade1) {
      case 1:
          $prioridade_1 = "Os corpos de prova foram ensaiados conforme procedimento Interno IT 006, ASTM E 23, ASTM A 370.";
          break;
      case 2:
          $prioridade_1 = "Preparação dos corpos de prova para o ensaio de impacto conforme procedimento Interno IT 007, ASTM E 23, ASTM A 370 e API-RP-2A.";
          break;
      case 3:
          $prioridade_1 = "3.";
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
          $prioridade_2 = "Os corpos de prova foram ensaiados conforme procedimento Interno IT 006, ASTM E 23, ASTM A 370.";
          break;
      case 2:
          $prioridade_2 = "Preparação dos corpos de prova para o ensaio de impacto conforme procedimento Interno IT 007, ASTM E 23, ASTM A 370 e API-RP-2A.";
          break;
      case 3:
          $prioridade_2 = "3.";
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
          $prioridade_3 = "Os corpos de prova foram ensaiados conforme procedimento Interno IT 006, ASTM E 23, ASTM A 370.";
          break;
      case 2:
          $prioridade_3 = "Preparação dos corpos de prova para o ensaio de impacto conforme procedimento Interno IT 007, ASTM E 23, ASTM A 370 e API-RP-2A.";
          break;
      case 3:
          $prioridade_3 = "3.";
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
          $prioridade_4 = "Os corpos de prova foram ensaiados conforme procedimento Interno IT 006, ASTM E 23, ASTM A 370.";
          break;
      case 2:
          $prioridade_4 = "Preparação dos corpos de prova para o ensaio de impacto conforme procedimento Interno IT 007, ASTM E 23, ASTM A 370 e API-RP-2A.";
          break;
      case 3:
          $prioridade_4 = "3.";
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
// Número do relatório
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";

// Fetch de equipamentos / pindulo (último registro na tabela impacto_charpy)
// (mantive padrão semelhante ao anterior)
$pindulo = $modelo_pindulo = $certificado_de_calibracao_pindulo = '';
$paquimetro_universal = $certificado_de_calibracao_paquimetro_universal = '';
$termohigrometro = $certificado_de_calibracao_termohigrometro = '';

try {
    $sql2 = "SELECT CODM, pindulo, modelo_pindulo, certificado_de_calibracao_pindulo, paquimetro_universal, certificado_de_calibracao_paquimetro_universal, termohigrometro, certificado_de_calibracao_termohigrometro
             FROM impacto_charpy
             ORDER BY CODM DESC
             LIMIT 1";
    $r2 = $dbMaquinas->query($sql2);
    if ($r2 && $r2->num_rows > 0) {
        $row2 = $r2->fetch_assoc();
        $pindulo = safe_val($row2['pindulo']);
        $modelo_pindulo = safe_val($row2['modelo_pindulo']);
        $certificado_de_calibracao_pindulo = safe_val($row2['certificado_de_calibracao_pindulo']);
        $paquimetro_universal = safe_val($row2['paquimetro_universal']);
        $certificado_de_calibracao_paquimetro_universal = safe_val($row2['certificado_de_calibracao_paquimetro_universal']);
        $termohigrometro = safe_val($row2['termohigrometro']);
        $certificado_de_calibracao_termohigrometro = safe_val($row2['certificado_de_calibracao_termohigrometro']);
    }
} catch (Throwable $e) {
    // ignore
}

// Se média não vier do DB, calcule server-side (opcional)
if ($impacmed === '') {
    $vals = array_filter([(is_numeric($impaccp1) ? $impaccp1 : null), (is_numeric($impaccp2) ? $impaccp2 : null), (is_numeric($impaccp3) ? $impaccp3 : null)]);
    if (count($vals) > 0) {
        $impacmed = round(array_sum($vals)/count($vals), 3);
    } else {
        $impacmed = '';
    }
}

// Utility: convert to display-safe value
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Ensaio de Impacto Charpy — Editar</title>
<link rel="stylesheet" href="style.css">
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
  input[type=text],input[type=number],select,textarea,input[type=file]{width:100%;padding:9px 5px;border:1px solid var(--border);border-radius:10px;background:#fff;font-size:.95rem}
  textarea{min-height:80px;resize:vertical}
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
  /* energy table small inputs side-by-side */
  .dims-inline input[type=number]{ width: 24% ; display:inline-block; margin-right:4%; }
  .energy-grid{ display:grid; grid-template-columns: repeat(8,1fr); gap:8px; align-items:center; }
  .energy-grid label{ font-weight:600; font-size:0.85rem }
  .energy-grid .col-span-2{ grid-column: span 2; }
  @media(max-width:800px){ .energy-grid{ grid-template-columns: repeat(2,1fr); } .energy-grid .hide-mobile{ display:none; } }
</style>

</head>
<body>
<header class="cabecalho">
  <nav class="cabecalho__menu">
    <a class="cabecalho__menu__link" href="index.html">Home</a>
    <a class="cabecalho__menu__link" href="cadastro.php">Cadastro</a>
    <a class="cabecalho__menu__link" href="banco-de-dados.html">Banco de dados</a>
    <a class="cabecalho__menu__link" href="editar.html">Editar Amostras</a>
    <a class="cabecalho__menu__link" href="selecionaros.html">Relatórios</a>
  </nav>
</header>

<main class="container">
  <form id="pdfForm" method="POST" action="reimpcharpiedit.php" enctype="multipart/form-data">
    <div class="header-relatorio card">
      <h1 class="mb-0">Ensaio de Impacto Charpy</h1>
      <div class="grid grid-2" style="align-items: end; gap: 16px;">
        <div class="responsavel">
          <label for="responsavel">Técnico Responsável</label>
          <select id="responsavel" name="responsavel" required>
            <option value="">Selecione um técnico</option>
            <option value="Jean Carlos dos Santos" <?php if (isset($responsavel) && $responsavel == 'Jean Carlos dos Santos') echo 'selected'; ?>>Jean Carlos dos Santos</option>
            <option value="Vinícius Augusto do Espírito Santo" <?php if (isset($responsavel) && $responsavel == 'Vinícius Augusto do Espírito Santo') echo 'selected'; ?>>Vinícius Augusto do Espírito Santo</option>
            <option value="Fernando Penteado Schmidt" <?php if (isset($responsavel) && $responsavel == 'Fernando Penteado Schmidt') echo 'selected'; ?>>Fernando Penteado Schmidt</option>
          </select>
        </div>
        <div class="responsavel">
          <label for="supervisor">Supervisor</label>
          <select id="supervisor" name="supervisor" required>
            <option value="">Selecione um supervisor</option>
            <option value="Leonardo Martins Tavares" <?php if (isset($supervisor) && $supervisor == 'Leonardo Martins Tavares') echo 'selected'; ?>>Leonardo Martins Tavares</option>
            <option value="Johnny A. Pereira" <?php if (isset($supervisor) && $supervisor == 'Johnny A. Pereira') echo 'selected'; ?>>Johnny A. Pereira</option>
          </select>
        </div>
      </div>
    </div>

    <section class="card">
      <h2>Informações do Cliente</h2>
      <p class="muted">Versão: <?php echo h($_SESSION['versao'] ?? ''); ?></p>
      <p class="muted">Nome do Cliente: <?php echo h($_SESSION['cliente'] ?? ''); ?></p>
      <div class="input-group">
        <label for="endereco_editavel">Endereço</label>
        <input type="text" id="endereco_editavel" name="endereco_editavel" value="<?php echo h($_SESSION['END_EMPRESA'] ?? ''); ?>" maxlength="255">
      </div>
      <h3>Número de Relatório: <?php echo h($num_relatorio); ?></h3>
      <h2>Teste Solicitado</h2>
      <p class="muted">Ensaio de Impacto Charpy</p>
    </section>

    
    <section class="card">
      <h2>Resultados — Energia Absorvida</h2>

      <div class="energy-grid">
        <div><label>SET</label><input type="number" id="nimpacset" name="impacset" step="0.001" max="9999.99" value="<?php echo h($impacset); ?>"></div>

        <div><label>CP 01</label><input type="number" id="nimpaccp1" name="impaccp1" step="0.001" max="9999.99" value="<?php echo h($impaccp1); ?>"></div>

        <div><label>CP 02</label><input type="number" id="nimpaccp2" name="impaccp2" step="0.001" max="9999.99" value="<?php echo h($impaccp2); ?>"></div>

        <div><label>CP 03</label><input type="number" id="nimpaccp3" name="impaccp3" step="0.001" max="9999.99" value="<?php echo h($impaccp3); ?>"></div>

        <div><label>Média (J)</label><input type="number" id="nimpacmed" name="impacmed" step="0.001" readonly value="<?php echo h($impacmed); ?>"></div>
<td>
        <div class="col-span-2"><label>Dimensões CP (mm) — Entalhe em V</label>
          <div class="dims-inline">
            <input type="number" id="nlargcp" name="largcp" step="0.001" value="<?php echo h($largcp); ?>">
            <span>x</span>
            <input type="number" id="ncompcp" name="compcp" step="0.001" value="<?php echo h($compcp); ?>">
            <span>x</span>
            <input type="number" id="naltcp" name="altcp"  step="0.001" value="<?php echo h($altcp); ?>">
          </div>
        </div>
</td>
            

        <div><label>Especificado mínimo (J)</label><input type="number" id="nimpacesp" name="impacesp" step="0.001" value="<?php echo h($impacesp); ?>"></div>
      </div>

    </section>

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <label for="conclusao">Conclusão</label>
      <input type="text" id="conclusao" name="conclusao" maxlength="196" value="<?php echo h($conclusao); ?>">

      <label for="comentarios" style="margin-top:10px">Comentários</label>
      <input type="text" id="comentarios" name="comentarios" maxlength="196" value="<?php echo h($comentarios); ?>">
    </section>

    <section class="grid grid-2">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>▪ <?php echo h($pindulo); ?></td><td>Modelo: <?php echo h($modelo_pindulo); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo h($certificado_de_calibracao_pindulo); ?></td></tr>
            <tr><td>▪ <?php echo h($paquimetro_universal); ?></td><td></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo h($certificado_de_calibracao_paquimetro_universal); ?></td></tr>
            <tr><td>▪ <?php echo h($termohigrometro); ?></td><td></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo h($certificado_de_calibracao_termohigrometro); ?></td></tr>
          </tbody>
        </table>
      </div>

      <div class="card">
        <div class="tabela-titulo">Condições Ambientais dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>Temperatura de realização do ensaio/análise</td><td>22°C</td></tr>
            <tr><td>Condições Ambientais</td><td><?php echo h($endereco ?: '-'); ?></td></tr>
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
            <option value="<?php echo h($procediment_); ?>"><?php echo h($procediment ?: 'Selecione o procedimento'); ?></option>
            <option value="1">IT 006, ASTM E 23, ASTM A 370</option>
            <option value="2">IT 007, ASTM E 23, ASTM A 370, API-RP-2A</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
          </select>
        </div>

        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <option value="<?php echo h($prioridade_1); ?>"><?php echo h($prioridade1 ?: 'Selecione'); ?></option>
            <option value="1">IT 006, ASTM E 23, ASTM A 370</option>
            <option value="2">IT 007, ASTM E 23, ASTM A 370, API-RP-2A</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
          </select>
        </div>

        <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2">
            <option value="<?php echo h($prioridade_2); ?>"><?php echo h($prioridade2 ?: 'Selecione'); ?></option>
            <option value="1">IT 006, ASTM E 23, ASTM A 370</option>
            <option value="2">IT 007, ASTM E 23, ASTM A 370, API-RP-2A</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
          </select>
        </div>

        <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="prioridade3Input" name="prioridade3">
            <option value="<?php echo h($prioridade_3); ?>"><?php echo h($prioridade3 ?: 'Selecione'); ?></option>
            <option value="1">IT 006, ASTM E 23, ASTM A 370</option>
            <option value="2">IT 007, ASTM E 23, ASTM A 370, API-RP-2A</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
          </select>
        </div>


    </section>

    <section class="card">
      <div class="tabela-titulo">Datas de Recepção e Conclusão</div>
      <table class="table">
        <thead>
          <tr>
            <th>Data de Recepção</th>
            <th>Data de Conclusão</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><?php echo (isset($_SESSION['data_entrada']) ? h(date('d/m/Y', strtotime($_SESSION['data_entrada']))) : '-'); ?></td>
            <td><?php echo (isset($_SESSION['data_prevista']) ? h(date('d/m/Y', strtotime($_SESSION['data_prevista']))) : '-'); ?></td>
          </tr>
        </tbody>
      </table>

      <p class="muted" style="margin-top:12px">
        Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório.
        Formulário n° QS-LAB-002 Rev.: 00<?php echo h($revisao); ?>
      </p>
    </section>

    <button class="bts" type="submit" name="submit">Cadastrar</button>
  </form>
</main>

<script>
  // Recalcula média dos 3 CPs e atualiza campo 'nimpacmed'
  function calculateSumAndAverage(ids, avgId) {
      let sum = 0;
      let count = 0;
      ids.forEach(id => {
          const el = document.getElementById(id);
          if (!el) return;
          const v = parseFloat(el.value);
          if (!isNaN(v)) { sum += v; count++; }
      });
      const average = count > 0 ? (sum / count).toFixed(3) : '';
      const avgEl = document.getElementById(avgId);
      if (avgEl) avgEl.value = average;
  }

  function setupEventListeners(ids, avgId) {
      ids.forEach(id => {
          const el = document.getElementById(id);
          if (!el) return;
          el.addEventListener('input', () => calculateSumAndAverage(ids, avgId));
      });
  }

  window.addEventListener('DOMContentLoaded', function() {
      const cpIds = ['nimpaccp1', 'nimpaccp2', 'nimpaccp3'];
      setupEventListeners(cpIds, 'nimpacmed');
      // calcula inicial (se veio do servidor)
      calculateSumAndAverage(cpIds, 'nimpacmed');
  });
</script>

</body>
</html>
