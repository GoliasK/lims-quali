<?php
// arquivo: template_ensaio_dobramento_asme.php
// Versão refatorada: sessão no topo, conexões seguras, UI limpa

// Mostrar erros em ambiente de desenvolvimento (remova em produção)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Iniciar sessão ANTES de qualquer saída
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// ---------- configurações de BD ----------
$host = 'localhost';
$user = 'root';
$pass = '';
$port = 3306;

// Ativa exceptions do mysqli para pegar erros com try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $dbCadastro   = new mysqli($host, $user, $pass, 'cadastro', $port);
    $dbRelatorios = new mysqli($host, $user, $pass, 'relatorios', $port);
    $dbMaterial   = new mysqli($host, $user, $pass, 'material', $port);
    $dbMaquinas   = new mysqli($host, $user, $pass, 'maquinas', $port);
} catch (mysqli_sql_exception $e) {
    // Erro de conexão
    http_response_code(500);
    die("Erro de conexão ao banco. Verifique as configurações.");
}

// ---------- variáveis da sessão (com fallback seguro) ----------
$ordem_servico = isset($_SESSION['ordem_servico']) ? (int) $_SESSION['ordem_servico'] : 0;
$versao        = $_SESSION['versao'] ?? '';
$cliente       = $_SESSION['cliente'] ?? '';
$endEmpresa    = $_SESSION['END_EMPRESA'] ?? '';
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$dataEntrada   = $_SESSION['data_entrada'] ?? null;
$dataPrevista  = $_SESSION['data_prevista'] ?? null;
$material_text = $_SESSION['material'] ?? '-';

// ---------- cálculo de revisões / num_relatorio ----------
$ano = date('y');
$cod_teste = 15; // conforme seu arquivo original

// consultar revisões na tabela ensaio_tracao_solda_asme_ix
$revisao = 0;
try {
    $sql_rev = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao 
                FROM ensaio_tracao_solda_asme_ix WHERE id = ?";
    $stmt = $dbRelatorios->prepare($sql_rev);
    $stmt->bind_param('i', $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $total_revisoes = (int)$row['total_revisoes'];
        $max_revisao = $row['max_revisao'] !== null ? (int)$row['max_revisao'] : 0;
        // lógica original: se < 2 => revisao 0, senão incrementa
        $revisao = ($total_revisoes < 2) ? 0 : ($max_revisao + 1);
    }
} catch (Throwable $e) {
    // em caso de erro, manter revisao = 0 (log opcional)
    $revisao = 0;
}

// mensagem de aviso se necessário
if (!empty($max_revisao) && $max_revisao > 2) {
    $_SESSION['mensagem'] = "Aviso: O número máximo de revisões é menor que 2. <a href='index.html'>Ir para o index</a>";
}

// montar número do relatório
$num_relatorio = sprintf("%s.%s.%s.0%d.R0%d", $ano, $cliente_id, $os, $cod_teste, $revisao);

// ---------- buscar registro mais recente na tabela ensaio_tracao_solda_asme_ix ----------
$maquina_ensaio = $modelo_maquina = $cert_maquina = $paquimetro = $cert_paquimetro = $termohigrom = $cert_termohigrom = '';
try {
    $sql = "SELECT CODM, versao_maquina,
                   maquina_de_ensaio_universal_ensaio_tracao_solda_asme_ix,
                   modelo_maquina_de_ensaio,
                   certificado_de_calibracao_maquina_de_ensaio,
                   paquimetro_universal,
                   certificado_de_calibracao_paquimetro_universal,
                   termohigrometro,
                   certificado_de_calibracao_termohigrometro
            FROM ensaio_tracao_solda_asme_ix
            ORDER BY CODM DESC LIMIT 1";
    $res = $dbMaquinas->query($sql);
    if ($res && $res->num_rows) {
        $r = $res->fetch_assoc();
        $maquina_ensaio = $r['maquina_de_ensaio_universal_ensaio_tracao_solda_asme_ix'] ?? '';
        $modelo_maquina  = $r['modelo_maquina_de_ensaio'] ?? '';
        $cert_maquina    = $r['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $paquimetro      = $r['paquimetro_universal'] ?? '';
        $cert_paquimetro = $r['certificado_de_calibracao_paquimetro_universal'] ?? '';
        $termohigrom     = $r['termohigrometro'] ?? '';
        $cert_termohigrom = $r['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // manter variáveis vazias
}

// edic (seu input hidden)
$edic = 0;

// ----- pronto: agora vem o HTML (apenas UMA saída) -----
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="style.css">
<title>Ensaio de Dobramento - CSA/ASME</title>
<style>
  :root{
    --bg:#d0d1d4;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e5e7eb;
    --primary:#2563eb;--primary-2:#1e40af;--radius:12px;
    --shadow:0 1px 2px rgba(16,24,40,.08),0 2px 10px rgba(16,24,40,.06);
  }
*{box-sizing:border-box}
body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:var(--text);margin:0;padding:0;}
.container{max-width:1100px;margin:22px auto;padding:0 16px;}
.cabecalho{position:sticky;top:0;background:var(--card);border-bottom:1px solid var(--border);z-index:10}
.cabecalho__menu{max-width:1100px;margin:0 auto;padding:10px 16px;display:flex;gap:10px;flex-wrap:wrap}
.cabecalho__menu__link{padding:8px 12px;border-radius:10px;text-decoration:none;color:var(--text);border:1px solid transparent}
.cabecalho__menu__link:hover{background:#f1f5f9;border-color:var(--border)}
.card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:18px;margin-bottom:16px;box-shadow:var(--shadow)}
.header-relatorio{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:8px}
.header-relatorio h1{margin:0;font-size:22px}
.responsavel label{font-size:.9rem;color:var(--muted)}
.muted{color:var(--muted)}
h2{font-size:18px;margin:12px 0}
label{display:block;font-size:.9rem;color:var(--muted);margin-bottom:6px}
input[type=text], input[type=number], select, textarea, input[type=file]{width:100%;padding:10px 12px;border-radius:10px;border:1px solid var(--border);background:#fff;font-size:0.95rem}
textarea{min-height:90px;resize:vertical}
input:focus, select:focus, textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,0.12)}
.grid{display:grid;gap:12px}
.grid-2{grid-template-columns:1fr}
@media(min-width:768px){ .grid-2{grid-template-columns:1fr 1fr} }
.table{width:100%;border-collapse:collapse;font-size:0.95rem;margin-top:8px}
.table thead th{background:#f8fafc;padding:10px;text-align:left;border:1px solid var(--border)}
.table td, .table th{padding:10px;border:1px solid var(--border)}
.table tbody tr:nth-child(even){background:#fbfbfd}
.tabela-titulo{font-weight:600;text-align:center;padding:8px 0;background:#fafafa;border-radius:6px 6px 0 0}
.bts{background:var(--primary);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer;font-weight:600}
.bts:hover{background:var(--primary-2)}
.small{font-size:0.9rem;color:var(--muted)}
.spec-note{font-size:0.95rem;color:var(--muted);margin-top:6px}
</style>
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
  <?php if (!empty($_SESSION['mensagem'])): ?>
    <div class="card" style="border-left:4px solid #f59e0b;margin-bottom:18px">
      <?php echo $_SESSION['mensagem']; unset($_SESSION['mensagem']); ?>
    </div>
  <?php endif; ?>

  <form id="pdfForm" method="POST" action="retrasolasmeix.php" enctype="multipart/form-data">
    <div class="card header-relatorio">
      <h1>Ensaio de Dobramento – Conforme norma CSA W47.1-09 / ASME Seção IX</h1>
      <div class="responsavel">
        <label for="responsavel">Responsável pelo Relatório</label>
        <select id="responsavel" name="responsavel" required>
          <option value="">Selecione um responsável</option>
          <option>Johnny Pereira</option>
          <option>Leonardo Martins</option>
          <option>Jean C. Santos</option>
          <option>Vinicius Santo</option>
          <option>Julia</option>
          <option>Marizete</option>
          <option>Mateus</option>
          <option>Marcus P</option>
        </select>
      </div>
    </div>

    <section class="card">
      <h2>Informações do Cliente</h2>
      <p class="small">Versão: <?php echo htmlspecialchars($versao ?: '-'); ?></p>
      <p class="small">Nome do Cliente: <?php echo htmlspecialchars($cliente ?: '-'); ?></p>
      <p class="small">Endereço: <?php echo htmlspecialchars($endEmpresa ?: '-'); ?></p>
      <h3 class="small">Número de Relatório: <?php echo htmlspecialchars($num_relatorio); ?></h3>

      </section>

    <section class="card">
      <h2>Teste Solicitado</h2>
      <p class="small">Ensaio de Dobramento - Conforme norma CSA W47.1-09 / ASME Seção IX</p>

      <h2>Resultados</h2>
      <p class="small">Material: <?php echo htmlspecialchars($material_text); ?></p>

      <!-- tabela de corpos de prova (CPs) -->
      <div style="overflow:auto">
        <table class="table" role="table" aria-label="Resultados de CPs">
          <thead>
            <tr>
              <th>CP's</th>
              <th>L x E (mm)</th>
              <th>Área (mm²)</th>
              <th>Força Máxima (N)</th>
              <th>Limite de Resistência (MPa)</th>
              <th>Local da Fratura / Tipo</th>
            </tr>
          </thead>
          <tbody>
            <?php for ($i = 1; $i <= 4; $i++): 
              // nomes dinâmicos
              $dlc = "dlc{$i}"; $larg = "largcp{$i}"; $espec = "especp{$i}";
              $area = "area{$i}"; $formax = "formax{$i}"; $limt = "limtresis{$i}"; $local = "localfrat{$i}";
            ?>
            <tr>
              <td>
                TR
                <input type="number" name="<?php echo $dlc; ?>" id="<?php echo $dlc; ?>" step="0.001" min="0" max="9999.99"
                       style="width:90%;margin-top:6px" placeholder="-"
                       oninput="if(this.value !== '') { this.value = Math.min(9999.99, Math.max(0, parseFloat(this.value))); }">
              </td>

              <td>
                <div style="display:flex;gap:6px;align-items:center">
                  <input type="number" name="<?php echo $larg; ?>" id="<?php echo $larg; ?>" step="0.001" min="0" max="9999.99" placeholder="larg" style="width:48%">
                  <span style="font-size:0.95rem;color:var(--muted);">×</span>
                  <input type="number" name="<?php echo $espec; ?>" id="<?php echo $espec; ?>" step="0.001" min="0" max="9999.99" placeholder="esp" style="width:48%">
                </div>
              </td>

              <td>
                <input type="number" name="<?php echo $area; ?>" id="<?php echo $area; ?>" step="0.001" min="0" max="9999.99" placeholder="-" 
                       oninput="if(this.value !== '') { this.value = Math.min(9999.99, Math.max(0, parseFloat(this.value))); }">
              </td>

              <td>
                <input type="number" name="<?php echo $formax; ?>" id="<?php echo $formax; ?>" step="0.001" min="0" max="9999999" placeholder="-" 
                       oninput="if(this.value !== '') { this.value = Math.max(0, parseFloat(this.value)); }">
              </td>

              <td>
                <input type="number" name="<?php echo $limt; ?>" id="<?php echo $limt; ?>" step="0.001" min="0" max="9999.99" placeholder="-" 
                       oninput="if(this.value !== '') { this.value = Math.min(9999.99, Math.max(0, parseFloat(this.value))); }">
              </td>

              <td>
                <input type="text" name="<?php echo $local; ?>" id="<?php echo $local; ?>" maxlength="40" placeholder="Local / Tipo">
              </td>
            </tr>
            <?php endfor; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <div class="grid grid-2">
        <div>
          <label for="conclusao">Conclusão</label>
          <input type="text" id="conclusao" name="conclusao" maxlength="196" value="">
        </div>
        <div>
          <label for="comentarios">Comentários</label>
          <input type="text" id="comentarios" name="comentarios" maxlength="196" value="">
        </div>
      </div>
    </section>

    <section class="grid grid-2" style="margin-bottom:10px">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table" aria-describedby="equipamento-info">
          <tbody>
            <tr><td>▪ <?php echo htmlspecialchars($maquina_ensaio ?: '-'); ?></td><td>Modelo: <?php echo htmlspecialchars($modelo_maquina ?: '-'); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($cert_maquina ?: '-'); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($paquimetro ?: '-'); ?></td><td></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($cert_paquimetro ?: '-'); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($termohigrom ?: '-'); ?></td><td></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($cert_termohigrom ?: '-'); ?></td></tr>
          </tbody>
        </table>
      </div>

      <div class="card">
        <div class="tabela-titulo">Condições Ambientais dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>Temperatura de realização do ensaio/análise</td><td>22°C</td></tr>
            <tr><td>Condições Ambientais</td><td>-</td></tr>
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
            <option value="1">QW-152 / QW-153 (ASME IX)</option>
            <option value="2">Preparação conforme QW-462.1(a)</option>
            <option value="3">Procedimento interno IT 001</option>
            <option value="4">Confecção pelo cliente</option>
          </select>
        </div>
        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1"><option value="">Selecione</option>
           <option value="">Selecione o procedimento</option>
            <option value="1">QW-152 / QW-153 (ASME IX)</option>
            <option value="2">Preparação conforme QW-462.1(a)</option>
            <option value="3">Procedimento interno IT 001</option>
            <option value="4">Confecção pelo cliente</option>
             </select>
        </div>
                <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="procedimentInput" name="prioridade2" >
                            <option value="">Selecione o procedimento</option>
            <option value="1">QW-152 / QW-153 (ASME IX)</option>
            <option value="2">Preparação conforme QW-462.1(a)</option>
            <option value="3">Procedimento interno IT 001</option>
            <option value="4">Confecção pelo cliente</option>
                        </select>
        </div>
         <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="procedimentInput" name="prioridade3" >
                       <option value="">Selecione o procedimento</option>
            <option value="1">QW-152 / QW-153 (ASME IX)</option>
            <option value="2">Preparação conforme QW-462.1(a)</option>
            <option value="3">Procedimento interno IT 001</option>
            <option value="4">Confecção pelo cliente</option>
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
            <td>Leonardo Martins T.<br><span class="small">Técnico de Laboratório</span></td>
            <td>Johnny A. Pereira<br><span class="small">Técnico Responsável</span><br>CREA SP 5063009411</td>
          </tr>
        </tbody>
      </table>

      <p class="small" style="margin-top:12px">
        Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório.
        Formulário n° QS-LAB-002 Rev.: 00<?php echo htmlspecialchars((string)$revisao); ?>
      </p>
    </section>

    <input type="hidden" name="edic" value="<?php echo htmlspecialchars((string)$edic); ?>">
    <button class="bts" type="submit" name="submit">Cadastrar</button>
  </form>
</main>
</body>
</html>
