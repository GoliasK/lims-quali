<!--
     Em analize: 0   
-->
<?php
require_once '../config.php';

// Inicia a sessão ANTES de qualquer saída
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Ativa exceptions no mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Conexões
    $dbCadastro   = connectToDatabase("cadastro");
    $dbRelatorios = connectToDatabase("relatorio");
    $dbMaterial   = connectToDatabase("material");
    $dbMaquinas   = connectToDatabase("maquinas");
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Erro de conexão com o banco.");
}

// --- Variáveis vindas da sessão (com fallback) ---
$ordem_servico = $_SESSION['ordem_servico'] ?? 0;
$versao        = $_SESSION['versao']        ?? '';
$cliente       = $_SESSION['cliente']       ?? '';
$endEmpresa    = $_SESSION['END_EMPRESA']   ?? '';
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id']          ?? 0), 4, "0", STR_PAD_LEFT);
$dataEntrada   = $_SESSION['data_entrada']  ?? null;
$dataPrevista  = $_SESSION['data_prevista'] ?? null;

// --- Cálculo de revisão ---
$total_revisoes = 0;
$max_revisao    = 0;
$revisao        = 0;

try {
    $stmt = $dbRelatorios->prepare("
        SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao
        FROM analise_metalografica
        WHERE id = ?
    ");
    $stmt->bind_param("i", $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $total_revisoes = (int)$row['total_revisoes'];
        $max_revisao    = $row['max_revisao'] !== null ? (int)$row['max_revisao'] : 0;
        $revisao        = ($total_revisoes <= 1) ? 0 : $max_revisao;
    }
} catch (Throwable $e) {
    // Em produção você pode logar e seguir com $revisao = 0
}

// Aviso opcional (se quiser manter)
if ($max_revisao > 2) {
    $_SESSION['mensagem'] = "Aviso: O número máximo de revisões é menor que 2. <a href='index.html'>Ir para o index</a>";
}

// --- Número do relatório ---
$ano          = date("y");
$cod_teste    = 2;
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";

// --- Equipamentos (busca a versão correta baseada na data do relatório) ---
$maquina_de_ensaio_universal = $modelo_maquina_de_ensaio = $certificado_de_calibracao_maquina_de_ensaio = '';
$paquimetro_universal = $certificado_de_calibracao_paquimetro_universal = '';
$termohigrometro = $certificado_de_calibracao_termohigrometro = '';
$maquina_auxiliar = ''; // Initialize this variable as well

try {
    // A data de entrada do relatório. Usa a data atual como fallback se não estiver na sessão.
    $reportDate = $dataEntrada ?? date('Y-m-d H:i:s');

    // Query para buscar a versão da máquina mais recente, mas anterior ou igual à data do relatório
    $sql = "
        SELECT CODM, versao_maquina,
               maquina_de_ensaio_universal_analise_metalografica,
               modelo_maquina_de_ensaio,
               certificado_de_calibracao_maquina_de_ensaio,
               paquimetro_universal,
               certificado_de_calibracao_paquimetro_universal,
               maquina_auxiliar,
               termohigrometro,
               certificado_de_calibracao_termohigrometro
        FROM analise_metalografica
        WHERE data_modificacao <= ?
        ORDER BY data_modificacao DESC
        LIMIT 1
    ";
    $stmt = $dbMaquinas->prepare($sql);
    $stmt->bind_param("s", $reportDate);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $maquina_de_ensaio_universal               = $row['maquina_de_ensaio_universal_analise_metalografica'] ?? '';
        $modelo_maquina_de_ensaio                  = $row['modelo_maquina_de_ensaio'] ?? '';
        $certificado_de_calibracao_maquina_de_ensaio = $row['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $paquimetro_universal                      = $row['paquimetro_universal'] ?? '';
        $certificado_de_calibracao_paquimetro_universal = $row['certificado_de_calibracao_paquimetro_universal'] ?? '';
        $maquina_auxiliar                          = $row['maquina_auxiliar'] ?? '';
        $termohigrometro                           = $row['termohigrometro'] ?? '';
        $certificado_de_calibracao_termohigrometro = $row['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // Em um ambiente de produção, seria ideal logar este erro.
    // error_log("Erro ao buscar dados da máquina: " . $e->getMessage());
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
</head>
<body class="apresentacao">

<header class="cabecalho">
  <nav class="cabecalho__menu">
    <a class="cabecalho__menu__link" href="/index.html">Home</a>
    <a class="cabecalho__menu__link" href="/cadastro.php">Cadastro</a>
    <a class="cabecalho__menu__link" href="/banco-de-dados.php">Banco de dados</a>
    <a class="cabecalho__menu__link" href="/editar.html">Editar Amostras</a>
    <a class="cabecalho__menu__link" href="/selecionaros.html">Relatórios</a>
  </nav>
</header>

<main class="container">
  <?php if (!empty($_SESSION['mensagem'])): ?>
    <div class="card" style="border-left:4px solid #f59e0b">
      <?php echo $_SESSION['mensagem']; unset($_SESSION['mensagem']); ?>
    </div>
  <?php endif; ?>

  <form id="pdfForm" method="POST" action="../actions/remetalografo.php" enctype="multipart/form-data">
    <div class="header-relatorio card">
      <h1 class="mb-0">Análise Metalográfica</h1>
      <div class="grid grid-2" style="align-items: end; gap: 16px;">
        <div class="responsavel">
          <label for="responsavel">Técnico Responsável</label>
          <select id="responsavel" name="responsavel" required>
            <option value="">Selecione um técnico</option>
            <option value="Jean Carlos dos Santos">Jean Carlos dos Santos</option>
            <option value="Vinícius Augusto do Espírito Santo">Vinícius Augusto do Espírito Santo</option>
          </select>
        </div>
        <div class="responsavel">
          <label for="supervisor">Supervisor</label>
          <select id="supervisor" name="supervisor" required>
            <option value="">Selecione um supervisor</option>
            <option value="Leonardo Martins Tavares">Leonardo Martins Tavares</option>
            <option value="Johnny A. Pereira">Johnny A. Pereira</option>
          </select>
        </div>
      </div>
    </div>

    <section class="card">
      <h2>Informações do Cliente</h2>
      <p class="muted">Versão: <?php echo htmlspecialchars($versao); ?></p>
      <p class="muted">Nome do Cliente: <?php echo htmlspecialchars($cliente); ?></p>
      <div class="input-group">
        <label for="endereco_editavel">Endereço</label>
        <input type="text" id="endereco_editavel" name="endereco_editavel" value="<?php echo htmlspecialchars($endEmpresa); ?>" maxlength="255">
      </div>
      <h3>Número de Relatório: <?php echo htmlspecialchars($num_relatorio); ?></h3>
      <h2>Teste Solicitado</h2>
      <p class="muted">Teste(s)/Análise(s): Análise Metalográfica</p>
    </section>

    <section class="card">
      <h2>Resultados</h2>
      <div class="grid grid-2">
        <div><label>Imagem</label><input type="file" name="image"></div>
        <div><label for="matrix">Matriz</label><input type="text" id="matrix" name="matrix" maxlength="100"></div>
        <div><label for="particularidades">Particularidades</label><input type="text" id="particularidades" name="particularidades" maxlength="92"></div>
        <div><label for="caracteristicas">Características</label><input type="text" id="caracteristicas" name="caracteristicas" maxlength="93"></div>
        <div><label for="observacao">Observação</label><input type="text" id="observacao" name="observacao" maxlength="98"></div>
        <div><label for="reagente_químico">Reagente Químico</label><input type="text" id="reagente_químico" name="reagente_químico" maxlength="14"></div>
      </div>
    </section>

    <section class="card">
      <h2>Conclusão/Observação</h2>
      <div class="grid grid-2">
        <div><label for="conclusao">Conclusão</label><textarea id="conclusao" name="conclusao" maxlength="196"></textarea></div>
        <div><label for="comentarios">Comentários</label><textarea id="comentarios" name="comentarios" maxlength="196"></textarea></div>
      </div>
    </section>

    <section class="grid grid-2">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table">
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
            <option value="">Selecione o procedimento</option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
          </select>
        </div>
        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <option value="">Selecione o procedimento</option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
          </select>
        </div>
        <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2">
            <option value="">Selecione o procedimento</option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
          </select>
        </div>
        <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="prioridade3Input" name="prioridade3">
            <option value="">Selecione o procedimento</option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
          </select>
        </div></tr>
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
            <td><?php echo $dataEntrada ? htmlspecialchars(date('d/m/Y', strtotime($dataEntrada))) : '-'; ?></td>
            <td><?php echo $dataPrevista ? htmlspecialchars(date('d/m/Y', strtotime($dataPrevista))) : '-'; ?></td>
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
