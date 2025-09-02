<?php
// arquivo: templat_dureza_hv.php  (use este nome ou o que preferir)

// --- DEV: exibir erros só em ambiente de desenvolvimento
ini_set('display_errors', '1');
error_reporting(E_ALL);

// --- Inicia sessão ANTES de qualquer saída
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/*
  Segurança/robustez:
  - usamos fallback (??) para chaves de sessão que talvez não existam ainda.
  - usamos prepared statements para consultar o banco.
  - não imprimimos mensagens de erro sensíveis no browser (podemos logar).
*/

// --- Variáveis de sessão (com fallback)
$ordem_servico = (int) ($_SESSION['ordem_servico'] ?? 0);
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$versao_sess   = $_SESSION['versao'] ?? '';
$cliente_nome  = $_SESSION['cliente'] ?? '';
$end_empresa   = $_SESSION['END_EMPRESA'] ?? '';
$material_info = $_SESSION['material'] ?? '';

// --- DB configuration
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_PORT = 3306;

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $dbRel = new mysqli($DB_HOST, $DB_USER, $DB_PASS, 'relatorios', $DB_PORT);
    $dbMaquinas = new mysqli($DB_HOST, $DB_USER, $DB_PASS, 'maquinas', $DB_PORT);
} catch (mysqli_sql_exception $e) {
    // Em produção, registar o erro em log em vez de exibir
    http_response_code(500);
    die("Erro ao conectar ao banco de dados.");
}

// --- Funções utilitárias
function safe($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function fallbackNumber($v) { return ($v === null || $v === '') ? '' : $v; }
function hyphenIfEmpty($v) { return ($v === null || $v === '') ? '-' : $v; }

// --- Número do relatório
$ano = date("y");
$cod_teste = 11; // conforme seu código
// vamos determinar a revisão (pegando MAX(revisao) e somando 1) e pegar o último registro por sequencia
$revisao = 1;
try {
    // 1) obter max revisão
    $stmtR = $dbRel->prepare("SELECT MAX(revisao) AS max_revisao FROM ensaio_durezahv WHERE id = ?");
    $stmtR->bind_param("i", $ordem_servico);
    $stmtR->execute();
    $resR = $stmtR->get_result();
    $rowR = $resR->fetch_assoc();
    $maxRev = $rowR['max_revisao'] !== null ? (int)$rowR['max_revisao'] : 0;
    $revisao = $maxRev + 1;
} catch (Throwable $e) {
    // silent fallback revisao = 1
    $revisao = 1;
}

// 2) pegar o registro mais recente (ORDER BY sequencia DESC LIMIT 1)
$nucleo1 = $nucleo2 = $nucleo3 = $nucleom = $nponton = '';
$superficie1 = $superficie2 = $superficie3 = $superficiem = $sponton = '';
$responsavel = '';
$conclusao = $comentarios = $procediment = '';
$prioridade1 = $prioridade2 = $prioridade3 = $prioridade4 = '';
$maquina_modelo = $certificado_maquina = $termohigrometro = $certif_termohigro = '';
$ensaio_durezahv = '';

try {
    $stmt = $dbRel->prepare("
        SELECT responsavel, ensaio_durezahv, endereco, conclusao, comentarios, procediment, prioridade1, prioridade2, prioridade3, prioridade4,
               nucleo1, nucleo2, nucleo3, nucleom, nponton,
               superficie1, superficie2, superficie3, superficiem, sponton
        FROM ensaio_durezahv
        WHERE id = ?
        ORDER BY sequencia DESC
        LIMIT 1
    ");
    $stmt->bind_param("i", $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $responsavel  = $row['responsavel'] ?? '';
        $ensaio_durezahv = $row['ensaio_durezahv'] ?? '';
        $conclusao    = $row['conclusao'] ?? '';
        $comentarios  = $row['comentarios'] ?? '';
        $procediment  = $row['procediment'] ?? '';
        $prioridade1  = $row['prioridade1'] ?? '';
        $prioridade2  = $row['prioridade2'] ?? '';
        $prioridade3  = $row['prioridade3'] ?? '';
        $prioridade4  = $row['prioridade4'] ?? '';
        $nucleo1       = fallbackNumber($row['nucleo1'] ?? '');
        $nucleo2       = fallbackNumber($row['nucleo2'] ?? '');
        $nucleo3       = fallbackNumber($row['nucleo3'] ?? '');
        $nucleom       = fallbackNumber($row['nucleom'] ?? '');
        $nponton       = fallbackNumber($row['nponton'] ?? '');
        $superficie1   = fallbackNumber($row['superficie1'] ?? '');
        $superficie2   = fallbackNumber($row['superficie2'] ?? '');
        $superficie3   = fallbackNumber($row['superficie3'] ?? '');
        $superficiem   = fallbackNumber($row['superficiem'] ?? '');
        $sponton       = fallbackNumber($row['sponton'] ?? '');
    }
} catch (Throwable $e) {
    // continuar com valores vazios
}

// 3) buscar info da máquina (último registro na tabela de máquinas)
try {
    $stmtM = $dbMaquinas->prepare("
        SELECT maquina_de_ensaio_universal_durometro_vickers_marca_microtest AS marca,
               modelo_maquina_de_ensaio, certificado_de_calibracao_maquina_de_ensaio,
               termohigrometro, certificado_de_calibracao_termohigrometro
        FROM ensaio_durezahv
        ORDER BY CODM DESC
        LIMIT 1
    ");
    $stmtM->execute();
    $rm = $stmtM->get_result();
    if ($rm && $rm->num_rows > 0) {
        $rowm = $rm->fetch_assoc();
        $maquina_modelo = $rowm['marca'] ?? '';
        $modelo_maquina  = $rowm['modelo_maquina_de_ensaio'] ?? '';
        $certificado_maquina = $rowm['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $termohigrometro = $rowm['termohigrometro'] ?? '';
        $certif_termohigro = $rowm['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // ignore
}

$num_relatorio = "{$ano}.{$cliente_id}.{$os}.0{$cod_teste}.R" . str_pad((string)$revisao, 2, "0", STR_PAD_LEFT);

// --- Mapear códigos de procedimento/prioridade para texto (mantive sua lógica, usando int cast)
function mapProcedimento($code) {
    $code = (int) $code;
    switch ($code) {
        case 1: return "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.";
        case 2: return "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.";
        case 3: return "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).";
        case 4: return "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.";
        case 5: return "Procedimento interno IT 001.";
        default: return "";
    }
}

$procediment_text = mapProcedimento($procediment);
$prioridade_1_text = mapProcedimento($prioridade1);
$prioridade_2_text = mapProcedimento($prioridade2);
$prioridade_3_text = mapProcedimento($prioridade3);
$prioridade_4_text = mapProcedimento($prioridade4);

// --- pronto. Agora a saída HTML (após todo o processamento)
?><!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="style.css">
<title>Ensaio Microdureza Vickers (HV)</title>

<!-- CSS: mantive o estilo moderno que usamos antes -->
<style>
:root{
  --bg: #f6f7fb;
  --card: #ffffff;
  --text: #0f172a;
  --muted: #64748b;
  --border: #e5e7eb;
  --primary: #2563eb;
  --primary-2: #1e40af;
  --radius: 12px;
  --shadow: 0 1px 2px rgba(16,24,40,.08),0 2px 10px rgba(16,24,40,.06);
}
*{box-sizing:border-box}
body{font-family:system-ui,-apple-system,'Segoe UI',Roboto,Arial,sans-serif;margin:0;background:var(--bg);color:var(--text)}
.container{max-width:1100px;margin:24px auto;padding:0 16px}
.cabecalho{position:sticky;top:0;background:var(--card);border-bottom:1px solid var(--border);z-index:10}
.cabecalho__menu{max-width:1100px;margin:0 auto;padding:10px 16px;display:flex;gap:10px;flex-wrap:wrap}
.cabecalho__menu__link{padding:8px 12px;border-radius:10px;text-decoration:none;color:var(--text)}
.card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:18px;margin-bottom:16px}
.header-relatorio{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:8px}
.header-relatorio h1{margin:0;font-size:22px}
.responsavel label{font-size:.9rem;color:var(--muted)}
label{display:block;margin-bottom:6px;color:var(--muted)}
input[type="text"],input[type="number"],select,textarea,input[type="file"]{
  width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:10px;background:#fff;font-size:.95rem
}
textarea{min-height:90px}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.18)}
.grid{display:grid;gap:12px}
.grid-2{grid-template-columns:1fr}
@media(min-width:768px){.grid-2{grid-template-columns:1fr 1fr}}
.table{width:100%;border-collapse:separate;border-spacing:0;font-size:.95rem;margin:12px 0}
.table thead th{background:#f8fafc;font-weight:600;text-align:center;padding:12px;border:1px solid var(--border)}
.table tbody td{padding:12px;border:1px solid var(--border);vertical-align:top}
.tabela-titulo{text-align:center;font-weight:600;padding:8px 0}
.bts{background:var(--primary);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer;font-weight:600}
.muted{color:var(--muted)}
.small { font-size: .9rem; color: var(--muted); }
</style>

<script>
// calcula média (3 pontos) e atualiza campo readOnly
function calculateMean(ids, avgId) {
    let sum = 0, count = 0;
    ids.forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        const v = parseFloat(el.value);
        if (!isNaN(v)) { sum += v; count++; }
    });
    const avg = (count > 0) ? (sum / count).toFixed(3) : '';
    const out = document.getElementById(avgId);
    if (out) out.value = avg;
}

function setupListeners(ids, avgId) {
    ids.forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('input', () => calculateMean(ids, avgId));
    });
}

window.addEventListener('DOMContentLoaded', function() {
    setupListeners(['ponton1','ponton2','ponton3'], 'medion');
    setupListeners(['pontos1','pontos2','pontos3'], 'medios');
    // Inicializa valores (caso já existam)
    calculateMean(['ponton1','ponton2','ponton3'], 'medion');
    calculateMean(['pontos1','pontos2','pontos3'], 'medios');
});
</script>

</head>
<body>
<header class="cabecalho">
  <nav class="cabecalho__menu container">
    <a class="cabecalho__menu__link" href="index.html">Home</a>
    <a class="cabecalho__menu__link" href="cadastro.html">Cadastro</a>
    <a class="cabecalho__menu__link" href="banco-de-dados.html">Banco de dados</a>
    <a class="cabecalho__menu__link" href="editar.html">Editar Amostras</a>
    <a class="cabecalho__menu__link" href="selecionaros.html">Relatórios</a>
  </nav>
</header>

<main class="container">
  <form method="POST" action="redureahvedit.php" enctype="multipart/form-data">

    <div class="header-relatorio card">
      <h1>Análise de Microdureza Vickers (HV)</h1>
      <div class="responsavel">
        <label for="responsavel">Responsável pelo Relatório:</label>
        <select id="responsavel" name="responsavel" required>
          <option value="<?php echo safe($responsavel); ?>"><?php echo safe($responsavel ?: 'Selecione um responsável'); ?></option>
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
      <p class="muted">Versão: <?php echo safe($versao_sess); ?></p>
      <p class="muted">Nome do Cliente: <?php echo safe($cliente_nome); ?></p>
      <p class="muted">Endereço: <?php echo safe($end_empresa); ?></p>
      <h3>Número de Relatório: <?php echo safe($num_relatorio); ?></h3>
      <h2>Teste Solicitado</h2>
      <p class="small">Ensaio de Microdureza Vickers (HV)</p>
    </section>

    <section class="card">
      <h2>Resultados</h2>
      <div class="small"><?php echo safe($material_info); ?></div>

      <table class="table" aria-describedby="result-title">
        <thead>
          <tr>
            <th>Região</th>
            <th>Ponto 01</th>
            <th>Ponto 02</th>
            <th>Ponto 03</th>
            <th>Média</th>
            <th>Vickers (HV) / Especificado</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Núcleo</td>
            <td><input type="number" id="ponton1" name="nucleo1" step="0.001" max="9999.99" min="0" value="<?php echo safe($nucleo1); ?>"></td>
            <td><input type="number" id="ponton2" name="nucleo2" step="0.001" max="9999.99" min="0" value="<?php echo safe($nucleo2); ?>"></td>
            <td><input type="number" id="ponton3" name="nucleo3" step="0.001" max="9999.99" min="0" value="<?php echo safe($nucleo3); ?>"></td>
            <td><input type="number" id="medion" name="nucleom" step="0.001" readonly value="<?php echo safe($nucleom); ?>"></td>
            <td><input type="number" id="pontonn" name="nponton" step="0.001" max="9999.99" min="0" value="<?php echo safe($nponton); ?>"></td>
          </tr>

          <tr>
            <td>Superfície</td>
            <td><input type="number" id="pontos1" name="superficie1" step="0.001" max="9999.99" min="0" value="<?php echo safe($superficie1); ?>"></td>
            <td><input type="number" id="pontos2" name="superficie2" step="0.001" max="9999.99" min="0" value="<?php echo safe($superficie2); ?>"></td>
            <td><input type="number" id="pontos3" name="superficie3" step="0.001" max="9999.99" min="0" value="<?php echo safe($superficie3); ?>"></td>
            <td><input type="number" id="medios" name="superficiem" step="0.001" readonly value="<?php echo safe($superficiem); ?>"></td>
            <td><input type="number" id="pontons" name="sponton" step="0.001" max="9999.99" min="0" value="<?php echo safe($sponton); ?>"></td>
          </tr>
        </tbody>
      </table>
    </section>

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <label for="conclusao">Conclusão</label>
      <input type="text" id="conclusao" name="conclusao" maxlength="196" value="<?php echo safe($conclusao); ?>">

      <label for="comentarios">Comentários</label>
      <input type="text" id="comentarios" name="comentarios" maxlength="196" value="<?php echo safe($comentarios); ?>">
    </section>

    <section class="grid grid-2">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>▪ <?php echo safe($maquina_modelo); ?></td><td>Modelo: <?php echo safe($modelo_maquina ?? ''); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo safe($certificado_maquina ?? ''); ?></td></tr>
            <tr><td>▪ Termohigrometro</td><td><?php echo safe($termohigrometro ?? ''); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo safe($certif_termohigro ?? ''); ?></td></tr>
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
      <label for="procedimentInput">Procedimento principal</label>
      <select id="procedimentInput" name="procediment">
        <option value="<?php echo safe($procediment); ?>"><?php echo safe($procediment_text ?: 'Selecione o procedimento'); ?></option>
        <option value="1">IT 018</option>
        <option value="2">ASTM E 10, E 370, E 140</option>
        <option value="3">Observação geral (escopo)</option>
      </select>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:12px;">
        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <option value="<?php echo safe($prioridade1); ?>"><?php echo safe($prioridade_1_text ?: 'Selecione prioridade'); ?></option>
            <option value="1">IT 021</option>
            <option value="2">QW-152 / QW-153</option>
            <option value="3">Outros</option>
          </select>
        </div>
        <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2">
            <option value="<?php echo safe($prioridade2); ?>"><?php echo safe($prioridade_2_text ?: 'Selecione prioridade'); ?></option>
            <option value="1">IT 021</option>
            <option value="2">QW-152 / QW-153</option>
            <option value="3">Outros</option>
          </select>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:10px;">
        <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="prioridade3Input" name="prioridade3">
            <option value="<?php echo safe($prioridade3); ?>"><?php echo safe($prioridade_3_text ?: ''); ?></option>
            <option value="1">IT 021</option>
            <option value="2">QW-152 / QW-153</option>
          </select>
        </div>
        <div>
          <label for="prioridade4Input">Prioridade 4</label>
          <select id="prioridade4Input" name="prioridade4">
            <option value="<?php echo safe($prioridade4); ?>"><?php echo safe($prioridade_4_text ?: ''); ?></option>
            <option value="1">IT 021</option>
            <option value="2">QW-152 / QW-153</option>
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
            <td><?php echo safe($_SESSION['data_entrada'] ? date('d/m/Y', strtotime($_SESSION['data_entrada'])) : '-'); ?></td>
            <td><?php echo safe($_SESSION['data_prevista'] ? date('d/m/Y', strtotime($_SESSION['data_prevista'])) : '-'); ?></td>
            <td>Leonardo Martins T.<br><span class="small">Técnico de Laboratório</span></td>
            <td>Johnny A. Pereira<br><span class="small">Técnico Responsável</span><br>CREA SP 5063009411</td>
          </tr>
        </tbody>
      </table>

      <p class="small muted" style="margin-top:12px">
        Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório.
        Formulário n° QS-LAB-002 Rev.: <?php echo safe(str_pad((string)$revisao,2,"0",STR_PAD_LEFT)); ?>
      </p>
    </section>

    <div style="text-align:center;margin-bottom:40px">
      <button class="bts" type="submit">Cadastrar</button>
    </div>

  </form>
</main>
</body>
</html>
