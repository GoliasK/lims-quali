<?php
// ensaio_achatamento_template.php
// Versão reescrita e segura do seu formulário de "Ensaio de Achatamento".

// --- CONFIG / DEBUG (remova em produção) ---
ini_set('display_errors', '1');
error_reporting(E_ALL);

// --- INICIA SESSÃO ANTES DE QUALQUER SAÍDA ---
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// --- DB CONFIG ---
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_PORT = 3306;

// Ativa relatório de erro do mysqli para exceções
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// --- CRIA CONEXÕES (uma para relatórios, outra para máquinas etc.) ---
try {
    $dbRel = new mysqli($DB_HOST, $DB_USER, $DB_PASS, 'relatorios', $DB_PORT);
    $dbMaq = new mysqli($DB_HOST, $DB_USER, $DB_PASS, 'maquinas',   $DB_PORT);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Erro de conexão ao banco de dados. Contate o administrador.');
}

// --- VARIÁVEIS DE SESSÃO (com fallback) ---
$ordem_servico = (int)($_SESSION['ordem_servico'] ?? 0);
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? '0'), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? '0'), 4, "0", STR_PAD_LEFT);
$versao        = $_SESSION['versao'] ?? '';
$cliente       = $_SESSION['cliente'] ?? '';
$endereco      = $_SESSION['END_EMPRESA'] ?? '';
$dataEntrada   = $_SESSION['data_entrada'] ?? null;
$dataPrevista  = $_SESSION['data_prevista'] ?? null;

// --- TRATE UPLOADS se houver um POST com arquivos (mesmo arquivo) ---
// Observação: o formulário abaixo envia 'imagem1Nova' e 'imagem2Nova'
$uploadBaseDir = __DIR__ . '/uploads/ensaio_achatamento';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // cria pasta se necessário
    if (!is_dir($uploadBaseDir)) {
        mkdir($uploadBaseDir, 0755, true);
    }

    // helper para salvar upload, retorna caminho relativo salvo ou null
    function handle_image_upload($fileInputName, $ordem_servico, $uploadBaseDir, $dbConn) {
        if (empty($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        $f = $_FILES[$fileInputName];
        if (!is_uploaded_file($f['tmp_name'])) return null;
        $info = @getimagesize($f['tmp_name']);
        if ($info === false) return null; // não é imagem válida

        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        $ext = preg_replace('/[^a-z0-9]/', '', $ext) ?: 'jpg';
        $unique = time() . '_' . bin2hex(random_bytes(6));
        $filename = "ensaio_{$ordem_servico}_{$unique}." . $ext;
        $dest = rtrim($uploadBaseDir, '/') . '/' . $filename;

        if (!move_uploaded_file($f['tmp_name'], $dest)) {
            return null;
        }

        // Retorna caminho relativo para uso em HTML (pode ajustar conforme sua estrutura)
        return 'uploads/ensaio_achatamento/' . $filename;
    }

    // processa imagem1
    $newImage1 = handle_image_upload('imagem1Nova', $ordem_servico, $uploadBaseDir, $dbRel);
    if ($newImage1) {
        // atualiza no banco: usa subquery para atingir o registro da última sequência do id
        $stmtUpd = $dbRel->prepare("UPDATE ensaio_achatamento SET image1_path = ? WHERE id = ? AND sequencia = (SELECT MAX(sequencia) FROM ensaio_achatamento WHERE id = ?)");
        $stmtUpd->bind_param('sii', $newImage1, $ordem_servico, $ordem_servico);
        $stmtUpd->execute();
        $stmtUpd->close();
    }

    // processa imagem2
    $newImage2 = handle_image_upload('imagem2Nova', $ordem_servico, $uploadBaseDir, $dbRel);
    if ($newImage2) {
        $stmtUpd = $dbRel->prepare("UPDATE ensaio_achatamento SET image2_path = ? WHERE id = ? AND sequencia = (SELECT MAX(sequencia) FROM ensaio_achatamento WHERE id = ?)");
        $stmtUpd->bind_param('sii', $newImage2, $ordem_servico, $ordem_servico);
        $stmtUpd->execute();
        $stmtUpd->close();
    }

    // Se você quiser processar também 'conclusao'/'comentarios' direto aqui,
    // descomente e trate: sanitize antes de salvar
    // exemplo:
    // if (isset($_POST['conclusao'])) { ... UPDATE ... }
}

// --- BUSCA O ÚLTIMO REGISTRO (por id / maior sequencia) ---
$responsavel = $ensaio_achatamento = $num_relatorio = $image1_path = $image2_path = '';
$conclusao = $comentarios = '';
$procediment_ = '';
$prioridade_1 = $prioridade_2 = $prioridade_3 = $prioridade_4 = '';
$procediment = $prioridade1 = $prioridade2 = $prioridade3 = $prioridade4 = '';
$revisao = 0;

try {
    $sql = "SELECT MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia,
                   responsavel, ensaio_achatamento, num_relatorio, image1_path, image2_path,
                   procediment, procediment_, prioridade_1, prioridade_2, prioridade_3, prioridade_4,
                   prioridade1, prioridade2, prioridade3, prioridade4, endereco, conclusao, comentarios
            FROM ensaio_achatamento
            WHERE id = ?
            AND sequencia = (SELECT MAX(sequencia) FROM ensaio_achatamento WHERE id = ?)";
    $stmt = $dbRel->prepare($sql);
    $stmt->bind_param('ii', $ordem_servico, $ordem_servico);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $max_revisao = isset($row['max_revisao']) ? (int)$row['max_revisao'] : 0;
        // Definimos revisao como próxima revisão (se não houver, usamos 1)
        $revisao = $max_revisao > 0 ? $max_revisao + 1 : 1;

        $responsavel = $row['responsavel'] ?? '';
        $ensaio_achatamento = $row['ensaio_achatamento'] ?? '';
        $num_relatorio = $row['num_relatorio'] ?? '';
        $image1_path = $row['image1_path'] ?? '';
        $image2_path = $row['image2_path'] ?? '';
        $conclusao = $row['conclusao'] ?? '';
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
        $endereco      = $row['endereco'] ?? $endereco;
    }
    $stmt->close();
} catch (Throwable $e) {
    // silencioso: segue com valores vazios
}

// --- BUSCA INFORMAÇÕES DA "MAQUINA" (opcional) ---
$codm = $versao_maquina = $maquina_de_ensaio_universal_ensaio_achatamento = '';
$modelo_maquina_de_ensaio = $certificado_de_calibracao_maquina_de_ensaio = '';
$paquimetro_universal = $certificado_de_calibracao_paquimetro_universal = '';
$termohigrometro = $certificado_de_calibracao_termohigrometro = '';

try {
    $sql2 = "SELECT CODM, versao_maquina, maquina_de_ensaio_universal_ensaio_achatamento,
                    modelo_maquina_de_ensaio, certificado_de_calibracao_maquina_de_ensaio,
                    paquimetro_universal, certificado_de_calibracao_paquimetro_universal,
                    termohigrometro, certificado_de_calibracao_termohigrometro
             FROM ensaio_achatamento
             ORDER BY CODM DESC
             LIMIT 1";
    $res2 = $dbMaq->query($sql2);
    if ($res2 && $res2->num_rows) {
        $r2 = $res2->fetch_assoc();
        $codm = $r2['CODM'] ?? '';
        $versao_maquina = $r2['versao_maquina'] ?? '';
        $maquina_de_ensaio_universal_ensaio_achatamento = $r2['maquina_de_ensaio_universal_ensaio_achatamento'] ?? '';
        $modelo_maquina_de_ensaio = $r2['modelo_maquina_de_ensaio'] ?? '';
        $certificado_de_calibracao_maquina_de_ensaio = $r2['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $paquimetro_universal = $r2['paquimetro_universal'] ?? '';
        $certificado_de_calibracao_paquimetro_universal = $r2['certificado_de_calibracao_paquimetro_universal'] ?? '';
        $termohigrometro = $r2['termohigrometro'] ?? '';
        $certificado_de_calibracao_termohigrometro = $r2['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // silencioso
}

// --- NUMERO DE RELATORIO (formatado) ---
$ano = date('y');
$cod_teste = 5;
$num_relatorio = $num_relatorio ?: "{$ano}.{$cliente_id}.{$os}.0{$cod_teste}.R0{$revisao}";

// --- HTML / RENDER (apenas uma vez, sem saídas anteriores) ---
?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ensaio de Achatamento</title>
<link rel="stylesheet" href="style.css">
<style>
  /* --- Mesma estética "card" limpa que combinamos --- */
  :root{
    --bg:#d0d1d4;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e5e7eb;
    --primary:#2563eb;--primary-2:#1e40af;--radius:12px;
    --shadow:0 1px 2px rgba(16,24,40,.08),0 2px 10px rgba(16,24,40,.06);
  }
  *{box-sizing:border-box} body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;margin:0;background:var(--bg);color:var(--text)}
  .cabecalho{position:sticky;top:0;background:var(--card);border-bottom:1px solid var(--border);z-index:10}
  .cabecalho__menu{max-width:1100px;margin:0 auto;padding:10px 16px;display:flex;gap:10px;flex-wrap:wrap}
  .cabecalho__menu__link{padding:8px 12px;border-radius:10px;text-decoration:none;color:var(--text)}
  .container{max-width:1100px;margin:24px auto;padding:0 16px}
  .card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:18px;margin-bottom:16px}
   .header-relatorio{display:flex;justify-content:space-between;align-items:center;gap:16px;border:none;padding:0;margin-bottom:8px}
  .header-relatorio h1{margin:0;font-size:24px}
  .responsavel label{font-size:.9rem;color:var(--muted)}
  h1{margin:0 0 8px;font-size:24px} h2{font-size:18px;margin:12px 0}
  h1,h2,h3{margin:8px 0 12px} h2{font-size:18px} h3{font-size:16px;color:var(--muted)}
  label{display:block;color:var(--muted);margin-bottom:6px}
  input[type="text"], input[type="file"], select, textarea{width:100%;padding:10px;border:1px solid var(--border);border-radius:10px;background:#fff}
  textarea{min-height:90px}
  .grid{display:grid;gap:12px} .grid-2{grid-template-columns:1fr}@media(min-width:768px){.grid-2{grid-template-columns:1fr 1fr}}
  .table{width:100%;border-collapse:separate;border-spacing:0;font-size:0.95rem}
  .tabela-titulo{text-align:center;font-weight:600;padding:8px 0}
  .material-image1,.material-image2{max-width:100%;height:auto;border:1px solid var(--border);border-radius:8px;margin-top:8px}
  .bts{background:var(--primary);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer}
  .muted{color:var(--muted)}

</style>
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
  <?php if (!empty($_SESSION['mensagem'])): ?>
    <div class="card" style="border-left:4px solid #f59e0b">
      <?php echo $_SESSION['mensagem']; unset($_SESSION['mensagem']); ?>
    </div>
  <?php endif; ?>

  <form id="pdfForm" method="POST" action="reachamentoedit.php" enctype="multipart/form-data">
    <div class="header-relatorio card">
      <h1 class="mb-0">Ensaio de Achatamento</h1>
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
      <p class="muted">Endereço: <?php echo htmlspecialchars($endereco); ?></p>
      <p class="muted">Ordem de Serviço: <?php echo htmlspecialchars($ordem_servico); ?></p>
      <h2>Teste Solicitado</h2>
      <p class="muted">Teste(s)/Análise(s): Ensaio de Achatamento</p>
    </section>


    <section class="card">
      <h2>Resultados / Imagens</h2>

      <div class="grid grid-2">
        <div>
          <label for="imagem1Nova">Imagem 1 (substituir)</label>
          <input type="file" id="imagem1Nova" name="imagem1Nova" accept="image/*">
          <?php if (!empty($image1_path)): ?>
            <p class="muted">Imagem atual:</p>
            <img class="material-image1" src="<?php echo htmlspecialchars($image1_path); ?>" alt="Imagem 1 do ensaio">
            <input type="hidden" name="image1" value="<?php echo htmlspecialchars($image1_path); ?>">
          <?php else: ?>
            <p class="muted">Nenhuma imagem 1 disponível.</p>
          <?php endif; ?>
          <label class="muted" style="margin-top:8px">Foto 01: Aspectos visuais do corpo de prova após o ensaio</label>
        </div>

        <div>
          <label for="imagem2Nova">Imagem 2 (substituir)</label>
          <input type="file" id="imagem2Nova" name="imagem2Nova" accept="image/*">
          <?php if (!empty($image2_path)): ?>
            <p class="muted">Imagem atual:</p>
            <img class="material-image2" src="<?php echo htmlspecialchars($image2_path); ?>" alt="Imagem 2 do ensaio">
            <input type="hidden" name="image2" value="<?php echo htmlspecialchars($image2_path); ?>">
          <?php else: ?>
            <p class="muted">Nenhuma imagem 2 disponível.</p>
          <?php endif; ?>
          <label class="muted" style="margin-top:8px">Foto 02: (outro ângulo)</label>
        </div>
      </div>
    </section>

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <label for="conclusao">Conclusão</label>
      <input type="text" id="conclusao" name="conclusao" maxlength="196" value="<?php echo htmlspecialchars($conclusao); ?>">

      <label for="comentarios" style="margin-top:8px">Comentários</label>
      <input type="text" id="comentarios" name="comentarios" maxlength="196" value="<?php echo htmlspecialchars($comentarios); ?>">
    </section>

    <section class="card grid grid-2">
      <div>
        <div class="tabela-titulo">Equipamentos Utilizados</div>
        <table class="table">
          <tbody>
            <tr><td>▪ <?php echo htmlspecialchars($maquina_de_ensaio_universal_ensaio_achatamento); ?></td><td>Modelo: <?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($certificado_de_calibracao_maquina_de_ensaio); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($paquimetro_universal); ?></td><td><?php echo htmlspecialchars($certificado_de_calibracao_paquimetro_universal); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($termohigrometro); ?></td><td><?php echo htmlspecialchars($certificado_de_calibracao_termohigrometro); ?></td></tr>
          </tbody>
        </table>
      </div>

      <div>
        <div class="tabela-titulo">Condições Ambientais</div>
        <table class="table">
          <tbody>
            <tr><td>Temperatura de realização</td><td>22°C</td></tr>
            <tr><td>Condições</td><td></td></tr>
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
            <option value="<?php echo htmlspecialchars($procediment); ?>"><?php echo htmlspecialchars($procediment_ ?: 'Selecione'); ?></option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
          </select>
        </div>

        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <option value="<?php echo htmlspecialchars($prioridade1); ?>"><?php echo htmlspecialchars($prioridade_1 ?: 'Selecione'); ?></option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
          </select>
        </div>
        <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2">
            <option value="<?php echo htmlspecialchars($prioridade2); ?>"><?php echo htmlspecialchars($prioridade_2 ?: 'Selecione'); ?></option>
            <option value="1">IT 001 e IT 005</option>
            <option value="2">ASTM E 3 e ASTM E 112</option>
            <option value="3">3</option><option value="4">4</option><option value="5">5</option>
          </select>
        </div>
                <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="prioridade3Input" name="prioridade3">
            <option value="<?php echo htmlspecialchars($prioridade3); ?>"><?php echo htmlspecialchars($prioridade_3 ?: 'Selecione'); ?></option>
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
         <p class="muted">Formulário n° QS-LAB-002 Rev.: 00<?php echo htmlspecialchars($revisao); ?></p>
    </section>
    <button class="bts" type="submit" name="submit">Cadastrar</button>
  </form>
</main>
</body>
</html>
