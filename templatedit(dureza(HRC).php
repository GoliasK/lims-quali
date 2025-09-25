<?php
// templat_dureza_brinell.php
// Versão reescrita com sessão no topo, consultas preparadas, HTML limpo e CSS moderno.

// Mostra erros em dev (remova em produção)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Inicia sessão antes de qualquer saída
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// --- Config DB ---
$servername = "localhost";
$username   = "root";
$password   = "";
$port       = 3306;

// Função utilitária para mostrar valores seguros no HTML
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// Conectar bancos (tratamento simples)
try {
    $dbCadastro   = new mysqli($servername, $username, $password, "cadastro", $port);
    $dbRelatorios = new mysqli($servername, $username, $password, "relatorios", $port);
    $dbMaterial   = new mysqli($servername, $username, $password, "material", $port);
    $dbMaquinas   = new mysqli($servername, $username, $password, "maquinas", $port);
} catch (mysqli_sql_exception $e) {
    // Em produção, logue. Aqui exibimos erro simples.
    die("Erro de conexão com o banco.");
}

// Variáveis de sessão com fallback seguro
$ordem_servico = (int) ($_SESSION['ordem_servico'] ?? 0);
$material_sess = $_SESSION['material'] ?? '';
$cliente       = $_SESSION['cliente'] ?? '';
$versao        = $_SESSION['versao'] ?? '';
$endEmpresa    = $_SESSION['END_EMPRESA'] ?? '';
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$dataEntrada   = $_SESSION['data_entrada'] ?? null;
$dataPrevista  = $_SESSION['data_prevista'] ?? null;

// --- Ler especificação (Dureza Brinell mínimos, se existir) ---
$Dureza_Brinell_min = $Dureza_Rockwell_C_min = $Dureza_Rockwell_A_min = '';
try {
    $stmt = $dbMaterial->prepare(
        "SELECT Dureza_Brinell_min, Dureza_Rockwell_C_min, Dureza_Rockwell_A_min
         FROM especificacao
         WHERE amostra = ?
           AND versao = (SELECT MAX(versao) FROM especificacao WHERE amostra = ?)
         LIMIT 1"
    );
    $stmt->bind_param("ss", $material_sess, $material_sess);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $Dureza_Brinell_min     = $row['Dureza_Brinell_min'] ?? '';
        $Dureza_Rockwell_C_min  = $row['Dureza_Rockwell_C_min'] ?? '';
        $Dureza_Rockwell_A_min  = $row['Dureza_Rockwell_A_min'] ?? '';
    }
} catch (Throwable $e) {
    // fail silently for now
}

// --- Buscar último registro em ensaio_durezahrc (última sequencia) ---
$maquina_de_ensaio = $modelo_maquina_de_ensaio = $certificado_de_calibracao_maquina_de_ensaio =
$termohigrometro = $certificado_de_calibracao_termohigrometro = '';
// Campos do registro de ensaio
$nucleo1 = $nucleo2 = $nucleo3 = $nucleom = $nponton = '';
$superficie1 = $superficie2 = $superficie3 = $superficiem = $sponton = '';
$procediment = $prioridade1 = $prioridade2 = $prioridade3 = $prioridade4 = '';
$conclusao = $comentarios = '';
$responsavel = '';
$revisao = 1;

try {
    $stmt = $dbRelatorios->prepare("
        SELECT *
        FROM ensaio_durezahrc
        WHERE id = ?
        ORDER BY sequencia DESC
        LIMIT 1
    ");
    $stmt->bind_param("i", $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        // pega revisao +1 (seguindo lógica anterior)
        $revisao = (isset($row['revisao']) && $row['revisao'] !== null) ? ((int)$row['revisao'] + 1) : 1;

        $responsavel = $row['responsavel'] ?? '';
        $procediment = $row['procediment'] ?? '';
        $prioridade1 = $row['prioridade1'] ?? '';
        $prioridade2 = $row['prioridade2'] ?? '';
        $prioridade3 = $row['prioridade3'] ?? '';
        $prioridade4 = $row['prioridade4'] ?? '';
        $conclusao   = $row['conclusao'] ?? '';
        $comentarios = $row['comentarios'] ?? '';

        // valores numéricos (pontos)
        $nucleo1 = $row['nucleo1'] ?? '';
        $nucleo2 = $row['nucleo2'] ?? '';
        $nucleo3 = $row['nucleo3'] ?? '';
        $nucleom = $row['nucleom'] ?? '';
        $nponton = $row['nponton'] ?? '';

        $superficie1 = $row['superficie1'] ?? '';
        $superficie2 = $row['superficie2'] ?? '';
        $superficie3 = $row['superficie3'] ?? '';
        $superficiem = $row['superficiem'] ?? '';
        $sponton     = $row['sponton'] ?? '';

        // equipamentos
        $maquina_de_ensaio = $row['maquina_de_ensaio_durometro_vickers_marca_microtest'] ?? '';
        $modelo_maquina_de_ensaio = $row['modelo_maquina_de_ensaio'] ?? '';
        $certificado_de_calibracao_maquina_de_ensaio = $row['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $termohigrometro = $row['termohigrometro'] ?? '';
        $certificado_de_calibracao_termohigrometro = $row['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // ignore for now
}

// Número do relatório
$ano = date("y");
$cod_teste = 9;
$num_relatorio = "{$ano}.{$cliente_id}.{$os}.0{$cod_teste}.R0" . h($revisao);

// procedimento texto a partir de código
function procedure_text($code) {
    $map = [
        '1' => "As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.",
        '2' => "Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.",
        '3' => "Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d).",
        '4' => "O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.",
        '5' => "Procedimento interno IT 001."
    ];
    return $map[(string)$code] ?? '';
}

$procediment_ = procedure_text($procediment);
$prioridade_1 = procedure_text($prioridade1);
$prioridade_2 = procedure_text($prioridade2);
$prioridade_3 = procedure_text($prioridade3);
$prioridade_4 = procedure_text($prioridade4);

// --- HTML abaixo ---
?><!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Ensaio de Dureza Brinell (HBw)</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="style.css">
<style>
  :root{
    --bg:#f6f7fb;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e5e7eb;
    --primary:#2563eb;--primary-2:#1e40af;--radius:12px;--shadow:0 1px 2px rgba(16,24,40,.08),0 2px 10px rgba(16,24,40,.06);
  }
  *{box-sizing:border-box} html{scroll-behavior:smooth}
  body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:var(--text);margin:0;line-height:1.35}
  .cabecalho{position:sticky;top:0;z-index:10;background:var(--card);border-bottom:1px solid var(--border)}
  .cabecalho__menu{max-width:1100px;margin:0 auto;padding:10px 16px;display:flex;gap:10px;flex-wrap:wrap}
  .cabecalho__menu__link{padding:8px 12px;border-radius:10px;text-decoration:none;color:var(--text);border:1px solid transparent}
  .cabecalho__menu__link:hover{background:#f1f5f9;border-color:var(--border)}
  .container{max-width:1100px;margin:24px auto;padding:0 16px}
  .card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:18px;margin-bottom:16px}
  .header-relatorio{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:8px}
  .header-relatorio h1{margin:0;font-size:22px}
  label{display:block;margin-bottom:6px;color:var(--muted)}
  input[type=text],input[type=number],select,textarea,input[type=file]{width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:10px;background:#fff;font-size:.95rem}
  input[type=number]{text-align:center}
  textarea{min-height:90px;resize:vertical}
  input:focus,select:focus,textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.18)}
  .grid{display:grid;gap:12px}.grid-2{grid-template-columns:1fr}@media(min-width:768px){.grid-2{grid-template-columns:1fr 1fr}}
  table{width:100%;border-collapse:collapse;margin:10px 0;font-size:.95rem}
  table th, table td{padding:10px;border:1px solid var(--border);vertical-align:middle}
  .table-header{background:#f8fafc;font-weight:600}
  .tabela-titulo{text-align:center;font-weight:600;padding:8px 0}
  .bts{background:var(--primary);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer;font-weight:600}
  .bts:hover{background:var(--primary-2)}
  .muted{color:var(--muted)}
  .small{font-size:.9rem}
</style>

<script>
/**
 * JS de cálculo de médias — cuida de inputs inexistentes e formata 3 casas decimais
 */
function calculateAverage(ids, outId) {
    let sum = 0, count = 0;
    ids.forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        const val = parseFloat(el.value);
        if (!isNaN(val)) { sum += val; count++; }
    });
    const avg = count > 0 ? (sum / count).toFixed(3) : '';
    const out = document.getElementById(outId);
    if (out) out.value = avg;
}

function setupListeners(srcIds, outId) {
    srcIds.forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        el.addEventListener('input', () => calculateAverage(srcIds, outId));
    });
}

document.addEventListener('DOMContentLoaded', function() {
    setupListeners(['ponton1','ponton2','ponton3'],'medion');
    setupListeners(['pontos1','pontos2','pontos3'],'medios');
    // calcula inicialmente (sevier valores já carregados)
    calculateAverage(['ponton1','ponton2','ponton3'],'medion');
    calculateAverage(['pontos1','pontos2','pontos3'],'medios');
});
</script>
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
  <form method="POST" action="redureahrcedit.php" enctype="multipart/form-data">
    <div class="header-relatorio card">
      <h1>Ensaio de Dureza Brinell (HBw)</h1>
      <div style="min-width:220px">
        <label for="responsavel">Responsável pelo Relatório</label>
        <select id="responsavel" name="responsavel" required>
          <option value="<?php echo h($responsavel); ?>"><?php echo h($responsavel ?: 'Selecione um responsável'); ?></option>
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
      <p class="muted">Versão: <?php echo h($versao ?: '-'); ?></p>
      <p class="muted">Nome do Cliente: <?php echo h($cliente ?: '-'); ?></p>
      <p class="muted">Endereço: <?php echo h($endEmpresa ?: '-'); ?></p>
      <h3>Número de Relatório: <?php echo h($num_relatorio); ?></h3>
      <p class="muted">Teste(s)/Análise(s): Ensaio de Dureza Brinell (HBw)</p>
    </section>

    <section class="card">
      <h2>Resultados (Brinell)</h2>

      <p class="small"><strong>Material:</strong> <?php echo h($material_sess ?: '-'); ?> — mesmo que não mude, reescreva o valor</p>

      <table aria-describedby="tabela-brinell">
        <thead>
          <tr class="table-header">
            <th>Região</th>
            <th>Ponto 01</th>
            <th>Ponto 02</th>
            <th>Ponto 03</th>
            <th>Média</th>
            <th>Brinell (HBw)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Núcleo</td>
            <td><input type="number" id="ponton1" name="nucleo1" step="0.001" max="9999.99" min="0" value="<?php echo h($nucleo1); ?>"></td>
            <td><input type="number" id="ponton2" name="nucleo2" step="0.001" max="9999.99" min="0" value="<?php echo h($nucleo2); ?>"></td>
            <td><input type="number" id="ponton3" name="nucleo3" step="0.001" max="9999.99" min="0" value="<?php echo h($nucleo3); ?>"></td>
            <td><input type="number" id="medion" name="nucleom" step="0.001" readonly value="<?php echo h($nucleom); ?>"></td>
            <td><input type="number" id="pontonn" name="nponton" step="0.001" max="9999.99" min="0" value="<?php echo h($nponton); ?>"></td>
          </tr>

          <tr>
            <td>Superfície</td>
            <td><input type="number" id="pontos1" name="superficie1" step="0.001" max="9999.99" min="0" value="<?php echo h($superficie1); ?>"></td>
            <td><input type="number" id="pontos2" name="superficie2" step="0.001" max="9999.99" min="0" value="<?php echo h($superficie2); ?>"></td>
            <td><input type="number" id="pontos3" name="superficie3" step="0.001" max="9999.99" min="0" value="<?php echo h($superficie3); ?>"></td>
            <td><input type="number" id="medios" name="superficiem" step="0.001" readonly value="<?php echo h($superficiem); ?>"></td>
            <td><input type="number" id="pontons" name="sponton" step="0.001" max="9999.99" min="0" value="<?php echo h($sponton); ?>"></td>
          </tr>
        </tbody>
      </table>

      <div class="grid grid-2">
        <div>
          <label for="conclusao">Conclusão</label>
          <input type="text" id="conclusao" name="conclusao" maxlength="196" value="<?php echo h($conclusao); ?>">
        </div>
        <div>
          <label for="comentarios">Comentários</label>
          <input type="text" id="comentarios" name="comentarios" maxlength="196" value="<?php echo h($comentarios); ?>">
        </div>
      </div>
    </section>

    <section class="card">
      <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
      <table>
        <tbody>
          <tr>
            <td>▪ <?php echo h($maquina_de_ensaio); ?></td>
            <td>Modelo: <?php echo h($modelo_maquina_de_ensaio); ?></td>
          </tr>
          <tr>
            <td>Certificado de Calibração n°</td>
            <td><?php echo h($certificado_de_calibracao_maquina_de_ensaio); ?></td>
          </tr>
          <tr>
            <td>▪ <?php echo h($termohigrometro); ?></td>
            <td><?php echo h($certificado_de_calibracao_termohigrometro); ?></td>
          </tr>
        </tbody>
      </table>
    </section>

    <section class="card">
      <div class="tabela-titulo">Condições Ambientais dos Ensaios</div>
      <table>
        <tbody>
          <tr><td>Temperatura de realização do ensaio/análise</td><td>22°C</td></tr>
          <tr><td>Condições Ambientais</td><td>-</td></tr>
          <tr><td>Temperatura</td><td>22°C</td></tr>
          <tr><td>Umidade</td><td>50%</td></tr>
        </tbody>
      </table>
    </section>

    <section class="card">
      <h2>Procedimentos / Métodos</h2>
      <div class="grid grid-2">
        <div>
          <label for="procedimentInput">Procedimento principal</label>
          <select id="procedimentInput" name="procediment">
            <option value="<?php echo h($procediment); ?>"><?php echo h($procediment_ ?: 'Selecione o procedimento'); ?></option>
            <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 018.</option>
                            <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                            <option value="3">Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)..</option>
                            <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                            <option value="5">Procedimento interno IT 001.</option>
          </select>
        </div>

        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <option value="<?php echo h($prioridade1); ?>"><?php echo h($prioridade_1 ?: '—'); ?></option>
           <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 018.</option>
                            <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                            <option value="3">Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)..</option>
                            <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                            <option value="5">Procedimento interno IT 001.</option>
          </select>
        </div>

        <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2">
            <option value="<?php echo h($prioridade2); ?>"><?php echo h($prioridade_2 ?: '—'); ?></option>
           <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 018.</option>
                            <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                            <option value="3">Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)..</option>
                            <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                            <option value="5">Procedimento interno IT 001.</option>
          </select>
        </div>

        <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="prioridade3Input" name="prioridade3">
            <option value="<?php echo h($prioridade3); ?>"><?php echo h($prioridade_3 ?: '—'); ?></option>
            <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 018.</option>
                            <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                            <option value="3">Preparação dos corpos de prova para o ensaio de tração conforme ASME Seção IX Edição 2023 QW-462.1(d)..</option>
                            <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                            <option value="5">Procedimento interno IT 001.</option>
          </select>
        </div>
      </div>
    </section>

    <section class="card">
      <div class="tabela-titulo">Datas de Recepção, Conclusão e Responsáveis Técnicos</div>
      <table>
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

    <!-- campos úteis -->
    <input type="hidden" name="num_relatorio" value="<?php echo h($num_relatorio); ?>">
    <button class="bts" type="submit" name="submit">Cadastrar</button>
  </form>
</main>
</body>
</html>
