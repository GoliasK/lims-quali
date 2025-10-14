<?php
// analise_quimica.php
// ------------------------------------------------------------
// Arquivo inteiro: inicia sessão, conecta ao DB, busca dados e
// renderiza o formulário com layout moderno e seguro.
// ------------------------------------------------------------

ini_set('display_errors', '1');
error_reporting(E_ALL);

// 1) SESSION deve iniciar antes de qualquer saída
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// 2) Configuração do banco (ajuste conforme necessário)
$servername = "localhost";
$username   = "root";
$password   = "";
$port       = 3306;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // levantar exceções em erros mysqli

try {
    $dbCadastro   = new mysqli($servername, $username, $password, "cadastro", $port);
    $dbRelatorios = new mysqli($servername, $username, $password, "relatorios", $port);
    $dbMaterial   = new mysqli($servername, $username, $password, "material", $port);
    $dbMaquinas   = new mysqli($servername, $username, $password, "maquinas", $port);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Erro de conexão com o banco. Verifique as configurações.");
}

// 3) Helpers
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function safeValue($v) { // transforma valores nulos ou '-' para string vazia (útil para inputs)
    if ($v === null) return '';
    if (is_string($v) && trim($v) === '-') return '';
    return $v;
}
function mapProcedureText($n) {
    switch ((int)$n) {
        case 1: return "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
        case 2: return "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
        case 3: return "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX QW-462.1(d).";
        case 4: return "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
        case 5: return "Procedimento interno IT 001.";
        default: return "";
    }
}

// 4) Carregar valores de sessão com fallback
$ordem_servico = (int)($_SESSION['ordem_servico'] ?? 0);
$material      = $_SESSION['material'] ?? '';
$versao        = $_SESSION['versao'] ?? '';
$cliente       = $_SESSION['cliente'] ?? '';
$endEmpresa    = $_SESSION['END_EMPRESA'] ?? '';
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$dataEntrada   = $_SESSION['data_entrada'] ?? null;
$dataPrevista  = $_SESSION['data_prevista'] ?? null;

// 5) Buscar especificação (mín / máx) para a amostra atual (se houver material)
$spec = []; // vai conter C_min, Mn_min, ..., Sn_max etc
$specDefaults = array_fill_keys([
    'C_min','Mn_min','P_min','S_min','Si_min','Cr_min','Ni_min','Mo_min','Cu_min','N_min','Al_min','V_min','W_min',
    'C_max','Mn_max','P_max','S_max','Si_max','Cr_max','Ni_max','Mo_max','Cu_max','N_max','Al_max','V_max','W_max',
    'Co_min','Ti_min','Pb_min','B_min','Ca_min','Mg_min','Ce_min','Zr_min','Ta_min','Sn_min',
    'Co_max','Ti_max','Pb_max','B_max','Ca_max','Mg_max','Ce_max','Zr_max','Ta_max','Sn_max'
], '-');
$spec = $specDefaults;

if (!empty($material)) {
    try {
        $sqlSpec = "SELECT C_min, Mn_min, P_min, S_min, Si_min, Cr_min, Ni_min, Mo_min, Cu_min, N_min, Al_min, V_min, W_min,
                           C_max, Mn_max, P_max, S_max, Si_max, Cr_max, Ni_max, Mo_max, Cu_max, N_max, Al_max, V_max, W_max,
                           Co_min, Ti_min, Pb_min, B_min, Ca_min, Mg_min, Ce_min, Zr_min, Ta_min, Sn_min,
                           Co_max, Ti_max, Pb_max, B_max, Ca_max, Mg_max, Ce_max, Zr_max, Ta_max, Sn_max
                    FROM especificacao
                    WHERE amostra = ?
                      AND versao = (SELECT MAX(versao) FROM especificacao WHERE amostra = ?)";
        $stmt = $dbMaterial->prepare($sqlSpec);
        $stmt->bind_param("ss", $material, $material);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($data = $res->fetch_assoc()) {
            foreach ($specDefaults as $k => $v) {
                if (array_key_exists($k, $data)) $spec[$k] = $data[$k] ?? '-';
            }
        }
    } catch (Throwable $e) {
        // não abortar a página, manter defaults
    }
}

// 6) Buscar última entrada de analise_quimica (revisao e valores obtidos)
$analise = [
    'responsavel'=>'', 'analise_quimica'=>'', 'conclusao'=>'', 'comentarios'=>'',
    'procediment'=>'', 'prioridade1'=>'', 'prioridade2'=>'', 'prioridade3'=>'', 'prioridade4'=>'',
    'endereco'=>''
];
// composições obtidas (C, Mn, P ... Sn, etc)
$obtidos = array_fill_keys(['C','Mn','P','S','Si','Cr','Ni','Mo','Cu','N','Al','V','W','Co','Ti','Pb','B','Ca','Mg','Ce','Zr','Ta','Sn'], '');
$revisao = 0;

if ($ordem_servico > 0) {
    try {
        // pegar max revisao e sequencia
        $stmt = $dbRelatorios->prepare("SELECT MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia FROM analise_quimica WHERE id = ?");
        $stmt->bind_param("i", $ordem_servico);
        $stmt->execute();
        $r = $stmt->get_result()->fetch_assoc();
        $max_revisao = isset($r['max_revisao']) ? (int)$r['max_revisao'] : 0;
        $max_seq = isset($r['max_sequencia']) ? (int)$r['max_sequencia'] : 0;
        // buscar a linha com a última sequência para popular campos
        if ($max_seq > 0) {
            $stmt2 = $dbRelatorios->prepare("SELECT responsavel, analise_quimica, conclusao, comentarios, procediment, prioridade, prioridade1, prioridade2, prioridade3, prioridade4, endereco, C, Mn, P, S, Si, Cr, Ni, Mo, Cu, N, Al, V, W, Co, Ti, Pb, B, Ca, Mg, Ce, Zr, Ta, Sn, revisao
                                            FROM analise_quimica
                                            WHERE id = ? AND sequencia = ?");
            $stmt2->bind_param("ii", $ordem_servico, $max_seq);
            $stmt2->execute();
            $data2 = $stmt2->get_result()->fetch_assoc();
            if ($data2) {
                foreach ($analise as $k => $v) {
                    if (isset($data2[$k])) $analise[$k] = $data2[$k];
                }
                // composições obtidas
                foreach ($obtidos as $k => $v) {
                    if (isset($data2[$k])) $obtidos[$k] = safeValue($data2[$k]);
                }
                $revisao = isset($data2['revisao']) ? (int)$data2['revisao'] : $max_revisao;
            }
        } else {
            // se não existe sequência, revision será 1
            $revisao = $max_revisao > 0 ? $max_revisao : 1;
        }
    } catch (Throwable $e) {
        // silently continue with defaults
    }
}

// 7) Número do relatório
$ano = date("y");
$cod_teste = 3;
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";

// 8) Mapear textos das prioridades/procedimentos
$procediment_text  = mapProcedureText($analise['procediment'] ?? 0);
$prioridade_1_text = mapProcedureText($analise['prioridade1'] ?? 0);
$prioridade_2_text = mapProcedureText($analise['prioridade2'] ?? 0);
$prioridade_3_text = mapProcedureText($analise['prioridade3'] ?? 0);
$prioridade_4_text = mapProcedureText($analise['prioridade4'] ?? 0);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Análise Química</title>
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
  input[type=text],input[type=number],select,textarea,input[type=file]{width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:10px;background:#fff;font-size:.95rem}
  input[type=number]{text-align:center}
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
  .composition-table th, .composition-table td { text-align:center; padding:8px; border:1px solid var(--border); }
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
  <form id="pdfForm" method="POST" action="requinstidaedits.php" enctype="multipart/form-data">

    <div class="header-relatorio card">
      <h1 class="mb-0">Análise Química</h1>
      <div class="responsavel">
        <label for="responsavel">Responsável pelo Relatório</label>
        <select id="responsavel" name="responsavel" required>
          <option value="<?php echo h($analise['responsavel']); ?>"><?php echo h($analise['responsavel'] ?: 'Selecione um responsável'); ?></option>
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
      <p class="muted">Versão: <?php echo h($versao); ?></p>
      <p class="muted">Nome do Cliente: <?php echo h($cliente); ?></p>
      <p class="muted">Endereço: <?php echo h($endEmpresa); ?></p>
      <h3>Número de Relatório: <?php echo h($num_relatorio); ?></h3>
      <h2>Teste Solicitado</h2>
      <p class="muted">Teste(s)/Análise(s) Solicitado(a): Ensaio de Quimica </p>
    </section>

    <section class="card">
      <h2>Composição (% peso)</h2>

      <table class="composition-table" aria-label="Composição principal">
        <thead>
          <tr>
            <th></th>
            <th>C</th><th>Mn</th><th>P</th><th>S</th><th>Si</th><th>Cr</th><th>Ni</th><th>Mo</th><th>Cu</th><th>N</th><th>Al</th><th>V</th><th>W</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Especificado (mín.)</td>
            <?php foreach (['C_min','Mn_min','P_min','S_min','Si_min','Cr_min','Ni_min','Mo_min','Cu_min','N_min','Al_min','V_min','W_min'] as $k): ?>
              <td><?php echo h($spec[$k] ?? '-'); ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td>Especificado (máx.)</td>
            <?php foreach (['C_max','Mn_max','P_max','S_max','Si_max','Cr_max','Ni_max','Mo_max','Cu_max','N_max','Al_max','V_max','W_max'] as $k): ?>
              <td><?php echo h($spec[$k] ?? '-'); ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td>Obtido</td>
            <?php foreach (['C','Mn','P','S','Si','Cr','Ni','Mo','Cu','N','Al','V','W'] as $k): 
                $val = isset($obtidos[$k]) ? $obtidos[$k] : '';
            ?>
              <td><input type="number" step="0.001" max="9999.99" name="<?php echo h($k); ?>" value="<?php echo h($val); ?>" /></td>
            <?php endforeach; ?>
          </tr>
        </tbody>
      </table>

      <br>

      <table class="composition-table" aria-label="Composição secundária">
        <thead>
          <tr>
            <th></th>
            <th>Co</th><th>Ti</th><th>Pb</th><th>B</th><th>Ca</th><th>Mg</th><th>Ce</th><th>Zr</th><th>Ta</th><th>Sn</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Especificado (mín.)</td>
            <?php foreach (['Co_min','Ti_min','Pb_min','B_min','Ca_min','Mg_min','Ce_min','Zr_min','Ta_min','Sn_min'] as $k): ?>
              <td><?php echo h($spec[$k] ?? '-'); ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td>Especificado (máx.)</td>
            <?php foreach (['Co_max','Ti_max','Pb_max','B_max','Ca_max','Mg_max','Ce_max','Zr_max','Ta_max','Sn_max'] as $k): ?>
              <td><?php echo h($spec[$k] ?? '-'); ?></td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td>Obtido</td>
            <?php foreach (['Co','Ti','Pb','B','Ca','Mg','Ce','Zr','Ta','Sn'] as $k): 
                  $val = isset($obtidos[$k]) ? $obtidos[$k] : '';
            ?>
              <td><input type="number" step="0.001" max="9999.99" name="<?php echo h($k); ?>" value="<?php echo h($val); ?>" /></td>
            <?php endforeach; ?>
          </tr>
        </tbody>
      </table>

    </section>

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <label for="conclusao">Conclusão</label>
      <input type="text" id="conclusao" name="conclusao" maxlength="196" value="<?php echo h($analise['conclusao'] ?? ''); ?>" required>
      <label for="comentarios">Comentários</label>
      <input type="text" id="comentarios" name="comentarios" maxlength="196" value="<?php echo h($analise['comentarios'] ?? ''); ?>">
    </section>

    <div class="card grid grid-2">
      <div>
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>▪ <?php echo h($maquina_de_ensaio_universal ?? ''); ?></td><td>Modelo: <?php echo h($modelo_maquina_de_ensaio ?? ''); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo h($certificado_de_calibracao_maquina_de_ensaio ?? ''); ?></td></tr>
            <tr><td>▪ <?php echo h($termohigrometro ?? ''); ?></td><td></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo h($certificado_de_calibracao_termohigrometro ?? ''); ?></td></tr>
          </tbody>
        </table>
      </div>

      <div>
        <div class="tabela-titulo">Condições Ambientais dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>Temperatura de realização do ensaio/análise</td><td>22°C</td></tr>
            <tr><td>Condições Ambientais</td><td><?php echo h($analise['endereco'] ?? ''); ?></td></tr>
            <tr><td>Temperatura</td><td>22°C</td></tr>
            <tr><td>Umidade</td><td>50%</td></tr>
          </tbody>
        </table>
      </div>
    </div>
              <div>
    <section class="card">
      <h2>Procedimentos / Métodos</h2>
      <label for="procedimentInput">Procedimento principal</label>
      <select id="procedimentInput" name="procediment">
        <option value="<?php echo h($analise['procediment']); ?>"><?php echo h($procediment_text ?: 'Selecione'); ?></option>
        <option value="1">IT 021</option>
        <option value="2">QW-152 / QW-153 (ASME)</option>
        <option value="3">Preparação conforme QW-462.1(d)</option>
        <option value="4">Amostragem feita pelo cliente</option>
        <option value="5">IT 001</option>
      </select>

      <div style="margin-top:12px;">
        <label>Prioridades (ordem)</label>
        <select name="prioridade1"><option value="<?php echo h($analise['prioridade1']); ?>"><?php echo h($prioridade_1_text ?: 'Selecione'); ?></option>
          <option value="1">IT 021</option>
          <option value="2">QW-152/153</option>
          <option value="3">QW-462.1(d)</option>
          <option value="4">Cliente</option>
          <option value="5">IT 001</option>
        </select>
        </div>
        <div>   

        <br><br>
        <select name="prioridade2"><option value="<?php echo h($analise['prioridade2']); ?>"><?php echo h($prioridade_2_text ?: 'Selecione'); ?></option>
          <option value="1">IT 021</option>
          <option value="2">QW-152/153</option>
          <option value="3">QW-462.1(d)</option>
          <option value="4">Cliente</option>
          <option value="5">IT 001</option>
        </select>
        <br><br>
        <select name="prioridade3"><option value="<?php echo h($analise['prioridade3']); ?>"><?php echo h($prioridade_3_text ?: 'Selecione'); ?></option>
          <option value="1">IT 021</option>
          <option value="2">QW-152/153</option>
          <option value="3">QW-462.1(d)</option>
          <option value="4">Cliente</option>
          <option value="5">IT 001</option>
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
            <td><?php echo $dataEntrada ? h(date('d/m/Y', strtotime($dataEntrada))) : '-'; ?></td>
            <td><?php echo $dataPrevista ? h(date('d/m/Y', strtotime($dataPrevista))) : '-'; ?></td>
            <td>Leonardo Martins T.<br><span class="muted">Técnico de Laboratório</span></td>
            <td>Johnny A. Pereira<br><span class="muted">Técnico Responsável</span><br>CREA SP 5063009411</td>
          </tr>
        </tbody>
      </table>

      <p class="muted" style="margin-top:12px">
        Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório.
        Formulário n° QS-LAB-002 Rev.: 00<?php echo h($revisao); ?>
      </p>
    </section>

    <div style="text-align:center; margin-bottom:40px;">
      <button class="bts" type="submit" name="submit">Cadastrar</button>
    </div>

  </form>
</main>

<!-- 

-->

</body>
</html>
