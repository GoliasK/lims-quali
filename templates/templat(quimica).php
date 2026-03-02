<?php
require_once '../config.php';

// Inicia sessão antes de qualquer saída
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Conectar aos DBs usados (capturamos erros)
try {
    $dbRel = connectToDatabase("relatorio");
    $dbMat = connectToDatabase("material");
    $dbMaq = connectToDatabase("maquinas");
    $dbCad = connectToDatabase("cadastro");
} catch (Throwable $e) {
    // Em vez de expor detalhes de erro, mostramos mensagem genérica
    http_response_code(500);
    die("Erro de conexão com o banco de dados. Consulte o administrador.");
}

// Variáveis da sessão com fallback
$ordem_servico = (int) ($_SESSION['ordem_servico'] ?? 0);
$material      = trim((string) ($_SESSION['material'] ?? ''));
$versaoSess    = (string) ($_SESSION['versao'] ?? '');
$cliente       = (string) ($_SESSION['cliente'] ?? '');
$endEmpresa    = (string) ($_SESSION['END_EMPRESA'] ?? '');
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);

// 1) Revisões (analise_quimica)
$revisao = 0;
try {
    $sql_rev = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao FROM analise_quimica WHERE id = ?";
    $stmt = $dbRel->prepare($sql_rev);
    $stmt->bind_param("i", $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $total_revisoes = (int) $row['total_revisoes'];
        $max_revisao = $row['max_revisao'] !== null ? (int)$row['max_revisao'] : 0;
        $revisao = ($total_revisoes <= 1) ? 0 : ($max_revisao + 1);
    }
    $stmt->close();
} catch (Throwable $e) {
    // se erro, mantemos $revisao = 0
}

// 2) Buscar última especificação para a amostra ($material)
$fields = [
    'C_min','Mn_min','P_min','S_min','Si_min','Cr_min','Ni_min','Mo_min','Cu_min','N_min','Al_min','V_min','W_min',
    'C_max','Mn_max','P_max','S_max','Si_max','Cr_max','Ni_max','Mo_max','Cu_max','N_max','Al_max','V_max','W_max',
    'Co_min','Ti_min','Pb_min','B_min','Ca_min','Mg_min','Ce_min','Zr_min','Ta_min','Sn_min',
    'Co_max','Ti_max','Pb_max','B_max','Ca_max','Mg_max','Ce_max','Zr_max','Ta_max','Sn_max'
];
$spec = array_fill_keys($fields, ''); // default vazios

try {
    $sql_spec = "SELECT " . implode(",", $fields) . "
                 FROM especificacao
                 WHERE amostra = ?
                 ORDER BY versao DESC
                 LIMIT 1";
    $stmt = $dbMat->prepare($sql_spec);
    $stmt->bind_param("s", $material);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows) {
        $row = $res->fetch_assoc();
        foreach ($fields as $f) {
            $spec[$f] = isset($row[$f]) ? (string)$row[$f] : '';
        }
    }
    $stmt->close();
} catch (Throwable $e) {
    // manter $spec com defaults vazios
}

// 3) Buscar dados da máquina (último registro em analise_quimica)
$maquina_de_ensaio_universal = $modelo_maquina_de_ensaio = $certificado_de_calibracao_maquina_de_ensaio = '';
$termohigrometro = $certificado_de_calibracao_termohigrometro = '';
try {
    $sql = "SELECT CODM, versao_maquina, maquina_de_ensaio_universal_analise_quimica,
                   modelo_maquina_de_ensaio, certificado_de_calibracao_maquina_de_ensaio,
                   termohigrometro, certificado_de_calibracao_termohigrometro
            FROM analise_quimica
            ORDER BY CODM DESC
            LIMIT 1";
    $res = $dbMaq->query($sql);
    if ($res && $res->num_rows) {
        $r = $res->fetch_assoc();
        $maquina_de_ensaio_universal = (string) ($r['maquina_de_ensaio_universal_analise_quimica'] ?? '');
        $modelo_maquina_de_ensaio    = (string) ($r['modelo_maquina_de_ensaio'] ?? '');
        $certificado_de_calibracao_maquina_de_ensaio = (string) ($r['certificado_de_calibracao_maquina_de_ensaio'] ?? '');
        $termohigrometro = (string) ($r['termohigrometro'] ?? '');
        $certificado_de_calibracao_termohigrometro = (string) ($r['certificado_de_calibracao_termohigrometro'] ?? '');
    }
} catch (Throwable $e) {
    // se erro, mantemos os valores padrão
}

// 4) Número de relatório
$ano = date("y");
$cod_teste = 3;
$num_relatorio = "{$ano}.{$cliente_id}.{$os}.0{$cod_teste}.R0{$revisao}";

// Datas (fallbacks)
$dataEntrada = $_SESSION['data_entrada'] ?? null;
$dataPrevista = $_SESSION['data_prevista'] ?? null;

// --- TERMINA A PARTE PHP DE PREPARO --- (tudo acima antes de qualquer saída)
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Análise Química</title>
<link rel="stylesheet" href="style.css">
<style>
  /* Mesmo estilo moderno que usamos antes (cards, grid, tabela limpa) */
  :root{
    --bg:#d0d1d4;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e5e7eb;
    --primary:#2563eb;--primary-2:#1e40af;--radius:12px;
    --shadow:0 1px 2px rgba(16,24,40,.08),0 2px 10px rgba(16,24,40,.06);
  }
  *{box-sizing:border-box} html{scroll-behavior:smooth}
  body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:var(--text);margin:0;padding:0}
  .cabecalho{position:sticky;top:0;background:var(--card);border-bottom:1px solid var(--border);z-index:10}
  .cabecalho__menu{max-width:1100px;margin:0 auto;padding:10px 16px;display:flex;gap:10px;flex-wrap:wrap}
  .cabecalho__menu__link{padding:8px 12px;border-radius:10px;text-decoration:none;color:var(--text)}
  main.container{max-width:1100px;margin:24px auto;padding:0 16px}
  .card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:18px;margin-bottom:16px}
  .header-relatorio{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:8px}
  h1{margin:0;font-size:24px}
  h2{margin:8px 0 12px;font-size:18px}
  .muted{color:var(--muted)}
  label{display:block;margin-bottom:6px;color:var(--muted)}
  .input-group { margin-bottom: 1px; }
  input[type=text], input[type=number], select, textarea, input[type=file]{width:100%;padding:9px 1px;border:1px solid var(--border);border-radius:10px;background:#fff}
  textarea{min-height:90px}
  input:focus, select:focus, textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.18)}
  .grid{display:grid;gap:12px}.grid-2{grid-template-columns:1fr}@media(min-width:768px){.grid-2{grid-template-columns:1fr 1fr}}
  .table{width:100%;border-collapse:separate;border-spacing:0;font-size:.95rem;margin-top:12px}
  .table thead th{background:#f8fafc;padding:12px;text-align:left;border:1px solid var(--border)}
  .table tbody td{padding:5px;border:1px solid var(--border);vertical-align:middle}
  .tabela-titulo{text-align:center;font-weight:600;padding:8px 0}
  .bts{background:var(--primary);color:#fff;padding:10px 16px;border-radius:10px;border:none;cursor:pointer}
  .bts:hover{background:var(--primary-2)}
  .apresentacao{background:var(--bg)}
  .small{font-size:.9rem;color:var(--muted)}
  .chem-input { width: 80px; padding: 3px; }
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

  <form id="pdfForm" method="POST" action="../actions/requinstida.php" enctype="multipart/form-data">

    <div class="header-relatorio card">
      <h1>Análise Química</h1>
      <div class="grid grid-2" style="align-items: end; gap: 16px;">
        <div class="responsavel">
          <label for="responsavel">Técnico Responsável</label>
          <select id="responsavel" name="responsavel" required>
            <option value="">Selecione um técnico</option>
            <option value="Jean Carlos dos Santos">Jean Carlos dos Santos</option>
            <option value="Vinícius Augusto do Espírito Santo">Vinícius Augusto do Espírito Santo</option>
            <option value="Fernando Penteado Schmidt">Fernando Penteado Schmidt</option>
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
      <p class="small">Versão: <?php echo htmlspecialchars($versaoSess); ?></p>
      <p class="small">Nome do Cliente: <?php echo htmlspecialchars($cliente); ?></p>
      <div class="input-group">
          <label for="endereco_editavel">Endereço</label>
          <input type="text" id="endereco_editavel" name="endereco_editavel" value="<?php echo htmlspecialchars($endEmpresa); ?>" maxlength="255">
      </div>
      <h3>Número de Relatório: <?php echo htmlspecialchars($num_relatorio); ?></h3>
      <h2>Teste Solicitado</h2>
      <p class="muted">Teste(s)/Análise(s) Solicitado(a): Análise Química</p>
    </section>

    <section class="card">
      <h2>Resultados</h2>
      <p class="small">Amostra: <?php echo htmlspecialchars($material); ?></p>

      <!-- Tabela 1: principais elementos -->
      <div style="overflow-x: auto;">
      <table class="table" aria-label="Composição principal">
        <thead>
          <tr>
            <th></th>
            <th>C</th><th>Mn</th><th>P</th><th>S</th><th>Si</th><th>Cr</th><th>Ni</th><th>Mo</th><th>Cu</th><th>N</th><th>Al</th><th>V</th><th>W</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="small">Min.</td>
            <?php foreach (['C','Mn','P','S','Si','Cr','Ni','Mo','Cu','N','Al','V','W'] as $el): ?>
              <td>
                <input type="number" class="chem-input" name="<?php echo $el . '_min'; ?>" id="<?php echo $el . '_min'; ?>"
                       value="<?php echo htmlspecialchars($spec[$el . '_min'] ?? ''); ?>"
                       placeholder="-" step="0.001" max="999.99"
                       oninput="if(this.value > 999.99) this.value = 999.99; if(this.value < 0) this.value = '';">
              </td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td class="small">Max.</td>
            <?php foreach (['C','Mn','P','S','Si','Cr','Ni','Mo','Cu','N','Al','V','W'] as $el): ?>
              <td>
                <input type="number" class="chem-input" name="<?php echo $el . '_max'; ?>" id="<?php echo $el . '_max'; ?>"
                       value="<?php echo htmlspecialchars($spec[$el . '_max'] ?? ''); ?>"
                       placeholder="-" step="0.001" max="999.99"
                       oninput="if(this.value > 999.99) this.value = 999.99; if(this.value < 0) this.value = '';">
              </td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td class="small">Obt.</td>
            <?php foreach (['C','Mn','P','S','Si','Cr','Ni','Mo','Cu','N','Al','V','W'] as $el): ?>
              <td>
                <input type="number" class="chem-input" name="<?php echo $el; ?>" id="<?php echo $el; ?>"
                       placeholder="-" step="0.001" max="999.99"
                       oninput="if(this.value > 999.99) this.value = 999.99; if(this.value < 0) this.value = '';">
              </td>
            <?php endforeach; ?>
          </tr>
        </tbody>
      </table>
      </div>

      <!-- Tabela 2: elementos secundários -->
      <div style="overflow-x: auto;">
      <table class="table" aria-label="Composição secundária">
        <thead>
          <tr>
            <th></th>
            <th>Co</th><th>Ti</th><th>Pb</th><th>B</th><th>Ca</th><th>Mg</th><th>Ce</th><th>Zr</th><th>Ta</th><th>Sn</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="small">Min.</td>
            <?php foreach (['Co','Ti','Pb','B','Ca','Mg','Ce','Zr','Ta','Sn'] as $el): ?>
              <td>
                <input type="number" class="chem-input" name="<?php echo $el . '_min'; ?>" id="<?php echo $el . '_min'; ?>"
                       value="<?php echo htmlspecialchars($spec[$el . '_min'] ?? ''); ?>"
                       placeholder="-" step="0.001" max="999.99"
                       oninput="if(this.value > 999.99) this.value = 999.99; if(this.value < 0) this.value = '';">
              </td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td class="small">Max.</td>
            <?php foreach (['Co','Ti','Pb','B','Ca','Mg','Ce','Zr','Ta','Sn'] as $el): ?>
              <td>
                <input type="number" class="chem-input" name="<?php echo $el . '_max'; ?>" id="<?php echo $el . '_max'; ?>"
                       value="<?php echo htmlspecialchars($spec[$el . '_max'] ?? ''); ?>"
                       placeholder="-" step="0.001" max="999.99"
                       oninput="if(this.value > 999.99) this.value = 999.99; if(this.value < 0) this.value = '';">
              </td>
            <?php endforeach; ?>
          </tr>
          <tr>
            <td class="small">Obt.</td>
            <?php foreach (['Co','Ti','Pb','B','Ca','Mg','Ce','Zr','Ta','Sn'] as $el): ?>
              <td>
                <input type="number" class="chem-input" name="<?php echo $el; ?>" id="<?php echo $el; ?>"
                       placeholder="-" step="0.001" max="999.99"
                       oninput="if(this.value > 999.99) this.value = 999.99; if(this.value < 0) this.value = '';">
              </td>
            <?php endforeach; ?>
          </tr>
        </tbody>
      </table>
      </div>
    </section>

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <label for="conclusao">Conclusão:</label>
      <input type="text" id="conclusao" name="conclusao" maxlength="196" value="">
      <label for="comentarios">Comentários:</label>
      <input type="text" id="comentarios" name="comentarios" maxlength="196" value="">
    </section>

    <section class="card grid-2">
      <div>
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>▪ <?php echo htmlspecialchars($maquina_de_ensaio_universal); ?></td><td>Modelo: <?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($certificado_de_calibracao_maquina_de_ensaio); ?></td></tr>
            <tr><td>▪ <?php echo htmlspecialchars($termohigrometro); ?></td><td></td></tr>
            <tr><td>Certificado de Calibração n°</td><td><?php echo htmlspecialchars($certificado_de_calibracao_termohigrometro); ?></td></tr>
          </tbody>
        </table>
      </div>

      <div>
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
             <option value=" ">Selecione o procedimento: </option>
                        <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</option>
                        <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                        <option value="3">Preparação dos corpos de prova para o ensaio de Química</option>
                        <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                        <option value="5">Procedimento interno IT 001.</option>
          </select>
        </div>
        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1" >
                    <option value=" ">Selecione o procedimento: </option>
                        <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</option>
                        <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                        <option value="3">Preparação dos corpos de prova para o ensaio de Química</option>
                        <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                        <option value="5">Procedimento interno IT 001.</option>
                    </select>
        </div>
        <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2" >
                    <option value=" ">Selecione o procedimento: </option>
                        <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</option>
                        <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                        <option value="3">Preparação dos corpos de prova para o ensaio de Química</option>
                        <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                        <option value="5">Procedimento interno IT 001.</option>
                    </select>
        </div>
        <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="prioridade3Input" name="prioridade3" >
                    <option value=" ">Selecione o procedimento: </option>
                        <option value="1">As amostras foram preparadas e analisadas de acordo com o procedimento interno IT 021.</option>
                        <option value="2">Os corpos de prova foram ensaiados conforme QW-152 e QW-153 ASME Seção IX Edição 2023.</option>
                        <option value="3">Preparação dos corpos de prova para o ensaio de Química</option>
                        <option value="4">O procedimento de amostragem e a confecção dos corpos de prova foram realizados pelo cliente.</option>
                        <option value="5">Procedimento interno IT 001.</option>
                    </select>
        </div>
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

    <div style="text-align:center; margin-bottom:40px;">
      <button class="bts" type="submit" name="submit">Cadastrar</button>
    </div>
  </form>
</main>

</body>
</html>