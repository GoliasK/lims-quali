<?php
// templat_macrografica.php
// Desenvolvido para substituir seu template de Análise Macrográfica
// -------------------- TOPO DO ARQUIVO (sem saída antes daqui) --------------------

ini_set('display_errors', '1'); // REMOVA em produção
error_reporting(E_ALL);

// start session before any HTML
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// DB config
$servername = "localhost";
$username   = "root";
$password   = "";
$port       = 3306;

// ativa exceptions do mysqli (útil em desenvolvimento)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Conexões (separadas por responsabilidade)
try {
    $dbCadastro   = new mysqli($servername, $username, $password, "cadastro", $port);
    $dbRelatorios = new mysqli($servername, $username, $password, "relatorios", $port);
    $dbMaquinas   = new mysqli($servername, $username, $password, "maquinas", $port);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Erro de conexão com o banco de dados. (verifique configs)");
}

// --- Sessão (com fallback) ---
$ordem_servico = (int) ($_SESSION['ordem_servico'] ?? 0);
$versao        = $_SESSION['versao'] ?? '';
$cliente       = $_SESSION['cliente'] ?? '';
$fornecedor    = $_SESSION['fornecedor'] ?? '';
$endEmpresa    = $_SESSION['END_EMPRESA'] ?? '';
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$dataEntrada   = $_SESSION['data_entrada'] ?? null;
$dataPrevista  = $_SESSION['data_prevista'] ?? null;

// --- Calcular revisão (safe) ---
$revisao = 0;
try {
    $stmt = $dbRelatorios->prepare("SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao FROM analise_macrografica WHERE id = ?");
    $stmt->bind_param("i", $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $total_revisoes = (int) ($row['total_revisoes'] ?? 0);
        $max_revisao    = isset($row['max_revisao']) ? (int)$row['max_revisao'] : 0;
        $revisao        = ($total_revisoes <= 1) ? 0 : $max_revisao;
    }
} catch (Throwable $e) {
    // fallback $revisao = 0
    $revisao = 0;
}

// montar número do relatório (preserva formatação)
$ano = date("y");
$cod_teste = '01'; // string pra manter 01
$num_relatorio = "{$ano}.{$cliente_id}.{$os}.0{$cod_teste}.R0{$revisao}";

// --- Buscar último registro de analise_macrografica (último CODM) ---
$maquina_de_ensaio_universal = $modelo_maquina_de_ensaio = $certificado_de_calibracao_maquina_de_ensaio = '';
$paquimetro_universal = $certificado_de_calibracao_paquimetro_universal = '';
$maquina_auxiliar = $termohigrometro = $certificado_de_calibracao_termohigrometro = '';

try {
    $sql = "SELECT
                CODM,
                versao_maquina,
                maquina_de_ensaio_universal,
                modelo_maquina_de_ensaio,
                certificado_de_calibracao_maquina_de_ensaio,
                paquimetro_universal,
                certificado_de_calibracao_paquimetro_universal,
                maquina_auxiliar,
                termohigrometro,
                certificado_de_calibracao_termohigrometro
            FROM analise_macrografica
            ORDER BY CODM DESC
            LIMIT 1";
    $res = $dbMaquinas->query($sql);
    if ($res && $res->num_rows) {
        $row = $res->fetch_assoc();
        $codm = $row['CODM'] ?? '';
        $versao_maquina = $row['versao_maquina'] ?? '';
        $maquina_de_ensaio_universal = $row['maquina_de_ensaio_universal'] ?? '';
        $modelo_maquina_de_ensaio = $row['modelo_maquina_de_ensaio'] ?? '';
        $certificado_de_calibracao_maquina_de_ensaio = $row['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $paquimetro_universal = $row['paquimetro_universal'] ?? '';
        $certificado_de_calibracao_paquimetro_universal = $row['certificado_de_calibracao_paquimetro_universal'] ?? '';
        $maquina_auxiliar = $row['maquina_auxiliar'] ?? '';
        $termohigrometro = $row['termohigrometro'] ?? '';
        $certificado_de_calibracao_termohigrometro = $row['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // deja vu: continuar com strings vazias
}

// opcional: exibir mensagem de sessão (se houver)
$flash_msg = $_SESSION['mensagem'] ?? null;
if ($flash_msg) {
    unset($_SESSION['mensagem']);
}

// -------------------- FIM DO PHP PROCESSAMENTO; A PARTIR DAQUI VEM O HTML --------------------
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Análise Macrográfica — Template</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="style.css">
<!-- Estilização embutida (pode mover pra style.css) -->
<style>
  :root{
    --bg:#d0d1d4;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e5e7eb;
    --primary:#2563eb;--primary-2:#1e40af;--radius:12px;
    --shadow:0 1px 2px rgba(16,24,40,.08),0 2px 10px rgba(16,24,40,.06);
  }
*{box-sizing:border-box}html{scroll-behavior:smooth}body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:var(--text);margin:0;line-height:1.35}
.cabecalho{position:sticky;top:0;z-index:10;background:var(--card);border-bottom:1px solid var(--border)}
.cabecalho__menu{max-width:1100px;margin:0 auto;padding:10px 16px;display:flex;gap:10px;flex-wrap:wrap}
.cabecalho__menu__link{padding:8px 12px;border-radius:10px;text-decoration:none;color:var(--text);border:1px solid transparent}
.cabecalho__menu__link:hover{background:#f1f5f9;border-color:var(--border)}
.container{max-width:1100px;margin:24px auto;padding:0 16px}
.card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:18px;margin-bottom:16px}
.header-relatorio{display:flex;justify-content:space-between;align-items:center;gap:16px;border:none;padding:0;margin-bottom:8px}
.header-relatorio h1{margin:0;font-size:24px}
.responsavel label{font-size:.9rem;color:var(--muted)}
h1,h2,h3{margin:8px 0 12px}h2{font-size:18px}h3{font-size:16px;color:var(--muted)}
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
.small-muted{font-size:.9rem;color:var(--muted)}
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

  <?php if (!empty($flash_msg)): ?>
    <div class="card" style="border-left:4px solid #f59e0b;">
      <?php echo $flash_msg; ?>
    </div>
  <?php endif; ?>

  <form method="POST" action="remacrografo.php" enctype="multipart/form-data">
    <div class="header-relatorio card">
      <h1 class="mb-0">Análise Macrográfica</h1>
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
      <p class="small-muted">Versão: <?php echo htmlspecialchars($versao); ?></p>
      <p class="small-muted">Nome do Cliente: <?php echo htmlspecialchars($cliente); ?></p>
      <p class="small-muted">Nome do Fornecedor: <?php echo htmlspecialchars($fornecedor); ?></p>
      <p class="small-muted">Endereço: <?php echo htmlspecialchars($endEmpresa); ?></p>
      <h3>Número de Relatório: <?php echo htmlspecialchars($num_relatorio); ?></h3>
      <h2>Teste Solicitado</h2>
      <p class="small-muted">Teste(s)/Análise(s) Solicitado(a): Análise Macrográfica</p>
    </section>

    <section class="card">
      <h2>Resultados</h2>

      <div class="grid grid-2">
        <div>
          <label>Imagem</label>
          <input type="file" name="image">
        </div>

        <div>
          <label for="laudo">Laudo</label>
          <input type="text" id="laudo" name="laudo" maxlength="196" value="">
        </div>

        <div>
          <label for="observacao">Observação</label>
          <input type="text" id="observacao" name="observacao" maxlength="196" value="">
        </div>

        <div>
          <label for="reagente">Reagente Químico</label>
          <input type="text" id="reagente" name="reagente_químico" maxlength="64" value="">
        </div>
      </div>
    </section>

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <div class="grid grid-2">
        <div>
          <label for="conclusao">Conclusão</label>
          <textarea id="conclusao" name="conclusao" maxlength="196"></textarea>
        </div>
        <div>
          <label for="comentarios">Comentários</label>
          <textarea id="comentarios" name="comentarios" maxlength="196"></textarea>
        </div>
      </div>
    </section>

    <section class="grid grid-2">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table" role="table" aria-label="equipamentos">
          <tbody>
            <tr><td>▪ <?php echo htmlspecialchars($maquina_de_ensaio_universal); ?></td><td>Modelo: <?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($certificado_de_calibracao_maquina_de_ensaio); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($paquimetro_universal); ?></td><td></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($certificado_de_calibracao_paquimetro_universal); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($termohigrometro); ?></td><td></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($certificado_de_calibracao_termohigrometro); ?></td></tr>
          </tbody>
        </table>
      </div>

      <div class="card">
        <div class="tabela-titulo">Condições Ambientais dos Ensaios</div>
        <table class="table" role="table" aria-label="condicoes">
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
            <option value="">Selecione o procedimento</option>
            <option value="1">Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.</option>
            <option value="2">ASTM E 3 e ASTM E 112.</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
          </select>
        </div>

        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <option value="">Selecione</option>
            <option value="1">Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.</option>
            <option value="2">ASTM E 3 e ASTM E 112.</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
          </select>
        </div>

        <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2">
            <option value="">Selecione</option>
           <option value="1">Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.</option>
            <option value="2">ASTM E 3 e ASTM E 112.</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
          </select>
        </div>

        <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="prioridade3Input" name="prioridade3">
            <option value="">Selecione</option>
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
      <table class="table" role="table" aria-label="datas">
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
            <td>Leonardo Martins T.<br><span class="small-muted">Técnico de Laboratório</span></td>
            <td>Johnny A. Pereira<br><span class="small-muted">Técnico Responsável</span><br>CREA SP 5063009411</td>
          </tr>
        </tbody>
      </table>

      <p class="small-muted" style="margin-top:12px">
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
