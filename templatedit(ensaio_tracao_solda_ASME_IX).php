<?php
// --- TOPO: sem saída antes daqui ---
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Inicia sessão (sempre antes de qualquer output)
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Config DB
$servername = "localhost";
$dbUser = "root";
$dbPass = "";
$port = 3306;

// Fallbacks de sessão (evitam warnings)
$ordem_servico = (int) ($_SESSION['ordem_servico'] ?? 0);
$cliente_id_raw = $_SESSION['cliente_id'] ?? 0;
$cliente_id = str_pad((string)$cliente_id_raw, 4, "0", STR_PAD_LEFT);
$os_raw = $_SESSION['id'] ?? 0;
$os = str_pad((string)$os_raw, 4, "0", STR_PAD_LEFT);
$versaoSess = $_SESSION['versao'] ?? '';
$clienteSess = $_SESSION['cliente'] ?? '';
$endEmpresa = $_SESSION['END_EMPRESA'] ?? '';
$dataEntrada = $_SESSION['data_entrada'] ?? null;
$dataPrevista = $_SESSION['data_prevista'] ?? null;

// util: converte código para texto (procedimentos/prioridades)
function descricaoProcedimento($code) {
    $map = [
        '1' => "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.",
        '2' => "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(a).",
        '3' => "Procedimento interno IT 001",
        '4' => "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.",
        '5' => "Outro procedimento (descrição livre)."
    ];
    $k = (string)$code;
    return $map[$k] ?? "";
}

// safe outputs
function s($v) { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function safe_num_val($v) { return is_numeric($v) ? $v : ''; }

// Conexões e consultas
try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $dbRel = new mysqli($servername, $dbUser, $dbPass, "relatorios", $port);
    $dbMaq = new mysqli($servername, $dbUser, $dbPass, "maquinas", $port);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Erro de conexão com o banco de dados.");
}

// Busca revisão e dados do form (ultima sequencia)
$revisao = 1;
$num_relatorio = '';
$cod_teste = 15; // conforme seu código
$ano = date("y");

$dlc1=$dlc2=$dlc3=$dlc4 = '';
$largcp1=$largcp2=$largcp3=$largcp4 = '';
$especp1=$especp2=$especp3=$especp4 = '';
$area1=$area2=$area3=$area4 = '';
$formax1=$formax2=$formax3=$formax4 = '';
$limtresis1=$limtresis2=$limtresis3=$limtresis4 = '';
$localfrat1=$localfrat2=$localfrat3=$localfrat4 = '';
$responsavel = '';
$procediment = $prioridade1 = $prioridade2 = $prioridade3 = $prioridade4 = '';
$conclusao = $comentarios = '';
$ensaio_nome = '';

try {
    $sql = "
      SELECT MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia,
             responsavel, dlc1, dlc2, dlc3, dlc4,
             largcp1, largcp2, largcp3, largcp4,
             especp1, especp2, especp3, especp4,
             area1, area2, area3, area4,
             formax1, formax2, formax3, formax4,
             limtresis1, limtresis2, limtresis3, limtresis4,
             localfrat1, localfrat2, localfrat3, localfrat4,
             endereco, conclusao, comentarios, procediment, prioridade1, prioridade2, prioridade3, prioridade4,
             ensaio_tracao_solda_ASME_IX
      FROM ensaio_tracao_solda_ASME_IX
      WHERE id = ?
      AND sequencia = (SELECT MAX(sequencia) FROM ensaio_tracao_solda_ASME_IX WHERE id = ?)
      LIMIT 1
    ";
    $stmt = $dbRel->prepare($sql);
    $stmt->bind_param("ii", $ordem_servico, $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows) {
        $row = $res->fetch_assoc();
        $max_revisao = $row['max_revisao'] ?? null;
        $revisao = ($max_revisao !== null) ? ((int)$max_revisao + 1) : 1;
        $num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";

        // numeric fields
        $dlc1 = safe_num_val($row['dlc1']);
        $dlc2 = safe_num_val($row['dlc2']);
        $dlc3 = safe_num_val($row['dlc3']);
        $dlc4 = safe_num_val($row['dlc4']);

        $largcp1 = safe_num_val($row['largcp1']);
        $largcp2 = safe_num_val($row['largcp2']);
        $largcp3 = safe_num_val($row['largcp3']);
        $largcp4 = safe_num_val($row['largcp4']);

        $especp1 = safe_num_val($row['especp1']);
        $especp2 = safe_num_val($row['especp2']);
        $especp3 = safe_num_val($row['especp3']);
        $especp4 = safe_num_val($row['especp4']);

        $area1 = safe_num_val($row['area1']);
        $area2 = safe_num_val($row['area2']);
        $area3 = safe_num_val($row['area3']);
        $area4 = safe_num_val($row['area4']);

        $formax1 = safe_num_val($row['formax1']);
        $formax2 = safe_num_val($row['formax2']);
        $formax3 = safe_num_val($row['formax3']);
        $formax4 = safe_num_val($row['formax4']);

        $limtresis1 = safe_num_val($row['limtresis1']);
        $limtresis2 = safe_num_val($row['limtresis2']);
        $limtresis3 = safe_num_val($row['limtresis3']);
        $limtresis4 = safe_num_val($row['limtresis4']);

        $localfrat1 = $row['localfrat1'] ?? '';
        $localfrat2 = $row['localfrat2'] ?? '';
        $localfrat3 = $row['localfrat3'] ?? '';
        $localfrat4 = $row['localfrat4'] ?? '';

        $responsavel = $row['responsavel'] ?? '';
        $procediment = $row['procediment'] ?? '';
        $prioridade1 = $row['prioridade1'] ?? '';
        $prioridade2 = $row['prioridade2'] ?? '';
        $prioridade3 = $row['prioridade3'] ?? '';
        $prioridade4 = $row['prioridade4'] ?? '';
        $conclusao = $row['conclusao'] ?? '';
        $comentarios = $row['comentarios'] ?? '';
        $endereco = $row['endereco'] ?? '';
        $ensaio_nome = $row['ensaio_tracao_solda_ASME_IX'] ?? '';
    } else {
        // defaults
        $num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R01";
    }
} catch (Throwable $e) {
    // fail silently but could log
    $num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R01";
}

// Busca dados da "máquina" (último registro tabela de maquinas, se existir)
$maquina_label = $modelo_maquina = $cert_maquina = $paquimetro = $cert_paquimetro = $termohigrometro = $cert_termohigro = '';
try {
    $sql2 = "SELECT CODM, versao_maquina, maquina_de_ensaio_universal_ensaio_tracao_solda_asme_ix, modelo_maquina_de_ensaio, certificado_de_calibracao_maquina_de_ensaio, paquimetro_universal, certificado_de_calibracao_paquimetro_universal, termohigrometro, certificado_de_calibracao_termohigrometro FROM ensaio_tracao_solda_asme_ix ORDER BY CODM DESC LIMIT 1";
    $res2 = $dbMaq->query($sql2);
    if ($res2 && $res2->num_rows) {
        $r2 = $res2->fetch_assoc();
        $maquina_label = $r2['maquina_de_ensaio_universal_ensaio_tracao_solda_asme_ix'] ?? '';
        $modelo_maquina = $r2['modelo_maquina_de_ensaio'] ?? '';
        $cert_maquina = $r2['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $paquimetro = $r2['paquimetro_universal'] ?? '';
        $cert_paquimetro = $r2['certificado_de_calibracao_paquimetro_universal'] ?? '';
        $termohigrometro = $r2['termohigrometro'] ?? '';
        $cert_termohigro = $r2['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // ignore
}

// Traduções para exibir as strings humanas
$procediment_text = descricaoProcedimento($procediment);
$prioridade1_text = descricaoProcedimento($prioridade1);
$prioridade2_text = descricaoProcedimento($prioridade2);
$prioridade3_text = descricaoProcedimento($prioridade3);
$prioridade4_text = descricaoProcedimento($prioridade4);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Ensaio de Dobramento — CSA W47.1</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="style.css">
<style>
:root{
  --bg:#f6f7fb;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e5e7eb;
  --primary:#2563eb;--primary-2:#1e40af;--radius:12px;
  --shadow:0 1px 2px rgba(16,24,40,.08),0 2px 10px rgba(16,24,40,.06);
}
*{box-sizing:border-box}
body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:var(--text);margin:0}
.cabecalho{position:sticky;top:0;background:var(--card);border-bottom:1px solid var(--border);z-index:10}
.cabecalho__menu{max-width:1100px;margin:0 auto;padding:10px 16px;display:flex;gap:10px;flex-wrap:wrap}
.cabecalho__menu__link{padding:8px 12px;border-radius:10px;text-decoration:none;color:var(--text);border:1px solid transparent}
.cabecalho__menu__link:hover{background:#f1f5f9;border-color:var(--border)}

.container{max-width:1100px;margin:24px auto;padding:0 16px}
.card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:18px;margin-bottom:16px}
.header-relatorio{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:8px}
.header-relatorio h1{margin:0;font-size:20px}
.responsavel label{font-size:.9rem;color:var(--muted)}

label{display:block;font-size:.9rem;color:var(--muted);margin-bottom:6px}
input[type="text"], input[type="number"], select, textarea, input[type="file"]{
  width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:10px;background:#fff;font-size:.95rem
}
.small-input{width:48%;display:inline-block;padding:6px;border-radius:8px;border:1px solid var(--border);box-sizing:border-box}
.lxcell{display:flex;gap:4%;align-items:center}

textarea{min-height:90px;resize:vertical}
input:focus, select:focus, textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.14)}

.table{width:100%;border-collapse:collapse;margin:14px 0;font-size:.95rem}
.table th, .table td{padding:10px;border:1px solid var(--border);vertical-align:middle;text-align:left}
.table thead th{background:#f8fafc;font-weight:600}
.tabela-titulo{text-align:center;font-weight:600;padding:8px 0;margin-bottom:6px}

.grid-2{display:grid;gap:12px}
@media(min-width:768px){.grid-2{grid-template-columns:1fr 1fr}}

.bts{background:var(--primary);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer;font-weight:600}
.muted{color:var(--muted)}
.notice{border-left:4px solid #f59e0b;padding:12px;background:#fff;border-radius:8px;margin-bottom:12px}
.small-center{max-width:300px}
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
    <div class="notice card"><?php echo $_SESSION['mensagem']; unset($_SESSION['mensagem']); ?></div>
  <?php endif; ?>

  <form method="POST" action="retrasolasmeix.php" class="card" enctype="multipart/form-data">
    <div class="header-relatorio">
      <h1>Ensaio de Dobramento – Conforme norma CSA W47.1-09</h1>
      <div class="responsavel small-center">
        <label for="responsavel">Responsável pelo Relatório</label>
        <select id="responsavel" name="responsavel" required>
          <option value="<?php echo s($responsavel); ?>"><?php echo s($responsavel ?: 'Selecione um responsável'); ?></option>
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

    <section>
      <h2>Informações do Cliente</h2>
      <p class="muted">Versão: <?php echo s($versaoSess); ?></p>
      <p class="muted">Nome do Cliente: <?php echo s($clienteSess); ?></p>
      <p class="muted">Endereço: <?php echo s($endEmpresa); ?></p>
      <h3>Número de Relatório: <?php echo s($num_relatorio); ?></h3>
      <h2>Teste Solicitado</h2>
      <p class="muted">Ensaio de Dobramento – Conforme norma CSA W47.1-09.</p>
    </section>

    <section style="margin-top:16px">
      <h2>Resultados</h2>

      <table class="table" aria-describedby="cp-table">
        <thead>
          <tr>
            <th>CP’s</th>
            <th>L x E (mm)</th>
            <th>Área (mm²)</th>
            <th>Força Máxima (N)</th>
            <th>Limite de Resistência (MPa)</th>
            <th>Local da Fratura / Tipo</th>
          </tr>
        </thead>
        <tbody>
          <!-- Row 1 -->
          <tr>
            <td>TR <input type="number" name="dlc1" id="dlc1" step="0.001" max="99999.99" value="<?php echo s($dlc1); ?>"></td>
            <td>
              <div class="lxcell">
                <input class="small-input" type="number" name="largcp1" id="largcp1" step="0.001" max="99999.99" value="<?php echo s($largcp1); ?>">
                <span style="align-self:center">×</span>
                <input class="small-input" type="number" name="especp1" id="especp1" step="0.001" max="99999.99" value="<?php echo s($especp1); ?>">
              </div>
            </td>
            <td><input type="number" name="area1" step="0.001" max="99999.99" value="<?php echo s($area1); ?>"></td>
            <td><input type="number" name="formax1" step="0.001" max="99999.99" value="<?php echo s($formax1); ?>"></td>
            <td><input type="number" name="limtresis1" step="0.001" max="99999.99" value="<?php echo s($limtresis1); ?>"></td>
            <td><input type="text" name="localfrat1" maxlength="40" value="<?php echo s($localfrat1); ?>"></td>
          </tr>

          <!-- Row 2 -->
          <tr>
            <td>TR <input type="number" name="dlc2" id="dlc2" step="0.001" max="99999.99" value="<?php echo s($dlc2); ?>"></td>
            <td>
              <div class="lxcell">
                <input class="small-input" type="number" name="largcp2" id="largcp2" step="0.001" max="99999.99" value="<?php echo s($largcp2); ?>">
                <span style="align-self:center">×</span>
                <input class="small-input" type="number" name="especp2" id="especp2" step="0.001" max="99999.99" value="<?php echo s($especp2); ?>">
              </div>
            </td>
            <td><input type="number" name="area2" step="0.001" max="99999.99" value="<?php echo s($area2); ?>"></td>
            <td><input type="number" name="formax2" step="0.001" max="99999.99" value="<?php echo s($formax2); ?>"></td>
            <td><input type="number" name="limtresis2" step="0.001" max="99999.99" value="<?php echo s($limtresis2); ?>"></td>
            <td><input type="text" name="localfrat2" maxlength="40" value="<?php echo s($localfrat2); ?>"></td>
          </tr>

          <!-- Row 3 -->
          <tr>
            <td>TR <input type="number" name="dlc3" id="dlc3" step="0.001" max="99999.99" value="<?php echo s($dlc3); ?>"></td>
            <td>
              <div class="lxcell">
                <input class="small-input" type="number" name="largcp3" id="largcp3" step="0.001" max="99999.99" value="<?php echo s($largcp3); ?>">
                <span style="align-self:center">×</span>
                <input class="small-input" type="number" name="especp3" id="especp3" step="0.001" max="99999.99" value="<?php echo s($especp3); ?>">
              </div>
            </td>
            <td><input type="number" name="area3" step="0.001" max="99999.99" value="<?php echo s($area3); ?>"></td>
            <td><input type="number" name="formax3" step="0.001" max="99999.99" value="<?php echo s($formax3); ?>"></td>
            <td><input type="number" name="limtresis3" step="0.001" max="99999.99" value="<?php echo s($limtresis3); ?>"></td>
            <td><input type="text" name="localfrat3" maxlength="40" value="<?php echo s($localfrat3); ?>"></td>
          </tr>

          <!-- Row 4 -->
          <tr>
            <td>TR <input type="number" name="dlc4" id="dlc4" step="0.001" max="99999.99" value="<?php echo s($dlc4); ?>"></td>
            <td>
              <div class="lxcell">
                <input class="small-input" type="number" name="largcp4" id="largcp4" step="0.001" max="99999.99" value="<?php echo s($largcp4); ?>">
                <span style="align-self:center">×</span>
                <input class="small-input" type="number" name="especp4" id="especp4" step="0.001" max="99999.99" value="<?php echo s($especp4); ?>">
              </div>
            </td>
            <td><input type="number" name="area4" step="0.001" max="99999.99" value="<?php echo s($area4); ?>"></td>
            <td><input type="number" name="formax4" step="0.001" max="99999.99" value="<?php echo s($formax4); ?>"></td>
            <td><input type="number" name="limtresis4" step="0.001" max="99999.99" value="<?php echo s($limtresis4); ?>"></td>
            <td><input type="text" name="localfrat4" maxlength="40" value="<?php echo s($localfrat4); ?>"></td>
          </tr>

        </tbody>
      </table>
    </section>

    <section class="card" style="margin-top:10px">
      <h2>Conclusão / Observação</h2>
      <label for="conclusao">Conclusão</label>
      <input type="text" id="conclusao" name="conclusao" maxlength="196" value="<?php echo s($conclusao); ?>">
      <label for="comentarios" style="margin-top:8px">Comentários</label>
      <input type="text" id="comentarios" name="comentarios" maxlength="196" value="<?php echo s($comentarios); ?>">
    </section>

    <section class="grid-2" style="margin-top:10px">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>▪ <?php echo s($maquina_label); ?></td><td>Modelo: <?php echo s($modelo_maquina); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo s($cert_maquina); ?></td></tr>
            <tr><td>▪ <?php echo s($paquimetro); ?></td><td><?php echo s($cert_paquimetro); ?></td></tr>
            <tr><td>▪ <?php echo s($termohigrometro); ?></td><td><?php echo s($cert_termohigro); ?></td></tr>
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

    <section class="card" style="margin-top:12px">
      <h2>Procedimentos / Métodos</h2>
      <div style="display:grid;gap:10px">
        <label>Procedimento principal</label>
        <select name="procediment" id="procedimentInput">
          <option value="<?php echo s($procediment); ?>"><?php echo s($procediment_text ?: 'Selecione...'); ?></option>
          <option value="1">QW-152 e QW-153 (ASME Seção IX)</option>
          <option value="2">QW-462.1(a) (préparação)</option>
          <option value="3">Procedimento interno IT 001</option>
          <option value="4">Procedimento realizado pelo cliente</option>
          <option value="5">Outro</option>
        </select>

        <label>Prioridades</label>
        <select name="prioridade1"><option value="<?php echo s($prioridade1); ?>"><?php echo s($prioridade1_text ?: '—'); ?></option>
            <option value="1">QW-152 / QW-153</option>
            <option value="2">QW-462.1(a)</option>
            <option value="3">IT 001</option>
            <option value="4">Pelo cliente</option>
            <option value="5">Outro</option></select>

        <select name="prioridade2"><option value="<?php echo s($prioridade2); ?>"><?php echo s($prioridade2_text ?: '—'); ?></option>
            <option value="1">QW-152 / QW-153</option>
            <option value="2">QW-462.1(a)</option>
            <option value="3">IT 001</option>
            <option value="4">Pelo cliente</option>
            <option value="5">Outro</option></select>

        <select name="prioridade3"><option value="<?php echo s($prioridade3); ?>"><?php echo s($prioridade3_text ?: '—'); ?></option>
            <option value="1">QW-152 / QW-153</option>
            <option value="2">QW-462.1(a)</option>
            <option value="3">IT 001</option>
            <option value="4">Pelo cliente</option>
            <option value="5">Outro</option></select>

        <select name="prioridade4"><option value="<?php echo s($prioridade4); ?>"><?php echo s($prioridade4_text ?: '—'); ?></option>
            <option value="1">QW-152 / QW-153</option>
            <option value="2">QW-462.1(a)</option>
            <option value="3">IT 001</option>
            <option value="4">Pelo cliente</option>
            <option value="5">Outro</option></select>
      </div>
    </section>

    <section class="card" style="margin-top:12px">
      <div class="tabela-titulo">Datas de Recepção, Conclusão e Responsáveis Técnicos</div>
      <table class="table">
        <thead>
          <tr><th>Data de Recepção</th><th>Data de Conclusão</th><th>Responsável Técnico 1</th><th>Responsável Técnico 2</th></tr>
        </thead>
        <tbody>
          <tr>
            <td><?php echo $dataEntrada ? s(date('d/m/Y', strtotime($dataEntrada))) : '-'; ?></td>
            <td><?php echo $dataPrevista ? s(date('d/m/Y', strtotime($dataPrevista))) : '-'; ?></td>
            <td>Leonardo Martins T.<br><span class="muted">Técnico de Laboratório</span></td>
            <td>Johnny A. Pereira<br><span class="muted">Técnico Responsável</span><br>CREA SP 5063009411</td>
          </tr>
        </tbody>
      </table>

      <p class="muted" style="margin-top:12px">
        Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório.
        Formulário n° QS-LAB-002 Rev.: 00<?php echo s($revisao); ?>
      </p>
    </section>

    <input type="hidden" name="edic" value="<?php echo s(1); ?>">
    <button class="bts" type="submit" name="submit">Cadastrar</button>
  </form>
</main>
</body>
</html>
