<?php
// ensaio_flangamento_edit.php
ini_set('display_errors', '1');
error_reporting(E_ALL);

// --- 1) Sessão e preparos (NUNCA imprimir nada antes da session_start) ---
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// --- 2) Configurações DB ---
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_PORT = 3306;
$DB_REL = 'relatorios'; // banco onde está a tabela ensaio_flangamento

// ativa exceções mysqli (ajuda a debugar)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_REL, $DB_PORT);
    $db->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Erro de conexão com o banco de dados.");
}

// --- 3) Fallbacks de sessão (evitam undefined index) ---
$ordem_servico = (int)($_SESSION['ordem_servico'] ?? 0);
$cliente       = $_SESSION['cliente'] ?? '';
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$dataEntrada   = $_SESSION['data_entrada'] ?? null;
$dataPrevista  = $_SESSION['data_prevista'] ?? null;
$versao        = $_SESSION['versao'] ?? '';
$material_html = $_SESSION['material'] ?? '';

// --- 4) Diretório de uploads (cria se não existir) ---
$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Função helper pra mover upload com nome único
function store_upload($fileField, $uploadDir) {
    if (empty($_FILES[$fileField]) || $_FILES[$fileField]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $origName = basename($_FILES[$fileField]['name']);
    $ext = pathinfo($origName, PATHINFO_EXTENSION);
    $safeBase = preg_replace('/[^A-Za-z0-9_\-]/', '_', pathinfo($origName, PATHINFO_FILENAME));
    $newName = $safeBase . '_' . time() . '_' . bin2hex(random_bytes(4)) . ($ext ? '.' . $ext : '');
    $dest = rtrim($uploadDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $newName;
    if (move_uploaded_file($_FILES[$fileField]['tmp_name'], $dest)) {
        // Retornar caminho relativo para uso em <img src=""> (preferível)
        return 'uploads/' . $newName;
    }
    return null;
}

// --- 5) Se chegaram uploads via POST, armazene e atualize DB (apenas se id válido) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $ordem_servico > 0) {
    // imagem1
    $newImg1 = store_upload('imagem1Nova', $uploadDir);
    if ($newImg1 !== null) {
        // Atualiza somente o registro mais recente (sequência máxima) para esta ordem
        $sqlUpdate = "UPDATE ensaio_flangamento 
                      SET image1_path = ?
                      WHERE id = ? AND sequencia = (SELECT MAX(sequencia) FROM ensaio_flangamento WHERE id = ?)";
        $stmt = $db->prepare($sqlUpdate);
        $stmt->bind_param('sis', $newImg1, $ordem_servico, $ordem_servico);
        $stmt->execute();
        $stmt->close();
    }

    // imagem2
    $newImg2 = store_upload('imagem2Nova', $uploadDir);
    if ($newImg2 !== null) {
        $sqlUpdate = "UPDATE ensaio_flangamento 
                      SET image2_path = ?
                      WHERE id = ? AND sequencia = (SELECT MAX(sequencia) FROM ensaio_flangamento WHERE id = ?)";
        $stmt = $db->prepare($sqlUpdate);
        $stmt->bind_param('sis', $newImg2, $ordem_servico, $ordem_servico);
        $stmt->execute();
        $stmt->close();
    }

    // Se o formulário principal for enviado, você pode processar outros campos aqui (salvar conclusao, comentarios, etc).
    // NOTE: originalmente o fluxo era apenas apresentar o formulário, e o script remetalografo/reflangeamentoedit.php poderia salvar.
    // Vou manter o comportamento de exibir os dados; se quiser que este arquivo salve, posso adicionar a lógica.
}

// --- 6) Buscar dados existentes (última sequência) com prepared statement ---
$resp = [
    'responsavel' => '',
    'ensaio_flangamento' => '',
    'num_relatorio' => '',
    'image1_path' => '',
    'image2_path' => '',
    'procediment_' => '',
    'procediment' => '',
    'prioridade_1' => '',
    'prioridade_2' => '',
    'prioridade_3' => '',
    'prioridade_4' => '',
    'prioridade1' => '',
    'prioridade2' => '',
    'prioridade3' => '',
    'prioridade4' => '',
    'endereco' => '',
    'conclusao' => '',
    'comentarios' => '',
    'revisao' => 0,
    // equipamentos (padrão vazio)
    'maquina_de_ensaio' => '',
    'modelo_maquina_de_ensaio' => '',
    'certificado_maquina' => '',
    'paquimetro_universal' => '',
    'certificado_paquimetro' => '',
    'termohigrometro' => '',
    'certificado_termohigrometro' => '',
];

$servername = "localhost";
$username = "root";
$password = "";
$database = "cadastro";
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$database_relatorios = "relatorios";
$ronn = new mysqli($servername, $username, $password, $database_relatorios);
if ($ronn->connect_error) {
    die("Falha na conexão com o banco de dados 'relatorios': " . $ronn->connect_error);
}

$ordem_servico = $_SESSION['ordem_servico'];
if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
    $uploadDir = '/path/to/upload/directory'; // Atualize este caminho para o diretório de upload desejado
    $uploadFile = $uploadDir . '/' . basename($_FILES['image']['name']);
    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFile)) {
        $image_path = $uploadFile;
        $sql_update_image = "UPDATE ensaio_flangamento SET image_path = '$image_path' WHERE id = '$ordem_servico'";
        if (!$ronn->query($sql_update_image)) {
            echo "Erro ao atualizar caminho da imagem: " . $ronn->error;
        }
    } else {
        echo "Erro ao fazer upload da imagem.";
    }
}
$sql_revisao = "SELECT MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia, responsavel, ensaio_flangamento, num_relatorio, image1_path, image2_path, procediment, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4, prioridade1, prioridade2, prioridade3, prioridade4, endereco, conclusao, comentarios
                FROM ensaio_flangamento 
                WHERE id = '$ordem_servico' 
                AND sequencia = (SELECT MAX(sequencia) FROM ensaio_flangamento WHERE id = '$ordem_servico')";
$result_revisao = $ronn->query($sql_revisao);

if ($result_revisao) {
    $row = $result_revisao->fetch_assoc();
    if ($row['max_revisao'] !== null) {
        $max_revisao = $row['max_revisao'] + 1;
    } else {
        $max_revisao = 1;
    }
    $responsavel  =$row['responsavel'];
    $ensaio_flangamento = $row['ensaio_flangamento'];
    $num_relatorio      = $row['num_relatorio'];
    $conclusao    =    $row['conclusao'];
    $image1_path   =   $row['image1_path'];
    $image2_path   =   $row['image2_path'];
    $comentarios  =  $row['comentarios'];
    $procediment_ = $row['procediment_'];
    $prioridade_1 = $row['prioridade_1'];
    $prioridade_2 = $row['prioridade_2'];
    $prioridade_3 = $row['prioridade_3'];
    $prioridade_4 = $row['prioridade_4'];
    $procediment  =  $row['procediment'];
    $prioridade1  =  $row['prioridade1'];
    $prioridade2  =  $row['prioridade2'];
    $prioridade3  =  $row['prioridade3'];
    $prioridade4  =  $row['prioridade4'];
    $endereco     =     $row['endereco'];
    $revisao      = $max_revisao;
} else {
    echo "Erro ao executar a consulta: " . $ronn->error;
}

$ano = date("y");
$cliente_id = str_pad($_SESSION['cliente_id'], 4, "0", STR_PAD_LEFT);
$os = str_pad($_SESSION['id'], 4, "0", STR_PAD_LEFT);
$cod_teste = 13;
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R00$revisao";
$database   = "maquinas";

$ronn = new mysqli($servername, $username, $password, $database);
if ($ronn->connect_error) {
    die("Connection failed: " . $ronn->connect_error);
}

// Recebe o parâmetro que identifica o registro (neste exemplo, 'versao_maquina')
$versao_maquina_param = isset($_GET['versao_maquina']) ? $_GET['versao_maquina'] : '';
$versao_maquina_param = $ronn->real_escape_string($versao_maquina_param);

// Query para buscar o registro atual na tabela 'ensaio_flangamento'
$sql = "SELECT 
            CODM,
            versao_maquina,
            maquina_de_ensaio_universal_ensaio_flangamento,
            modelo_maquina_de_ensaio,
            certificado_de_calibracao_maquina_de_ensaio,
            paquimetro_universal,
            certificado_de_calibracao_paquimetro_universal,
            termohigrometro,
            certificado_de_calibracao_termohigrometro
        FROM ensaio_flangamento
        
        ORDER BY CODM DESC
        LIMIT 1";


$result = $ronn->query($sql);

if ($result && $result->num_rows > 0) {
    // Se encontrou, armazena os dados do registro
    $row = $result->fetch_assoc();

    $codm                     = $row['CODM'];
    $versao_maquina           = $row['versao_maquina'];
    $maquina_de_ensaio_universal_ensaio_flangamento  = $row['maquina_de_ensaio_universal_ensaio_flangamento'];
    $modelo_maquina_de_ensaio = $row['modelo_maquina_de_ensaio'];
    $certificado_de_calibracao_maquina_de_ensaio     = $row['certificado_de_calibracao_maquina_de_ensaio'];
    $paquimetro_universal     = $row['paquimetro_universal'];
    $certificado_de_calibracao_paquimetro_universal  = $row['certificado_de_calibracao_paquimetro_universal'];
    $termohigrometro          = $row['termohigrometro'];
    $certificado_de_calibracao_termohigrometro   = $row['certificado_de_calibracao_termohigrometro'];
} else {
    // Caso não encontre o registro, define variáveis vazias ou exibe uma mensagem
    $codm = $versao_maquina = $maquina_de_ensaio_universal_ensaio_dobramento_lateral_ASME = 
    $modelo_maquina_de_ensaio = $certificado_de_calibracao_maquina_de_ensaio = 
    $paquimetro_universal = $certificado_de_calibracao_paquimetro_universal = 
    $termohigrometro = $certificado_calibracao_termohigrometro =
    $certificado_de_calibracao_termohigrometro = "";
    echo "<p>Registro não encontrado.</p>";
} 
// --- 7) Construir número do relatório se não houver vindo do DB ---
if (empty($resp['num_relatorio'])) {
    $ano = date('y');
    $cod_teste = 13;
    $revisao = $resp['revisao'] ?? 0;
    $resp['num_relatorio'] = "$ano.$cliente_id.$os.0$cod_teste.R0" . (int)$revisao;
}

// --- 8) Tudo pronto: saída HTML (apenas UMA vez) ---
?><!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Ensaio de Flangeamento - Edição</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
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
.tabela-titulo{text-align:center;font-weight:600;padding:8px 0}
.bts{background:var(--primary);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer;font-weight:600;transition:transform .05s ease,background .2s ease}
.bts:hover{background:var(--primary-2)} .muted{color:var(--muted)} .mb-0{margin-bottom:0}

/* pequenas classes para imagens */
.material-image1, .material-image2{max-width:100%;height:auto;border-radius:8px;border:1px solid var(--border);display:block;margin-top:8px}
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
  <form id="pdfForm" action="reflangeamentoedit.php" method="post" enctype="multipart/form-data">
    <div class="header-relatorio card">
      <h1 class="mb-0">Ensaio de Flangeamento</h1>
      <div class="responsavel">
        <label for="responsavel">Responsável pelo Relatório:</label>
        <select id="responsavel" name="responsavel" required>
          <?php if (!empty($resp['responsavel'])): ?>
            <option value="<?php echo htmlspecialchars($resp['responsavel']); ?>"><?php echo htmlspecialchars($resp['responsavel']); ?></option>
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
      <p class="muted">Endereço: <?php echo htmlspecialchars($resp['endereco'] ?: ($_SESSION['END_EMPRESA'] ?? '')); ?></p>
      <h3>Número de Relatório: <?php echo htmlspecialchars($resp['num_relatorio']); ?></h3>
      <h2>Teste Solicitado</h2>
      <p class="muted">Teste(s)/Análise(s) Solicitado(a): Ensaio de Flangeamento</p>
    </section>

    <section class="card">
      <h2>Resultados</h2>
      <div class="grid grid-2">
        <div>
          <label>Imagem 1 (substituir)</label>
          <input type="file" name="imagem1Nova" accept="image/*">
          <?php if (!empty($resp['image1_path'])): ?>
            <p class="muted">Imagem atual:</p>
            <img class="material-image1" src="<?php echo htmlspecialchars($resp['image1_path']); ?>" alt="imagem1">
            <input type="hidden" name="image1" value="<?php echo htmlspecialchars($resp['image1_path']); ?>">
          <?php endif; ?>
        </div>

        <div>
          <label>Imagem 2 (substituir)</label>
          <input type="file" name="imagem2Nova" accept="image/*">
          <?php if (!empty($resp['image2_path'])): ?>
            <p class="muted">Imagem atual:</p>
            <img class="material-image2" src="<?php echo htmlspecialchars($resp['image2_path']); ?>" alt="imagem2">
            <input type="hidden" name="image2" value="<?php echo htmlspecialchars($resp['image2_path']); ?>">
          <?php endif; ?>
        </div>

        <div style="grid-column:1/-1">
          <?php echo $material_html ? '<div class="muted">Material: ' . $material_html . '</div>' : ''; ?>
          <label for="conclusao">Foto 01: Aspectos visuais do corpo de prova após o ensaio de flangeamento</label>
          <label for="conclusao2">Foto 02: Aspectos visuais do corpo de prova após o ensaio de flangeamento</label>
        </div>
      </div>
    </section>

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <label for="conclusao">Conclusão:</label>
      <input type="text" id="conclusao" name="conclusao" maxlength="196" value="<?php echo htmlspecialchars($resp['conclusao']); ?>">

      <label for="comentarios">Comentários:</label>
      <input type="text" id="comentarios" name="comentarios" maxlength="196" value="<?php echo htmlspecialchars($resp['comentarios']); ?>">
    </section>

    <section class="grid grid-2">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table" role="table">
          <tbody>
            <tr><td>▪ <?php echo htmlspecialchars($resp['maquina_de_ensaio']); ?></td><td>Modelo: <?php echo htmlspecialchars($resp['modelo_maquina_de_ensaio']); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($resp['certificado_maquina']); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($resp['paquimetro_universal']); ?></td><td><?php echo htmlspecialchars($resp['certificado_paquimetro']); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($resp['termohigrometro']); ?></td><td><?php echo htmlspecialchars($resp['certificado_termohigrometro']); ?></td></tr>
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
            <option value="<?php echo htmlspecialchars($resp['procediment']); ?>"><?php echo htmlspecialchars($resp['procediment_']); ?></option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
          </select>
        </div>

        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <option value="<?php echo htmlspecialchars($resp['prioridade1']); ?>"><?php echo htmlspecialchars($resp['prioridade_1']); ?></option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
          </select>
        </div>

        <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2">
            <option value="<?php echo htmlspecialchars($resp['prioridade2']); ?>"><?php echo htmlspecialchars($resp['prioridade_2']); ?></option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
          </select>
        </div>

        <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="prioridade3Input" name="prioridade3">
            <option value="<?php echo htmlspecialchars($resp['prioridade3']); ?>"><?php echo htmlspecialchars($resp['prioridade_3']); ?></option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
          </select>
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
            <td><?php echo $dataEntrada ? htmlspecialchars(date('d/m/Y', strtotime($dataEntrada))) : '-'; ?></td>
            <td><?php echo $dataPrevista ? htmlspecialchars(date('d/m/Y', strtotime($dataPrevista))) : '-'; ?></td>
            <td>Leonardo Martins T.<br><span class="muted">Técnico de Laboratório</span></td>
            <td>Johnny A. Pereira<br><span class="muted">Técnico Responsável</span><br>CREA SP 5063009411</td>
          </tr>
        </tbody>
      </table>

      <p class="muted" style="margin-top:12px">
        Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório.
        Formulário n° QS-LAB-002 Rev.: 00<?php echo (int)$resp['revisao']; ?>
      </p>
    </section>

    <!-- valores escondidos úteis -->
    <input type="hidden" name="ordem_servico" value="<?php echo $ordem_servico; ?>">
    <input type="hidden" name="num_relatorio" value="<?php echo htmlspecialchars($resp['num_relatorio']); ?>">

    <div style="text-align:center;">
      <button class="bts" type="submit" name="submit">Cadastrar</button>
    </div>
  </form>
</main>
</body>
</html>
