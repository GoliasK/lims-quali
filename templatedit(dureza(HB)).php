<?php
// --- Topo: configurações e sessão (NUNCA enviar saída antes daqui) ---
ini_set('display_errors', '1');
error_reporting(E_ALL);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// --- Config DB ---
$servername = "localhost";
$username   = "root";
$password   = "";
$port       = 3306;

// ativa exceptions no mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Conexões (cada DB em sua variável)
try {
    $dbRelatorios = new mysqli($servername, $username, $password, "relatorios", $port);
    $dbMaterial   = new mysqli($servername, $username, $password, "material", $port);
    $dbMaquinas   = new mysqli($servername, $username, $password, "maquinas", $port);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Erro ao conectar ao banco de dados.");
}

// --- Sessão (fallbacks seguros) ---
$ordem_servico = (int) ($_SESSION['ordem_servico'] ?? 0);
$material      = (string) ($_SESSION['material'] ?? '');
$cliente       = (string) ($_SESSION['cliente'] ?? '');
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$dataEntrada   = $_SESSION['data_entrada'] ?? null;
$dataPrevista  = $_SESSION['data_prevista'] ?? null;

// --- Funções utilitárias ---
function hyphenIfEmpty($v) {
    return ($v === null || $v === '') ? '' : $v;
}
function mapProcedure($code) {
    // Se for numérico, converte; caso contrário, retorna o próprio texto recebido
    $map = [
        1 => "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 018.",
        2 => "ASTM E 10, ASTM E 370 e ASTM E 140",
        3 => "Os resultados obtidos no ensaio(s) e/ou análise(s) apresentados no presente relatório têm significação restrita e se aplicam apenas às amostras ensaiadas/analisadas.",
        4 => "Procedimento informado pelo cliente.",
        5 => "Procedimento interno IT 001."
    ];
    if ($code === null || $code === '') return '';
    if (is_numeric($code)) {
        $n = (int)$code;
        return $map[$n] ?? '';
    }
    return (string)$code;
}

// --- Buscar dados do 'especificacao' (Durezas mínimas) se houver material --- 
$Dureza_Brinell_min = $Dureza_Rockwell_C_min = $Dureza_Rockwell_A_min = '';
if ($material !== '') {
    $sqlSpec = "SELECT Dureza_Brinell_min, Dureza_Rockwell_C_min, Dureza_Rockwell_A_min
                FROM especificacao
                WHERE amostra = ?
                  AND versao = (SELECT MAX(versao) FROM especificacao WHERE amostra = ?)";
    try {
        $stmt = $dbMaterial->prepare($sqlSpec);
        $stmt->bind_param("ss", $material, $material);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $Dureza_Brinell_min     = $row['Dureza_Brinell_min'] ?? '';
            $Dureza_Rockwell_C_min  = $row['Dureza_Rockwell_C_min'] ?? '';
            $Dureza_Rockwell_A_min  = $row['Dureza_Rockwell_A_min'] ?? '';
        }
    } catch (Throwable $e) {
        // Continue silenciosamente (não estoura a página de edição)
    }
}

// --- Buscar o último registro de ensaio_durezahb para essa ordem (prepared stmt) ---
$revisao = 1;
$nucleo1 = $nucleo2 = $nucleo3 = $nucleom = $nponton = '';
$superficie1 = $superficie2 = $superficie3 = $superficiem = $sponton = '';
$procediment = $prioridade1 = $prioridade2 = $prioridade3 = $prioridade4 = '';
$conclusao = $comentarios = $responsavel = $endereco = '';

try {
    $sqlLast = "SELECT revisao, sequencia, responsavel, ensaio_durezahb, endereco, conclusao, comentarios, procediment, prioridade1, prioridade2, prioridade3, prioridade4,
                       nucleo1, nucleo2, nucleo3, nucleom, nponton,
                       superficie1, superficie2, superficie3, superficiem, sponton
                FROM ensaio_durezahb
                WHERE id = ?
                ORDER BY sequencia DESC, revisao DESC
                LIMIT 1";
    $stmt = $dbRelatorios->prepare($sqlLast);
    $stmt->bind_param("i", $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $revisao       = isset($row['revisao']) ? ((int)$row['revisao'] + 1) : 1; // seguir comportamento anterior
        $responsavel   = $row['responsavel'] ?? '';
        $conclusao     = $row['conclusao'] ?? '';
        $comentarios   = $row['comentarios'] ?? '';
        $procediment   = $row['procediment'] ?? '';
        $prioridade1   = $row['prioridade1'] ?? '';
        $prioridade2   = $row['prioridade2'] ?? '';
        $prioridade3   = $row['prioridade3'] ?? '';
        $prioridade4   = $row['prioridade4'] ?? '';
        $nucleo1       = $row['nucleo1'] ?? '';
        $nucleo2       = $row['nucleo2'] ?? '';
        $nucleo3       = $row['nucleo3'] ?? '';
        $nucleom       = $row['nucleom'] ?? '';
        $nponton       = $row['nponton'] ?? '';
        $superficie1   = $row['superficie1'] ?? '';
        $superficie2   = $row['superficie2'] ?? '';
        $superficie3   = $row['superficie3'] ?? '';
        $superficiem   = $row['superficiem'] ?? '';
        $sponton       = $row['sponton'] ?? '';
        $endereco      = $row['endereco'] ?? '';
    }
} catch (Throwable $e) {
    // silencioso - mantém valores vazios
}
$maquina_de_ensaio = $modelo_maquina_de_ensaio = $certificado_calibracao_maquina = '';
$termohigrometro = $certificado_calibracao_termohigrometro = '';

try {
    $sql = "SELECT 
                CODM,
                versao_maquina,
                maquina_de_ensaio_universal_durometro_de_bancada_modelo,
                modelo_maquina_de_ensaio,
                certificado_de_calibracao_maquina_de_ensaio,
                termohigrometro,
                certificado_de_calibracao_termohigrometro
            FROM ensaio_durezahb
            ORDER BY CODM DESC
            LIMIT 1";
    $result = $dbMaquinas->query($sql);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $maquina_de_ensaio = $row['maquina_de_ensaio_universal_durometro_de_bancada_modelo'] ?? '';
        $modelo_maquina_de_ensaio = $row['modelo_maquina_de_ensaio'] ?? '';
        $certificado_calibracao_maquina = $row['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $termohigrometro = $row['termohigrometro'] ?? '';
        $certificado_calibracao_termohigrometro = $row['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // segue com valores vazios
}
// --- num_relatorio ---
$ano = date("y");
$cod_teste = 10;
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R00$revisao";

// --- Mapear procedimentos para texto (se for numérico, converte) ---
$procediment_text   = mapProcedure($procediment);
$prioridade1_text   = mapProcedure($prioridade1);
$prioridade2_text   = mapProcedure($prioridade2);
$prioridade3_text   = mapProcedure($prioridade3);
$prioridade4_text   = mapProcedure($prioridade4);

// Garantir que valores numéricos vazios fiquem como '' para inputs
function safeVal($v) { return ($v === null) ? '' : $v; }

// --- fim do PHP de preparação; agora o HTML ----
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ensaio Dureza Brinell (HBw) — Edição</title>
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
  .table thead tr:first-child th:first-child{border-top-left-radius:10px}
  .table thead tr:first-child th:last-child{border-top-right-radius:10px}
  .table tbody tr:last-child td:first-child{border-bottom-left-radius:10px;border-bottom:1px solid var(--border)}
  .table tbody tr:last-child td:last-child{border-bottom-right-radius:10px;border-bottom:1px solid var(--border)}
  .tabela-titulo{text-align:center;font-weight:600;padding:8px 0}
  .bts{background:var(--primary);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer;font-weight:600;transition:transform .05s ease,background .2s ease}
.bts:hover{background:var(--primary-2)} .muted{color:var(--muted)} .mb-0{margin-bottom:0}
  .muted{color:var(--muted)} .mb-0{margin-bottom:0}
</style>

<!-- JS: cálculos de média -->
<script>
function calculateAverage(ids, targetId) {
    let sum = 0, count = 0;
    ids.forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        let v = parseFloat(el.value);
        if (!isNaN(v)) { sum += v; count++; }
    });
    document.getElementById(targetId).value = (count>0) ? (sum / count).toFixed(3) : '';
}

function setupListeners(ids, targetId) {
    ids.forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('input', () => calculateAverage(ids, targetId), {passive:true});
    });
}

window.addEventListener('DOMContentLoaded', function () {
    setupListeners(['ponton1','ponton2','ponton3'],'medion');
    setupListeners(['pontos1','pontos2','pontos3'],'medios');
    // calcular valores iniciais (caso venham do servidor)
    calculateAverage(['ponton1','ponton2','ponton3'],'medion');
    calculateAverage(['pontos1','pontos2','pontos3'],'medios');
});
</script>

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
  <form id="pdfForm" method="POST" action="redureahbedit.php" enctype="multipart/form-data">
    <div class="header-relatorio card">
      <h1>Ensaio de Dureza Brinell (HBw)</h1>
      <div class="responsavel">
        <label for="responsavel">Responsável pelo Relatório:</label>
        <select id="responsavel" name="responsavel" required>
          <option value="<?php echo htmlspecialchars($responsavel); ?>"><?php echo htmlspecialchars($responsavel ?: 'Selecione um responsável'); ?></option>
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
      <p class="small muted">Versão: <?php echo htmlspecialchars($_SESSION['versao'] ?? ''); ?></p>
      <p class="small muted">Nome do Cliente: <?php echo htmlspecialchars($cliente); ?></p>
      <p class="small muted">Endereço: <?php echo htmlspecialchars($endereco ?: ($_SESSION['END_EMPRESA'] ?? '')); ?></p>
      <h3>Número de Relatório: <?php echo htmlspecialchars($num_relatorio); ?></h3>
      <p class="muted">Teste(s)/Análise(s) Solicitado(a): Ensaio de Dureza Brinell (HBw)</p>
    </section>

    <section class="card">
      <h2>Resultados</h2>

      <div class="small muted">Material: <?php echo htmlspecialchars($material ?: ($_SESSION['material'] ?? '-')); ?></div>

      <!-- Tabela de medições -->
      <table class="table table-condensed" aria-label="Medições Brinell">
        <thead>
          <tr>
            <th>Região</th>
            <th>Ponto 01</th>
            <th>Ponto 02</th>
            <th>Ponto 03</th>
            <th>Média</th>
            <th>Brinell (HBw) / Especificado</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Núcleo</td>
            <td><input id="ponton1"   name="nucleo1"   type="number" step="0.001" max="99999.99" min="0" value="<?php echo htmlspecialchars(safeVal($nucleo1)); ?>" class="input-inline"></td>
            <td><input id="ponton2"   name="nucleo2"   type="number" step="0.001" max="99999.99" min="0" value="<?php echo htmlspecialchars(safeVal($nucleo2)); ?>" class="input-inline"></td>
            <td><input id="ponton3"   name="nucleo3"   type="number" step="0.001" max="99999.99" min="0" value="<?php echo htmlspecialchars(safeVal($nucleo3)); ?>" class="input-inline"></td>
            <td><input id="medion"    name="nucleom"   type="number" step="0.001" readonly value="<?php echo htmlspecialchars(safeVal($nucleom)); ?>" class="input-inline"></td>
            <td><input id="pontonn"   name="nponton"   type="number" step="0.001" max="99999.99" min="0" value="<?php echo htmlspecialchars(safeVal($nponton)); ?>" class="input-inline"></td>
          </tr>

          <tr>
            <td>Superfície</td>
            <td><input id="pontos1"   name="superficie1" type="number" step="0.001" max="99999.99" min="0" value="<?php echo htmlspecialchars(safeVal($superficie1)); ?>" class="input-inline"></td>
            <td><input id="pontos2"   name="superficie2" type="number" step="0.001" max="99999.99" min="0" value="<?php echo htmlspecialchars(safeVal($superficie2)); ?>" class="input-inline"></td>
            <td><input id="pontos3"   name="superficie3" type="number" step="0.001" max="99999.99" min="0" value="<?php echo htmlspecialchars(safeVal($superficie3)); ?>" class="input-inline"></td>
            <td><input id="medios"    name="superficiem" type="number" step="0.001" readonly value="<?php echo htmlspecialchars(safeVal($superficiem)); ?>" class="input-inline"></td>
            <td><input id="pontons"   name="sponton"     type="number" step="0.001" max="99999.99" min="0" value="<?php echo htmlspecialchars(safeVal($sponton)); ?>" class="input-inline"></td>
          </tr>
        </tbody>
      </table>

      <!-- Mostrar mínimos especificados (se houver) -->
      <?php if ($Dureza_Brinell_min || $Dureza_Rockwell_C_min || $Dureza_Rockwell_A_min): ?>
      <div class="muted small" style="margin-top:8px">
        Especificações mínimas (quando disponíveis): Brinell <?php echo htmlspecialchars($Dureza_Brinell_min); ?> — Rockwell C <?php echo htmlspecialchars($Dureza_Rockwell_C_min); ?> — Rockwell A <?php echo htmlspecialchars($Dureza_Rockwell_A_min); ?>
      </div>
      <?php endif; ?>

    </section>

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <label for="conclusao">Conclusão</label>
      <input id="conclusao" name="conclusao" type="text" maxlength="196" value="<?php echo htmlspecialchars($conclusao); ?>">

      <label for="comentarios" style="margin-top:10px">Comentários</label>
      <input id="comentarios" name="comentarios" type="text" maxlength="196" value="<?php echo htmlspecialchars($comentarios); ?>">
    </section>

    <section class="grid grid-2">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table table-condensed">
          <tbody>
            <tr><td>▪ <?php echo htmlspecialchars($maquina_de_ensaio_universal_durometro_de_bancada_modelo ?? ''); ?></td><td>Modelo: <?php echo htmlspecialchars($modelo_maquina_de_ensaio ?? ''); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($certificado_de_calibracao_maquina_de_ensaio ?? ''); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($termohigrometro ?? ''); ?></td><td></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($certificado_de_calibracao_termohigrometro ?? ''); ?></td></tr>
          </tbody>
        </table>
      </div>

      <div class="card">
        <div class="tabela-titulo">Condições Ambientais dos Ensaios</div>
        <table class="table table-condensed">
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
            <option value="<?php echo htmlspecialchars($procediment); ?>"><?php echo htmlspecialchars($procediment_text ?: 'Selecione'); ?></option>
            <option value="1">IT 018</option>
            <option value="2">ASTM E 10, E 370, E 140</option>
            <option value="3">Observação sobre significação dos resultados</option>
            <option value="4">Procedimento informado pelo cliente</option>
            <option value="5">Procedimento interno IT 001</option>
          </select>
        </div>

        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <option value="<?php echo htmlspecialchars($prioridade1); ?>"><?php echo htmlspecialchars($prioridade1_text ?: 'Selecione'); ?></option>
            <option value="1">IT 018</option>
            <option value="2">ASTM E 10, E 370, E 140</option>
            <option value="3">Observação sobre significação dos resultados</option>
            <option value="4">Procedimento informado pelo cliente</option>
            <option value="5">Procedimento interno IT 001</option>
          </select>
        </div>

        <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2">
            <option value="<?php echo htmlspecialchars($prioridade2); ?>"><?php echo htmlspecialchars($prioridade2_text ?: 'Selecione'); ?></option>
            <option value="1">IT 018</option>
            <option value="2">ASTM E 10, E 370, E 140</option>
            <option value="3">Observação sobre significação dos resultados</option>
            <option value="4">Procedimento informado pelo cliente</option>
            <option value="5">Procedimento interno IT 001</option>
          </select>
        </div>

        <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="prioridade3Input" name="prioridade3">
            <option value="<?php echo htmlspecialchars($prioridade3); ?>"><?php echo htmlspecialchars($prioridade3_text ?: 'Selecione'); ?></option>
            <option value="1">IT 018</option>
            <option value="2">ASTM E 10, E 370, E 140</option>
            <option value="3">Observação sobre significação dos resultados</option>
            <option value="4">Procedimento informado pelo cliente</option>
            <option value="5">Procedimento interno IT 001</option>
          </select>
        </div>
      </div>
    </section>

    <section class="card">
      <div class="tabela-titulo">Datas de Recepção, Conclusão e Responsáveis Técnicos</div>
      <table class="table table-condensed">
        <thead>
          <tr>
            <th>Data de Recepção</th>
            <th>Data de Conclusão</th>
            <th>Responsável Técnico 1</th>
            <th>Responsável Técnico 2</th>
          </tr>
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

      <p class="muted small" style="margin-top:12px">
        Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório.
        Formulário n° QS-LAB-002 Rev.: 00<?php echo htmlspecialchars((string)$revisao); ?>
      </p>
    </section>

    <!-- Campos ocultos que podem ser úteis no POST -->
    <input type="hidden" name="ordem_servico" value="<?php echo htmlspecialchars($ordem_servico); ?>">
    <input type="hidden" name="revisao" value="<?php echo htmlspecialchars($revisao); ?>">
    <input type="hidden" name="num_relatorio" value="<?php echo htmlspecialchars($num_relatorio); ?>">

    <div style="text-align:center;margin-top:8px">
      <button class="bts" type="submit" name="submit">Salvar / Cadastrar</button>
    </div>
  </form>
</main>

</body>
</html>
