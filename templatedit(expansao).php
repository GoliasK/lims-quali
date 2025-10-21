<?php
// arquivo: ensaio_expansao_template.php
// Refatorado: sessão, validação de upload, prepared statements, HTML/CSS limpos

// === CONFIG / INÍCIO (NÃO enviar saída antes daqui) ===
ini_set('display_errors', '1'); // desative em produção
error_reporting(E_ALL);

// iniciar sessão sempre no topo
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once 'config.php';

// --- Pasta de upload (relativa à raiz do projeto) ---
define('UPLOAD_DIR', __DIR__ . '/image-app/uploads'); // ajuste se quiser outro local
define('UPLOAD_WEBPATH', 'image-app/uploads'); // caminho público relativo para <img src="...">

// cria pasta de upload se necessário
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// ativar exception mode
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $dbCadastro   = connectToDatabase("cadastro");
    $dbRelatorios = connectToDatabase("relatorios");
    $dbMaquinas   = connectToDatabase("maquinas");
} catch (Exception $e) {
    http_response_code(500);
    die("Erro de conexão com o banco de dados: " . $e->getMessage());
}

// --- Helpers ---
function safe($v) { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// pegar variáveis de sessão com fallback
$ordem_servico = isset($_SESSION['ordem_servico']) ? (int)$_SESSION['ordem_servico'] : 0;
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$versao        = $_SESSION['versao'] ?? '';
$cliente       = $_SESSION['cliente'] ?? '';
$end_empresa   = $_SESSION['END_EMPRESA'] ?? '';
$data_entrada  = $_SESSION['data_entrada'] ?? null;
$data_prevista = $_SESSION['data_prevista'] ?? null;
$material_text = $_SESSION['material'] ?? '';

// --- Função segura para salvar upload de imagem ---
function handle_upload($file_field) {
    if (!isset($_FILES[$file_field]) || $_FILES[$file_field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $f = $_FILES[$file_field];

    // limite de tamanho (ex: 5MB)
    $maxBytes = 5 * 1024 * 1024;
    if ($f['size'] > $maxBytes) {
        throw new RuntimeException("Arquivo muito grande (máx 5MB).");
    }

    // validar tipo com finfo
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($f['tmp_name']);
    $allowed = ['image/jpeg' => '.jpg', 'image/png' => '.png', 'image/gif' => '.gif'];
    if (!array_key_exists($mime, $allowed)) {
        throw new RuntimeException("Tipo de arquivo não permitido. Só JPEG/PNG/GIF.");
    }

    // gerar nome único e seguro
    $ext = $allowed[$mime];
    $safe_basename = bin2hex(random_bytes(8)) . '_' . time() . $ext;
    $dest = rtrim(UPLOAD_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $safe_basename;

    if (!move_uploaded_file($f['tmp_name'], $dest)) {
        throw new RuntimeException("Falha ao mover arquivo enviado.");
    }

    // retornar caminho relativo (para gravar no DB, usar URL relativo)
    return UPLOAD_WEBPATH . '/' . $safe_basename;
}

// === PROCESSAMENTO DE POST (uploads / updates) ===
$messages = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // apenas processa se tivermos ordem de serviço
    if ($ordem_servico <= 0) {
        $messages[] = ['type' => 'error', 'text' => 'Ordem de serviço inválida.'];
    } else {
        try {
            // encontrar a última sequencia para este id (se aplicável)
            $stmtSeq = $dbRelatorios->prepare("SELECT MAX(sequencia) as max_seq FROM ensaio_expansao WHERE id = ?");
            $stmtSeq->bind_param("i", $ordem_servico);
            $stmtSeq->execute();
            $resSeq = $stmtSeq->get_result();
            $rowSeq = $resSeq->fetch_assoc();
            $target_seq = $rowSeq['max_seq'] ? (int)$rowSeq['max_seq'] : null;

            // se não houver linha, não atualizamos imagens (poderia inserir, mas aqui apenas atualizamos)
            if ($target_seq === null) {
                $messages[] = ['type' => 'error', 'text' => 'Nenhum registro existente para atualizar (sequência não encontrada).'];
            } else {
                // tratar uploads (se houver)
                $updates = [];
                if (!empty($_FILES['image1']) && $_FILES['image1']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $path1 = handle_upload('image1');
                    $updates['image1_path'] = $path1;
                }
                if (!empty($_FILES['image2']) && $_FILES['image2']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $path2 = handle_upload('image2');
                    $updates['image2_path'] = $path2;
                }

                // se houver updates, montar prepared update dinâmico
                if (!empty($updates)) {
                    $fields = array_keys($updates);
                    $placeholders = implode(' = ?, ', $fields) . ' = ?';
                    $sqlUpd = "UPDATE ensaio_expansao SET $placeholders WHERE id = ? AND sequencia = ?";
                    $stmtUpd = $dbRelatorios->prepare($sqlUpd);

                    // bind params dinamicamente: todos strings + id (int) + seq (int)
                    $types = str_repeat('s', count($fields)) . 'ii';
                    $params = array_values($updates);
                    $params[] = $ordem_servico;
                    $params[] = $target_seq;

                    // binder via call_user_func_array
                    $bind_names[] = $types;
                    foreach ($params as $i => $p) {
                        $bind_name = 'bind' . $i;
                        $$bind_name = $p;
                        $bind_names[] = &$$bind_name;
                    }
                    call_user_func_array([$stmtUpd, 'bind_param'], $bind_names);
                    $stmtUpd->execute();
                    $messages[] = ['type' => 'success', 'text' => 'Imagens atualizadas com sucesso.'];
                }

                // também processar campos de formulário: conclusao, comentarios, procediment, prioridade*
                $conclusao = $_POST['conclusao'] ?? null;
                $comentarios = $_POST['comentarios'] ?? null;
                $procediment = $_POST['procediment'] ?? null;
                $prioridade1 = $_POST['prioridade1'] ?? null;
                $prioridade2 = $_POST['prioridade2'] ?? null;
                $prioridade3 = $_POST['prioridade3'] ?? null;
                $prioridade4 = $_POST['prioridade4'] ?? null;

                $sql_up_text = "UPDATE ensaio_expansao SET
                    conclusao = ?, comentarios = ?, procediment = ?, prioridade1 = ?, prioridade2 = ?, prioridade3 = ?, prioridade4 = ?
                    WHERE id = ? AND sequencia = ?";
                $stmtText = $dbRelatorios->prepare($sql_up_text);
                $stmtText->bind_param("ssssssiii",
                    $conclusao, $comentarios, $procediment, $prioridade1, $prioridade2, $prioridade3, $prioridade4,
                    $ordem_servico, $target_seq
                );
                $stmtText->execute();
                $messages[] = ['type' => 'success', 'text' => 'Campos atualizados.'];
            }
        } catch (Throwable $e) {
            $messages[] = ['type' => 'error', 'text' => 'Erro no processamento: ' . safe($e->getMessage())];
        }
    }
}

// === BUSCAR DADOS ATUAIS (SELECT último registro para esta OS) ===
$protocolData = [
    'responsavel' => '',
    'ensaio_expansao' => '',
    'num_relatorio' => '',
    'image1_path' => '',
    'image2_path' => '',
    'conclusao' => '',
    'comentarios' => '',
    'procediment_' => '',
    'prioridade_1' => '',
    'prioridade_2' => '',
    'prioridade_3' => '',
    'prioridade_4' => '',
    'procediment' => '',
    'prioridade1' => '',
    'prioridade2' => '',
    'prioridade3' => '',
    'prioridade4' => '',
    'endereco' => '',
    'revisao' => 0,
];

try {
    if ($ordem_servico > 0) {
        $stmt = $dbRelatorios->prepare("
            SELECT MAX(revisao) AS max_revisao,
                   MAX(sequencia) AS max_sequencia,
                   responsavel, ensaio_expansao, num_relatorio, image1_path, image2_path,
                   procediment, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4,
                   prioridade1, prioridade2, prioridade3, prioridade4, endereco, conclusao, comentarios
            FROM ensaio_expansao
            WHERE id = ?
            GROUP BY responsavel, ensaio_expansao, num_relatorio, image1_path, image2_path,
                     procediment, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4,
                     prioridade1, prioridade2, prioridade3, prioridade4, endereco, conclusao, comentarios
            ORDER BY max_sequencia DESC
            LIMIT 1
        ");
        // Note: agrupamento usado para manter colunas selecionáveis no aggregate query
        $stmt->bind_param("i", $ordem_servico);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $row = $res->fetch_assoc();
            // mapear com fallback
            $protocolData['responsavel'] = $row['responsavel'] ?? '';
            $protocolData['ensaio_expansao'] = $row['ensaio_expansao'] ?? '';
            $protocolData['num_relatorio'] = $row['num_relatorio'] ?? '';
            $protocolData['image1_path'] = $row['image1_path'] ?? '';
            $protocolData['image2_path'] = $row['image2_path'] ?? '';
            $protocolData['conclusao'] = $row['conclusao'] ?? '';
            $protocolData['comentarios'] = $row['comentarios'] ?? '';
            $protocolData['procediment_'] = $row['procediment_'] ?? '';
            $protocolData['prioridade_1'] = $row['prioridade_1'] ?? '';
            $protocolData['prioridade_2'] = $row['prioridade_2'] ?? '';
            $protocolData['prioridade_3'] = $row['prioridade_3'] ?? '';
            $protocolData['prioridade_4'] = $row['prioridade_4'] ?? '';
            $protocolData['procediment'] = $row['procediment'] ?? '';
            $protocolData['prioridade1'] = $row['prioridade1'] ?? '';
            $protocolData['prioridade2'] = $row['prioridade2'] ?? '';
            $protocolData['prioridade3'] = $row['prioridade3'] ?? '';
            $protocolData['prioridade4'] = $row['prioridade4'] ?? '';
            $protocolData['endereco'] = $row['endereco'] ?? '';
            $protocolData['revisao'] = $row['max_revisao'] ?? 0;
        }
    }
} catch (Throwable $e) {
    // não interrompe a renderização; mostra mensagem
    $messages[] = ['type' => 'error', 'text' => 'Erro ao buscar dados: ' . safe($e->getMessage())];
}

// Montar número de relatório (caso não exista no DB, usamos padrão)
$ano = date("y");
$cod_teste = 12;
$num_relatorio = $protocolData['num_relatorio'] ?: ("$ano.$cliente_id.$os.0$cod_teste.R00" . (int)$protocolData['revisao']);

$image1_data_b64 = '';
if (!empty($protocolData['image1_path']) && file_exists($protocolData['image1_path'])) {
    $image1_data_b64 = base64_encode(file_get_contents($protocolData['image1_path']));
}

$image2_data_b64 = '';
if (!empty($protocolData['image2_path']) && file_exists($protocolData['image2_path'])) {
    $image2_data_b64 = base64_encode(file_get_contents($protocolData['image2_path']));
}

// === HTML de saída (após toda lógica PHP) ===
?><!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="style.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js" integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous"></script>
<title>Ensaio de Expansão — Editar</title>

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
.bts:hover{background:var(--primary-2)} .bts:active{transform:translateY(1px)}
.muted{color:var(--muted)} .mb-0{margin-bottom:0}
 .material-image1,.material-image2{max-width:100%;height:auto;border:1px solid var(--border);border-radius:8px;margin-top:8px}
 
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

  <?php foreach ($messages as $m): ?>
    <div class="message <?php echo $m['type']==='error' ? 'error' : 'success'; ?>"><?php echo safe($m['text']); ?></div>
  <?php endforeach; ?>
  <form id="pdfForm" action="templatedit(expansao).php" method="post" enctype="multipart/form-data">



    <div class="header-relatorio">
      <h1>Análise — Ensaio de Expansão</h1>
      <div class="responsavel">
        <label for="responsavel">Responsável pelo Relatório</label>
        <select id="responsavel" name="responsavel">
          <option value="<?php echo safe($protocolData['responsavel']); ?>"><?php echo safe($protocolData['responsavel'] ?: 'Selecione um responsável'); ?></option>
          <option value="Johnny Pereira">Johnny Pereira</option>
          <option value="Leonardo Martins">Leonardo Martins</option>
          <option value="Jean C. Santos">Jean C. Santos</option>
        </select>
      </div>
    </div>
</section>
      <section class="card">
      <h2 class="small-muted">Informações do Cliente</h2>
      <p class="small-muted">Versão: <?php echo safe($versao); ?></p>
      <p class="small-muted">Nome do Cliente: <?php echo safe($cliente); ?></p>
      <p class="small-muted">Endereço: <?php echo safe($end_empresa ?: $protocolData['endereco']); ?></p>
      <h3>Número de Relatório: <?php echo safe($num_relatorio); ?></h3>
    </section> 
    <section class="card">
      <h2>Resultados</h2>
      <p class="small-muted"><?php echo nl2br(safe($material_text)); ?></p>
    
      <h2>Resultados / Imagens</h2>

      <div class="grid grid-2" style="align-items:start;">
        <div>
          <label for="image1">Imagem 1 (substituir)</label>
          <input type="file" name="image1" id="image1" accept="image/*">
          <?php if (!empty($protocolData['image1_path'])): ?>
            <p class="small-muted">Imagem atual:</p>
            <img class="material-image1" src="<?php echo safe($protocolData['image1_path']); ?>" alt="Imagem 1">
            <input type="hidden" name="image1" value="<?php echo safe($protocolData['image1_path']); ?>">
           <?php else: ?>
            <p class="muted">Nenhuma imagem 1 disponível.</p>
          <?php endif; ?>
        </div>
//

        
        <div>
          <label for="image2">Imagem 2 (substituir)</label>
          <input type="file" name="image2" id="image2" accept="image/*">
          <?php if (!empty($protocolData['image2_path'])): ?>
            <p class="small-muted">Imagem atual:</p>
            <img class="material-image2" src="<?php echo safe($protocolData['image2_path']); ?>" alt="Imagem 2">
            <input type="hidden" name="image2" value="<?php echo safe($protocolData['image2_path']); ?>">
           <?php else: ?>
            <p class="muted">Nenhuma imagem 2 disponível.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>
    // 

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <label for="conclusao">Conclusão</label>
      <textarea id="conclusao" name="conclusao"><?php echo safe($protocolData['conclusao']); ?></textarea>

      <label for="comentarios" style="margin-top:8px;">Comentários</label>
      <textarea id="comentarios" name="comentarios"><?php echo safe($protocolData['comentarios']); ?></textarea>
    </section>

    <section class="card">
      <div class="table">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table" style="margin-top:8px;">
          <tbody>
            <tr>
              <td>▪ <?php
                // pegar algumas máquinas da tabela 'ensaio_expansao' ou 'maquinas' (exemplo)
                echo safe($protocolData['ensaio_expansao'] ?: 'Microscópio Óptico EQ-QS 003');
              ?></td>
              <td>Modelo: <?php echo safe($protocolData['procediment_'] ?: $protocolData['procediment']); ?></td>
            </tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo safe($protocolData['prioridade_1']); ?></td></tr>
            <tr><td>▪ Paquímetro</td><td><?php echo safe($protocolData['prioridade_2']); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo safe($protocolData['prioridade_3']); ?></td></tr>
            <tr><td>▪ Termohigrômetro</td><td><?php echo safe($protocolData['prioridade_4']); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo safe($protocolData['prioridade1']); ?></td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <section class="card">
      <div class="grid grid-2">
        <div>
          <label for="procedimentInput">Procedimento principal</label>
          <select id="procedimentInput" name="procediment">
            <option value="<?php echo safe($protocolData['procediment']); ?>"><?php echo safe($protocolData['procediment_'] ?: 'Selecione'); ?></option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM A 370, ASTM A 450 e ASTM 530</option>
          </select>
        </div>

        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <option value="<?php echo safe($protocolData['prioridade1']); ?>"><?php echo safe($protocolData['prioridade_1'] ?: 'Escolher'); ?></option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM A 370...</option>
          </select>
        </div>

        <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2">
            <option value="<?php echo safe($protocolData['prioridade2']); ?>"><?php echo safe($protocolData['prioridade_2'] ?: 'Escolher'); ?></option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM A 370...</option>
          </select>
        </div>

        <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="prioridade3Input" name="prioridade3">
            <option value="<?php echo safe($protocolData['prioridade3']); ?>"><?php echo safe($protocolData['prioridade_3'] ?: 'Escolher'); ?></option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM A 370...</option>
          </select>
        </div>
      </div>
    </section>

    <section class="card">
      <h2>Datas e Responsáveis</h2>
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
            <td><?php echo $data_entrada ? safe(date('d/m/Y', strtotime($data_entrada))) : '-'; ?></td>
            <td><?php echo $data_prevista ? safe(date('d/m/Y', strtotime($data_prevista))) : '-'; ?></td>
            <td>Leonardo Martins T.<br><span class="small-muted">Técnico de Laboratório</span></td>
            <td>Johnny A. Pereira<br><span class="small-muted">Técnico Responsável</span><br>CREA SP 5063009411</td>
          </tr>
        </tbody>
      </table>
    </section>

    <p class="small-muted">Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Formulário n° QS-LAB-002 Rev.: 00<?php echo safe((int)$protocolData['revisao']); ?></p>

    <div style="margin-top:14px;">
      <button class="bts" type="submit">Salvar alterações</button>
    </div>
  </form>
</main>

  <!-- PDF Generation Logic -->
  <div id="header" style="display:none;">
    <img src="img/logo.png" alt="Logo da Empresa" id="imagem_logo">
    <img src="img/QRcode.jpg" alt="QRcode" id="imagem_QRcode">
  </div>
  <script>
    function gerarPDF(imagem1Data, imagem2Data) {
        try {
            var doc = new jsPDF();
            var logo = document.getElementById('imagem_logo');
            var qrcode = document.getElementById('imagem_QRcode');

            // These variables are passed from PHP
            var num_relatorio = <?php echo json_encode($num_relatorio); ?>;
            var cliente = <?php echo json_encode($cliente); ?>;
            var os = <?php echo json_encode($os); ?>;
            var data_entrada = <?php echo json_encode($data_entrada ? date('d/m/Y', strtotime($data_entrada)) : '-'); ?>;
            var data_prevista = <?php echo json_encode($data_prevista ? date('d/m/Y', strtotime($data_prevista)) : '-'); ?>;
            var conclusao = <?php echo json_encode($protocolData['conclusao']); ?>;
            var comentarios = <?php echo json_encode($protocolData['comentarios']); ?>;
            var material_text = <?php echo json_encode($material_text); ?>;
            var responsavel = <?php echo json_encode($protocolData['responsavel']); ?>;
            
            // PDF Header
            if (logo.complete && logo.naturalHeight !== 0) doc.addImage(logo, 'PNG', 10, 8, 40, 12);
            doc.setFontSize(10);
            doc.text('Relatório de Ensaio - Expansão', 105, 15, null, null, 'center');
            doc.rect(10, 25, 190, 25);
            doc.text('Cliente: ' + cliente, 12, 30);
            doc.text('O.S: ' + os, 12, 35);
            doc.text('N° de Relatório: ' + num_relatorio, 12, 40);
            doc.text('Data de Recebimento: ' + data_entrada, 12, 45);
            doc.text('Data de Conclusão: ' + data_prevista, 120, 45);

            // PDF Body
            doc.text('Material/Descrição:\n' + material_text, 15, 60);
            doc.text('Resultados Obtidos:', 15, 80);
            
            if (imagem1Data) {
                doc.addImage(imagem1Data, 'JPEG', 15, 85, 85, 75);
            }
            if (imagem2Data) {
                doc.addImage(imagem2Data, 'JPEG', 110, 85, 85, 75);
            }

            doc.text('Conclusão: ' + conclusao, 15, 170);
            doc.text('Comentários: ' + comentarios, 15, 185);

            // PDF Footer
            doc.text('Responsável Técnico: ' + responsavel, 15, 250);
            if (qrcode.complete && qrcode.naturalHeight !== 0) doc.addImage(qrcode, 'JPG', 170, 240, 30, 30);
            
            doc.save(num_relatorio + '.pdf');
        } catch (e) {
            console.error("Erro ao gerar PDF: ", e);
            alert("Ocorreu um erro ao gerar o PDF. Verifique o console para mais detalhes.");
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($messages) && end($messages)['type'] === 'success'): ?>
            var image1_b64 = '<?php echo $image1_data_b64; ?>';
            var image2_b64 = '<?php echo $image2_data_b64; ?>';
            
            var image1_uri = image1_b64 ? 'data:image/jpeg;base64,' + image1_b64 : null;
            var image2_uri = image2_b64 ? 'data:image/jpeg;base64,' + image2_b64 : null;

            // Small delay to allow UI to update if needed, then generate PDF
            setTimeout(function() {
                gerarPDF(image1_uri, image2_uri);
            }, 100);
        <?php endif; ?>
    });
  </script>
</body>
</html>
      