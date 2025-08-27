<?php
// --- TOPO ABSOLUTO DO ARQUIVO ---
// Mostrar erros em dev (remova em produção)
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Inicia a sessão ANTES de qualquer saída
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Config de DB
$servername = "localhost";
$username   = "root";
$password   = "";
$port       = 3306;

// Ativa exceptions no mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // Conexões
    $dbCadastro   = new mysqli($servername, $username, $password, "cadastro",   $port);
    $dbRelatorios = new mysqli($servername, $username, $password, "relatorios", $port);
    $dbMaterial   = new mysqli($servername, $username, $password, "material",   $port);
    $dbMaquinas   = new mysqli($servername, $username, $password, "maquinas",   $port);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Erro de conexão com o banco.");
}

// --- Variáveis vindas da sessão (com fallback) ---
$ordem_servico = (int)($_SESSION['ordem_servico'] ?? 0);
$versao        = $_SESSION['versao']        ?? '';
$cliente       = $_SESSION['cliente']       ?? '';
$endEmpresa    = $_SESSION['END_EMPRESA']   ?? '';
$material      = $_SESSION['material']      ?? '';
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id']          ?? 0), 4, "0", STR_PAD_LEFT);
$dataEntrada   = $_SESSION['data_entrada']  ?? null;
$dataPrevista  = $_SESSION['data_prevista'] ?? null;

// --- Cálculo de revisão (mesma lógica do arquivo anterior) ---
$total_revisoes = 0;
$max_revisao    = 0;
$revisao        = 0;

try {
    $stmt = $dbRelatorios->prepare("
        SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao
        FROM ensaio_dobramento_lateral_ASME
        WHERE id = ?
    ");
    $stmt->bind_param("i", $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $total_revisoes = (int)$row['total_revisoes'];
        $max_revisao    = $row['max_revisao'] !== null ? (int)$row['max_revisao'] : 0;
        // Define revisão igual ao outro template
        $revisao        = ($total_revisoes <= 1) ? 0 : $max_revisao;
    }
} catch (Throwable $e) {
    // Em produção: logar e seguir com $revisao = 0
}

// Aviso opcional
if ($max_revisao > 2) {
    $_SESSION['mensagem'] = "Aviso: O número máximo de revisões é menor que 2. <a href='index.html'>Ir para o index</a>";
}

// --- Número do relatório ---
$ano          = date("y");
$cod_teste    = 8;
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";

// --- Equipamentos (último registro da tabela de máquinas para este ensaio) ---
$maquina_de_ensaio_universal = $modelo_maquina_de_ensaio = $certificado_de_calibracao_maquina_de_ensaio = '';
$paquimetro_universal = $certificado_de_calibracao_paquimetro_universal = '';
$termohigrometro = $certificado_de_calibracao_termohigrometro = '';

try {
    $sql = "
        SELECT
            CODM,
            versao_maquina,
            maquina_de_ensaio_universal_ensaio_dobramento_lateral_ASME,
            modelo_maquina_de_ensaio,
            certificado_de_calibracao_maquina_de_ensaio,
            paquimetro_universal,
            certificado_de_calibracao_paquimetro_universal,
            termohigrometro,
            certificado_de_calibracao_termohigrometro
        FROM ensaio_dobramento_lateral_asme
        ORDER BY CODM DESC
        LIMIT 1
    ";
    $result = $dbMaquinas->query($sql);
    if ($result && $result->num_rows) {
        $row = $result->fetch_assoc();
        $maquina_de_ensaio_universal               = $row['maquina_de_ensaio_universal_ensaio_dobramento_lateral_ASME'] ?? '';
        $modelo_maquina_de_ensaio                  = $row['modelo_maquina_de_ensaio'] ?? '';
        $certificado_de_calibracao_maquina_de_ensaio = $row['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $paquimetro_universal                      = $row['paquimetro_universal'] ?? '';
        $certificado_de_calibracao_paquimetro_universal = $row['certificado_de_calibracao_paquimetro_universal'] ?? '';
        $termohigrometro                           = $row['termohigrometro'] ?? '';
        $certificado_de_calibracao_termohigrometro = $row['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // silencioso
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Ensaio de Dobramento — ASME IX</title>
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
  input[type=number]{text-align:center}
  textarea{min-height:90px;resize:vertical}
  input:focus,select:focus,textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.18)}
  .grid{display:grid;gap:12px}.grid-2{grid-template-columns:1fr}@media(min-width:768px){.grid-2{grid-template-columns:1fr 1fr}}
  .table{width:100%;border-collapse:separate;border-spacing:0;font-size:.95rem}
  .table thead th{background:#f8fafc;font-weight:600;text-align:left;padding:12px;border-top:1px solid var(--border);border-left:1px solid var(--border);border-right:1px solid var(--border)}
  .table tbody td,.table tbody th{padding:12px;border-left:1px solid var(--border);border-right:1px solid var(--border);vertical-align:top}
  .table tbody tr+tr td,.table tbody tr+tr th{border-top:1px solid var(--border)}
  .table thead tr:first-child th:first-child{border-top-left-radius:10px}
  .table thead tr:first-child th:last-child{border-top-right-radius:10px}
  .table tbody tr:last-child td:first-child,.table tbody tr:last-child th:first-child{border-bottom-left-radius:10px;border-bottom:1px solid var(--border)}
  .table tbody tr:last-child td:last-child,.table tbody tr:last-child th:last-child{border-bottom-right-radius:10px;border-bottom:1px solid var(--border)}
  .tabela-titulo{text-align:center;font-weight:600;padding:8px 0}
  .bts{background:var(--primary);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer;font-weight:600;transition:transform .05s ease,background .2s ease}
  .bts:hover{background:var(--primary-2)} .bts:active{transform:translateY(1px)}
  .muted{color:var(--muted)} .mb-0{margin-bottom:0}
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
  <?php if (!empty($_SESSION['mensagem'])): ?>
    <div class="card" style="border-left:4px solid #f59e0b">
      <?php echo $_SESSION['mensagem']; unset($_SESSION['mensagem']); ?>
    </div>
  <?php endif; ?>

  <form id="pdfForm" method="POST" action="redobralatasme.php" enctype="multipart/form-data">
    <div class="header-relatorio card">
      <h1 class="mb-0">Ensaio de Dobramento — ASME IX</h1>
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
      <p class="muted">Versão: <?php echo htmlspecialchars($versao); ?></p>
      <p class="muted">Nome do Cliente: <?php echo htmlspecialchars($cliente); ?></p>
      <p class="muted">Endereço: <?php echo htmlspecialchars($endEmpresa); ?></p>
      <?php if ($material !== ''): ?>
        <p class="muted">Material: <?php echo htmlspecialchars($material); ?></p>
      <?php endif; ?>
      <div class="grid grid-2">
        <div>
          <label for="metal_solda">Metal de Solda</label>
          <input type="text" id="metal_solda" name="metal_solda" maxlength="196" required>
          <p class="muted" style="margin:6px 0 0">Especificação: SFA-5.18/SFA-5.18M — Classificação: ER70S-6</p>
        </div>
      </div>
      <h3>Número de Relatório: <?php echo htmlspecialchars($num_relatorio); ?></h3>
      <h2>Teste Solicitado</h2>
      <p class="muted">Teste(s)/Análise(s): Ensaio de Dobramento — Conforme norma ASME IX</p>
    </section>

    <section class="card">
      <h2>Resultados</h2>
      <table class="table">
        <thead>
          <tr>
            <th style="width:160px">CP’s</th>
            <th>Tipo de Dobramento</th>
            <th>Identificação e dimensões das descontinuidades</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <th>DL
              <input type="number" id="dlc1" name="dlc1" step="0.001" max="9999.99"
                     oninput="if(this.value>9999.99)this.value=9999.99;if(this.value<0)this.value='';">
            </th>
            <td><input type="text" id="tipo_dobramento1" name="tipo_dobramento1" maxlength="20"></td>
            <td><input type="text" id="identificacao1" name="identificação1" maxlength="30"></td>
          </tr>
          <tr>
            <th>DL
              <input type="number" id="dlc2" name="dlc2" step="0.001" max="9999.99"
                     oninput="if(this.value>9999.99)this.value=9999.99;if(this.value<0)this.value='';">
            </th>
            <td><input type="text" id="tipo_dobramento2" name="tipo_dobramento2" maxlength="20"></td>
            <td><input type="text" id="identificacao2" name="identificação2" maxlength="30"></td>
          </tr>
          <tr>
            <th>DL
              <input type="number" id="dlc3" name="dlc3" step="0.001" max="9999.99"
                     oninput="if(this.value>9999.99)this.value=9999.99;if(this.value<0)this.value='';">
            </th>
            <td><input type="text" id="tipo_dobramento3" name="tipo_dobramento3" maxlength="20"></td>
            <td><input type="text" id="identificacao3" name="identificação3" maxlength="30"></td>
          </tr>
          <tr>
            <th>DL
              <input type="number" id="dlc4" name="dlc4" step="0.001" max="9999.99"
                     oninput="if(this.value>9999.99)this.value=9999.99;if(this.value<0)this.value='';">
            </th>
            <td><input type="text" id="tipo_dobramento4" name="tipo_dobramento4" maxlength="20"></td>
            <td><input type="text" id="identificacao4" name="identificação4" maxlength="30"></td>
          </tr>
        </tbody>
      </table>

      <div class="grid grid-2">
        <div>
          <label for="nota">Nota (a)</label>
          <input type="text" id="nota" name="nota" maxlength="196">
        </div>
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
            <option value="1">Preparação das amostras conforme ASME Seção IX Edição 2021 QW-462.2.</option>
            <option value="2">Realização dos ensaios conforme ASME Seção IX Edição 2021 - QW-161.2; QW-161.3; QW-162 e QW-163.</option>
            <option value="3">Procedimento interno IT 007.</option>
            <option value="4">4</option><option value="5">5</option>
          </select>
        </div>
        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <option value="">Selecione o procedimento</option>
            <option value="1">Preparação das amostras conforme ASME Seção IX Edição 2021 QW-462.2.</option>
            <option value="2">Realização dos ensaios conforme ASME Seção IX Edição 2021 - QW-161.2; QW-161.3; QW-162 e QW-163.</option>
            <option value="3">Procedimento interno IT 007.</option>
            <option value="4">4</option><option value="5">5</option>
          </select>
        </div>
        <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2">
            <option value="">Selecione o procedimento</option>
            <option value="1">Preparação das amostras conforme ASME Seção IX Edição 2021 QW-462.2.</option>
            <option value="2">Realização dos ensaios conforme ASME Seção IX Edição 2021 - QW-161.2; QW-161.3; QW-162 e QW-163.</option>
            <option value="3">Procedimento interno IT 007.</option>
            <option value="4">4</option><option value="5">5</option>
          </select>
        </div>
        <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="prioridade3Input" name="prioridade3">
            <option value="">Selecione o procedimento</option>
            <option value="1">Preparação das amostras conforme ASME Seção IX Edição 2021 QW-462.2.</option>
            <option value="2">Realização dos ensaios conforme ASME Seção IX Edição 2021 - QW-161.2; QW-161.3; QW-162 e QW-163.</option>
            <option value="3">Procedimento interno IT 007.</option>
            <option value="4">4</option><option value="5">5</option>
          </select>
        </div>
        <div>
          <label for="prioridade4Input">Prioridade 4</label>
          <select id="prioridade4Input" name="prioridade4">
            <option value="">Selecione o procedimento</option>
            <option value="1">Preparação das amostras conforme ASME Seção IX Edição 2021 QW-462.2.</option>
            <option value="2">Realização dos ensaios conforme ASME Seção IX Edição 2021 - QW-161.2; QW-161.3; QW-162 e QW-163.</option>
            <option value="3">Procedimento interno IT 007.</option>
            <option value="4">4</option><option value="5">5</option>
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
