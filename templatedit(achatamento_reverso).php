<?php
// arquivo: ensaio_achatamento_reverso.php
// Coloque este bloco PHP no topo do arquivo — antes de qualquer saída

// Exibir erros em ambiente de desenvolvimento (remova em produção)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Inicia sessão ANTES de qualquer saída
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Configurações do banco
$servername = "localhost";
$username   = "root";
$password   = "";
$port       = 3306;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Conexões (cada DB em uma variável, para não sobrescrever)
try {
    $dbCadastro   = new mysqli($servername, $username, $password, "cadastro",   $port);
    $dbRelatorios = new mysqli($servername, $username, $password, "relatorios", $port);
    $dbMaquinas   = new mysqli($servername, $username, $password, "maquinas",   $port);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Erro ao conectar com o banco de dados (verifique configurações).");
}

// --- Ler valores da sessão com fallback (evita warnings) ---
$ordem_servico = (int)($_SESSION['ordem_servico'] ?? 0);
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$versao        = $_SESSION['versao'] ?? '';
$cliente       = $_SESSION['cliente'] ?? '';
$fornecedor    = $_SESSION['fornecedor'] ?? '';
$end_empresa   = $_SESSION['END_EMPRESA'] ?? '';
$data_entrada  = $_SESSION['data_entrada'] ?? null;
$data_prevista = $_SESSION['data_prevista'] ?? null;

// --- Processamento de upload (SE o formulário postar para esta mesma página) ---
// (se seu formulário enviar para outro arquivo, esse bloco pode ser removido)
$upload_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['image']['name'])) {
    $file = $_FILES['image'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        // Limites/validações
        $maxSize = 5 * 1024 * 1024; // 5 MB
        if ($file['size'] > $maxSize) {
            $upload_message = "Arquivo muito grande (máx 5MB).";
        } else {
            // checar MIME com finfo
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
            if (!isset($allowed[$mime])) {
                $upload_message = "Tipo de arquivo não permitido. (png/jpg/gif apenas)";
            } else {
                // criar pasta uploads caso não exista
                $uploadsDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads';
                if (!is_dir($uploadsDir)) {
                    mkdir($uploadsDir, 0755, true);
                }
                // gerar nome único e seguro
                $ext = $allowed[$mime];
                $safeName = preg_replace('/[^a-zA-Z0-9-_\.]/', '', pathinfo($file['name'], PATHINFO_FILENAME));
                $finalName = time() . '_' . bin2hex(random_bytes(4)) . '_' . substr($safeName, 0, 30) . '.' . $ext;
                $targetPath = $uploadsDir . DIRECTORY_SEPARATOR . $finalName;
                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    // caminho relativo para uso na tag <img>
                    $image_rel_path = 'uploads/' . $finalName;

                    // atualizar DB (prepared statement)
                    try {
                        $stmtUpd = $dbRelatorios->prepare("UPDATE ensaio_achatamento_reverso SET image_path = ? WHERE id = ?");
                        $stmtUpd->bind_param('si', $image_rel_path, $ordem_servico);
                        $stmtUpd->execute();
                        $upload_message = "Upload realizado com sucesso.";
                        // atualizar variável para exibição abaixo
                        $image_path = $image_rel_path;
                    } catch (Throwable $e) {
                        $upload_message = "Upload salvo, mas erro ao atualizar o banco: " . $e->getMessage();
                    }
                } else {
                    $upload_message = "Falha ao mover o arquivo para o diretório final.";
                }
            }
        }
    } else {
        $upload_message = "Erro no upload (código: {$file['error']}).";
    }
}

// --- Buscar última revisão/registro do ensaio_achatamento_reverso para esta ordem ---
$revisao = 1;
$responsavel = $ensaio_achatamento_reverso = $num_relatorio = '';
$conclusao = $comentarios = $procediment_ = '';
$prioridade_1 = $prioridade_2 = $prioridade_3 = $prioridade_4 = '';
$prioridade1 = $prioridade2 = $prioridade3 = $prioridade4 = '';
$endereco = $observacao = $image_path = '';

try {
    $sql_revisao = "SELECT revisao AS max_revisao, sequencia, responsavel, ensaio_achatamento_reverso, num_relatorio, image_path,
                           conclusao, comentarios, procediment, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4,
                           prioridade1, prioridade2, prioridade3, prioridade4, endereco, observacao
                    FROM ensaio_achatamento_reverso
                    WHERE id = ?
                    ORDER BY sequencia DESC, revisao DESC
                    LIMIT 1";
    $stmt = $dbRelatorios->prepare($sql_revisao);
    $stmt->bind_param('i', $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $max_revisao = isset($row['max_revisao']) ? (int)$row['max_revisao'] : 0;
        $revisao = $max_revisao + 1; // próxima revisão
        $responsavel = $row['responsavel'] ?? '';
        $ensaio_achatamento_reverso = $row['ensaio_achatamento_reverso'] ?? '';
        $num_relatorio = $row['num_relatorio'] ?? '';
        $conclusao = $row['conclusao'] ?? '';
        $image_path = $row['image_path'] ?? $image_path; // preferência pelo DB
        $comentarios = $row['comentarios'] ?? '';
        $procediment_ = $row['procediment_'] ?? '';
        $prioridade_1 = $row['prioridade_1'] ?? '';
        $prioridade_2 = $row['prioridade_2'] ?? '';
        $prioridade_3 = $row['prioridade_3'] ?? '';
        $prioridade_4 = $row['prioridade_4'] ?? '';
        $procediment  = $row['procediment'] ?? '';
        $prioridade1   = $row['prioridade1'] ?? '';
        $prioridade2   = $row['prioridade2'] ?? '';
        $prioridade3   = $row['prioridade3'] ?? '';
        $prioridade4   = $row['prioridade4'] ?? '';
        $endereco      = $row['endereco'] ?? '';
        $observacao    = $row['observacao'] ?? '';
    }
} catch (Throwable $e) {
    // se falhar, mantemos valores vazios e seguimos
}

// --- Buscar dados das máquinas (último registro) ---
$codm = $versao_maquina = $maquina_de_ensaio = $modelo_maquina_de_ensaio = '';
$certificado_maquina = $paquimetro_universal = $certificado_paquimetro = '';
$termohigrometro = $certificado_termohigrometro = '';

try {
    $sqlMachines = "SELECT CODM, versao_maquina,
                          maquina_de_ensaio_universal_ensaio_achatamento_reverso,
                          modelo_maquina_de_ensaio, certificado_de_calibracao_maquina_de_ensaio,
                          paquimetro_universal, certificado_de_calibracao_paquimetro_universal,
                          termohigrometro, certificado_de_calibracao_termohigrometro
                   FROM ensaio_achatamento_reverso
                   ORDER BY CODM DESC
                   LIMIT 1";
    $resM = $dbMaquinas->query($sqlMachines);
    if ($resM && $resM->num_rows > 0) {
        $mrow = $resM->fetch_assoc();
        $codm = $mrow['CODM'] ?? '';
        $versao_maquina = $mrow['versao_maquina'] ?? '';
        $maquina_de_ensaio = $mrow['maquina_de_ensaio_universal_ensaio_achatamento_reverso'] ?? '';
        $modelo_maquina_de_ensaio = $mrow['modelo_maquina_de_ensaio'] ?? '';
        $certificado_maquina = $mrow['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $paquimetro_universal = $mrow['paquimetro_universal'] ?? '';
        $certificado_paquimetro = $mrow['certificado_de_calibracao_paquimetro_universal'] ?? '';
        $termohigrometro = $mrow['termohigrometro'] ?? '';
        $certificado_termohigrometro = $mrow['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // silencioso
}

// --- Número do relatório (fallback se não veio do DB) ---
if (empty($num_relatorio)) {
    $ano = date("y");
    $cod_teste = 6;
    $num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";
}

// Close optional: we can keep DBs open until end of script
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Ensaio de Achatamento Reverso</title>
<link rel="stylesheet" href="style.css">
<style>
/* --- CSS no mesmo estilo moderno que combinamos anteriormente --- */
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
.bts:hover{background:var(--primary-2)} .bts:active{transform:translateY(1px)}
.muted{color:var(--muted)} .mb-0{margin-bottom:0}
.material-image{max-width:280px; display:block; margin-top:8px; border-radius:8px; border:1px solid var(--border)}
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

  <?php if (!empty($upload_message)): ?>
    <div class="card" style="border-left:4px solid #60a5fa; margin-bottom:12px;">
      <?php echo htmlspecialchars($upload_message); ?>
    </div>
  <?php endif; ?>

  <form id="pdfForm" action="reotnemahcaedit.php" method="post" enctype="multipart/form-data">
    <div class="header-relatorio card">
      <h1 class="mb-0">Ensaio de Achatamento Reverso</h1>
      <div class="responsavel">
        <label for="responsavel">Responsável pelo Relatório</label>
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
      <p class="muted">Versão: <?php echo htmlspecialchars($versao); ?></p>
      <p class="muted">Nome do Cliente: <?php echo htmlspecialchars($cliente); ?></p>
      <p class="muted">Nome do Fornecedor: <?php echo htmlspecialchars($fornecedor); ?></p>
      <p class="muted">Endereço: <?php echo htmlspecialchars($end_empresa); ?></p>
      <h3>Número de Relatório: <?php echo htmlspecialchars($num_relatorio); ?></h3>
      <h2>Teste Solicitado</h2>
      <p class="muted">Ensaio de Achatamento Reverso</p>
    </section>

    <section class="card">
      <h2>Resultados / Imagem</h2>
      <div class="grid grid-2">
        <div>
          <label for="image">Enviar nova imagem</label>
          <input type="file" id="image" name="image" accept="image/*">
        </div>
        <div>
          <label>Imagem usada atualmente</label>
          <?php if (!empty($image_path)): ?>
            <img class="material-image" src="<?php echo htmlspecialchars($image_path); ?>" alt="Imagem do material">
          <?php else: ?>
            <div class="muted">Nenhuma imagem disponível</div>
          <?php endif; ?>
          <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($image_path); ?>">
        </div>
      </div>
    </section>

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <label for="conclusao">Conclusão</label>
      <input type="text" id="conclusao" name="conclusao" maxlength="196" value="<?php echo htmlspecialchars($conclusao); ?>">
      <label for="comentarios">Comentários</label>
      <input type="text" id="comentarios" name="comentarios" maxlength="196" value="<?php echo htmlspecialchars($comentarios); ?>">
    </section>

    <section class="grid grid-2">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>▪ <?php echo htmlspecialchars($maquina_de_ensaio); ?></td><td>Modelo: <?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($certificado_maquina); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($paquimetro_universal); ?></td><td><?php echo htmlspecialchars($certificado_paquimetro); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($termohigrometro); ?></td><td><?php echo htmlspecialchars($certificado_termohigrometro); ?></td></tr>
          </tbody>
        </table>
      </div>

      <div class="card">
        <div class="tabela-titulo">Condições Ambientais dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>Temperatura de realização do ensaio/análise</td><td>22°C</td></tr>
            <tr><td>Condições Ambientais</td><td><?php echo htmlspecialchars($observacao); ?></td></tr>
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
            <option value="<?php echo htmlspecialchars($procediment ?? ''); ?>"><?php echo htmlspecialchars($procediment_ ?? ''); ?></option>
            <option value="1">Os corpos de prova foram preparados e analisados de acordo com IT 001 e IT 005.</option>
            <option value="2">ASTM E 3 e ASTM E 112.</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
          </select>
        </div>

        <div>
          <label>Prioridades 1</label>
          <select id="prioridade1Input" name="prioridade1" >
            <option value="<?php echo $prioridade1; ?>"><?php echo $prioridade_1; ?></option>
                <option value="1">Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.</option>
                <option value="2">ASTM E 3 e ASTM E 112.</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            </div>
            <div>
           <label>Prioridades 2</label>
          <select id="prioridade2Input" name="prioridade2" >
            <option value="<?php echo $prioridade2; ?>"><?php echo $prioridade_2; ?></option>
                <option value="1">Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 001 e IT 005.</option>
                <option value="2">ASTM E 3 e ASTM E 112.</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
        </div>
         <div>
           <label>Prioridades 3</label>
          <select id="prioridade3Input" name="prioridade3" >
            <option value="<?php echo $prioridade3; ?>"><?php echo $prioridade_3; ?></option>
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
      <table class="table">
        <thead>
          <tr><th>Data de Recepção</th><th>Data de Conclusão</th><th>Responsável Técnico 1</th><th>Responsável Técnico 2</th></tr>
        </thead>
        <tbody>
          <tr>
            <td><?php echo $data_entrada ? htmlspecialchars(date('d/m/Y', strtotime($data_entrada))) : '-'; ?></td>
            <td><?php echo $data_prevista ? htmlspecialchars(date('d/m/Y', strtotime($data_prevista))) : '-'; ?></td>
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
