<?php
// ===== TOPO ABSOLUTO =====
// (Ligado só em desenvolvimento)
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Sessão ANTES de qualquer saída
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// ---- Conexões de BD ----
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
    die("Erro de conexão com o banco.");
}

// ---- Variáveis de sessão (com fallback) ----
$ordem_servico = $_SESSION['ordem_servico'] ?? 0;

$versao        = $_SESSION['versao']        ?? '';
$cliente       = $_SESSION['cliente']       ?? '';
$fornecedor    = $_SESSION['fornecedor']    ?? '';
$endEmpresa    = $_SESSION['END_EMPRESA']   ?? '';

$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id']          ?? 0), 4, "0", STR_PAD_LEFT);

$dataEntrada   = $_SESSION['data_entrada']  ?? null;  // formato esperado: AAAA-MM-DD
$dataPrevista  = $_SESSION['data_prevista'] ?? null;

// ---- Revisão (analise_macrografica) ----
$total_revisoes = 0;
$max_revisao    = 0;
$revisao        = 0;

try {
    $stmt = $dbRelatorios->prepare("
        SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao
        FROM analise_macrografica
        WHERE id = ?
    ");
    $stmt->bind_param("i", $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $total_revisoes = (int)($row['total_revisoes'] ?? 0);
        $max_revisao    = (int)($row['max_revisao']     ?? 0);
        $revisao        = ($total_revisoes <= 1) ? 0 : $max_revisao;
    }
} catch (Throwable $e) {
    // segue com $revisao = 0
}

// ---- Número do relatório ----
$ano          = date("y");
$cod_teste    = 1; // macrográfica
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";

// ---- Buscar último registro para preencher formulário (relatorios.analise_macrografica) ----
$responsavel         = '';
$laudo               = '';
$observacao          = '';
$reagente_quimico    = '';
$image_path          = '';
$conclusao           = '';
$comentarios         = '';
$procediment         = '';
$procediment_label   = ''; // ex: texto descritivo salvo em 'procediment_'
$prioridade1         = '';
$prioridade2         = '';
$prioridade3         = '';
$prioridade1_label   = '';
$prioridade2_label   = '';
$prioridade3_label   = '';

try {
    $stmt = $dbRelatorios->prepare("
        SELECT responsavel, laudo, observacao, reagente_químico AS reagente_quimico,
               image_path, conclusao, comentarios,
               procediment, procediment_ AS procediment_label,
               prioridade1, prioridade2, prioridade3,
               prioridade_1 AS prioridade1_label,
               prioridade_2 AS prioridade2_label,
               prioridade_3 AS prioridade3_label
        FROM analise_macrografica
        WHERE id = ?
        ORDER BY sequencia DESC, revisao DESC
        LIMIT 1
    ");
    $stmt->bind_param("i", $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $responsavel       = $row['responsavel']        ?? '';
        $laudo             = $row['laudo']              ?? '';
        $observacao        = $row['observacao']         ?? '';
        $reagente_quimico  = $row['reagente_quimico']   ?? '';
        $image_path        = $row['image_path']         ?? '';
        $conclusao         = $row['conclusao']          ?? '';
        $comentarios       = $row['comentarios']        ?? '';
        $procediment       = $row['procediment']        ?? '';
        $procediment_label = $row['procediment_label']  ?? '';
        $prioridade1       = $row['prioridade1']        ?? '';
        $prioridade2       = $row['prioridade2']        ?? '';
        $prioridade3       = $row['prioridade3']        ?? '';
        $prioridade1_label = $row['prioridade1_label']  ?? '';
        $prioridade2_label = $row['prioridade2_label']  ?? '';
        $prioridade3_label = $row['prioridade3_label']  ?? '';
    }
} catch (Throwable $e) {
    // mantém valores default
}

// ---- Equipamentos (maquinas.analise_macrografica – último registro) ----
$maquina_de_ensaio_universal = '';
$modelo_maquina_de_ensaio    = '';
$certificado_calib_maquina   = '';
$paquimetro_universal        = '';
$certificado_calib_paq       = '';
$termohigrometro             = '';
$certificado_calib_termo     = '';

try {
    $sqlEq = "
        SELECT
            maquina_de_ensaio_universal,
            modelo_maquina_de_ensaio,
            certificado_de_calibracao_maquina_de_ensaio,
            paquimetro_universal,
            certificado_de_calibracao_paquimetro_universal,
            termohigrometro,
            certificado_de_calibracao_termohigrometro
        FROM analise_macrografica
        ORDER BY CODM DESC
        LIMIT 1
    ";
    $resEq = $dbMaquinas->query($sqlEq);
    if ($resEq && $resEq->num_rows) {
        $eq = $resEq->fetch_assoc();
        $maquina_de_ensaio_universal = $eq['maquina_de_ensaio_universal'] ?? '';
        $modelo_maquina_de_ensaio    = $eq['modelo_maquina_de_ensaio'] ?? '';
        $certificado_calib_maquina   = $eq['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $paquimetro_universal        = $eq['paquimetro_universal'] ?? '';
        $certificado_calib_paq       = $eq['certificado_de_calibracao_paquimetro_universal'] ?? '';
        $termohigrometro             = $eq['termohigrometro'] ?? '';
        $certificado_calib_termo     = $eq['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // mantém vazios
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Gerar PDF com imagem</title>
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
  .bts:hover{background:var(--primary-2)} .bts:active{transform:translateY(1px)}
  .muted{color:var(--muted)} .mb-0{margin-bottom:0}
  .img-prev{max-width:100%;height:auto;border:1px solid var(--border);border-radius:10px}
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
  <form id="pdfForm" method="POST" action="remacrografoedit.php" enctype="multipart/form-data">

    <div class="header-relatorio card">
      <h1 class="mb-0">Análise Macrográfica</h1>
      <div class="responsavel">
        <label for="responsavel">Responsável pelo Relatório</label>
        <select id="responsavel" name="responsavel" required>
          <?php if ($responsavel): ?>
            <option value="<?php echo htmlspecialchars($responsavel); ?>"><?php echo htmlspecialchars($responsavel); ?></option>
          <?php else: ?>
            <option value="">Selecione um responsável</option>
          <?php endif; ?>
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
      <p class="muted">Nome do Fornecedor: <?php echo htmlspecialchars($fornecedor); ?></p>
      <p class="muted">Endereço: <?php echo htmlspecialchars($endEmpresa); ?></p>
      <h3>Número de Relatório: <?php echo htmlspecialchars($num_relatorio); ?></h3>
      <h2>Teste Solicitado</h2>
      <p class="muted">Teste(s)/Análise(s): Análise Macrográfica</p>
    </section>

    <section class="card">
      <h2>Resultados</h2>
      <div class="grid grid-2">
        <div>
          <label>Imagem</label>
          <input type="file" name="imagemNova" accept="image/*">
          <?php if (!empty($image_path)): ?>
            <p class="muted" style="margin:8px 0 4px">Imagem atual:</p>
            <img class="img-prev" src="<?php echo htmlspecialchars($image_path); ?>" alt="Imagem do material">
            <input type="hidden" name="image_atual" value="<?php echo htmlspecialchars($image_path); ?>">
          <?php endif; ?>
        </div>
        <div>
          <label for="laudo">Laudo</label>
          <input type="text" id="laudo" name="laudo" maxlength="196" value="<?php echo htmlspecialchars($laudo); ?>">
        </div>
        <div>
          <label for="observacao">Observação</label>
          <input type="text" id="observacao" name="observacao" maxlength="196" value="<?php echo htmlspecialchars($observacao); ?>">
        </div>
        <div>
          <label for="reagente_quimico">Reagente Químico</label>
          <input type="text" id="reagente_quimico" name="reagente_químico" maxlength="14" value="<?php echo htmlspecialchars($reagente_quimico); ?>">
        </div>
      </div>
    </section>

    <section class="card">
      <h2>Conclusão/Observação</h2>
      <div class="grid grid-2">
        <div>
          <label for="conclusao">Conclusão</label>
          <textarea id="conclusao" name="conclusao" maxlength="196"><?php echo htmlspecialchars($conclusao); ?></textarea>
        </div>
        <div>
          <label for="comentarios">Comentários</label>
          <textarea id="comentarios" name="comentarios" maxlength="196"><?php echo htmlspecialchars($comentarios); ?></textarea>
        </div>
      </div>
    </section>

    <section class="grid grid-2">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr>
              <td>▪ <?php echo htmlspecialchars($maquina_de_ensaio_universal); ?></td>
              <td>Modelo: <?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?></td>
            </tr>
            <tr>
              <td>Certificado de Calibração n°</td>
              <td><?php echo htmlspecialchars($certificado_calib_maquina); ?></td>
            </tr>
            <tr>
              <td>▪ <?php echo htmlspecialchars($paquimetro_universal); ?></td>
              <td></td>
            </tr>
            <tr>
              <td>Certificado de Calibração n°</td>
              <td><?php echo htmlspecialchars($certificado_calib_paq); ?></td>
            </tr>
            <tr>
              <td>▪ <?php echo htmlspecialchars($termohigrometro); ?></td>
              <td></td>
            </tr>
            <tr>
              <td>Certificado de Calibração n°</td>
              <td><?php echo htmlspecialchars($certificado_calib_termo); ?></td>
            </tr>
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
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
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
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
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
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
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
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
          </select>
        </div>
      </div>
    </section>

    <section class="card">
      <div class="tabela-titulo">Datas de Recepção, Conclusão e Responsáveis Técnicos</div>
      <table class="table">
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
      <p class="muted" style="margin-top:12px">
        Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório.
        Formulário n° QS-LAB-002 Rev.: 00<?php echo htmlspecialchars((string)$revisao); ?>
      </p>
    </section>

    <button class="bts" type="submit" name="submit">Cadastrar</button>
  </form>
</main>
</body>
</html>
