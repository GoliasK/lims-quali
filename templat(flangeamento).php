<?php
// ENSAIO_FLANGEAMENTO TEMPLATE - arquivo PHP completo
// Colar inteiro no lugar do seu atual. Não deixe espaços/UTF-8 BOM antes de <?php

// DEV: Mostrar erros (remova/ajuste em produção)
ini_set('display_errors', '1');
error_reporting(E_ALL);

// ------------------------------------------------------
// Inicie a sessão ANTES de qualquer saída
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// ------------------------------------------------------
// Configuração de banco (ajuste se necessário)
$servername = "localhost";
$username   = "root";
$password   = "";
$port       = 3306;

// Ativa relatórios de erros do mysqli (útil em DEV)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Tente estabelecer conexões com os DBs (captura erro)
try {
    $dbCadastro   = new mysqli($servername, $username, $password, "cadastro", $port);
    $dbRelatorios = new mysqli($servername, $username, $password, "relatorios", $port);
    $dbMaterial   = new mysqli($servername, $username, $password, "material", $port);
    $dbMaquinas   = new mysqli($servername, $username, $password, "maquinas", $port);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    // Em produção, remova a mensagem detalhada
    die("Erro de conexão com o banco: " . $e->getMessage());
}

// ------------------------------------------------------
// Coleta de variáveis de sessão com fallback seguro
$ordem_servico = (int) ($_SESSION['ordem_servico'] ?? 0);
$versao        = $_SESSION['versao'] ?? '';
$cliente       = $_SESSION['cliente'] ?? '';
$endEmpresa    = $_SESSION['END_EMPRESA'] ?? '';
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$dataEntrada   = $_SESSION['data_entrada'] ?? null;
$dataPrevista  = $_SESSION['data_prevista'] ?? null;
$material      = $_SESSION['material'] ?? '';

// ------------------------------------------------------
// Número do relatório
$ano = date("y");
$cod_teste = 13; // como no seu código
$num_relatorio = "{$ano}.{$cliente_id}.{$os}.0{$cod_teste}.R0";

// ------------------------------------------------------
// Consulta de revisões (prepared)
$revisao = 0;
try {
    $sql_revisao = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao 
                    FROM ensaio_flangamento 
                    WHERE id = ?";
    $stmt = $dbRelatorios->prepare($sql_revisao);
    $stmt->bind_param("i", $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $total_revisoes = (int) $row['total_revisoes'];
        $max_revisao = $row['max_revisao'] !== null ? (int) $row['max_revisao'] : 0;
        $revisao = ($total_revisoes < 2) ? 0 : ($max_revisao + 1);
    }
} catch (Throwable $e) {
    // Em produção, apenas logue. Aqui, mantemos $revisao = 0.
}

// Mensagem de aviso (opcional)
if (!empty($max_revisao) && $max_revisao > 2) {
    $_SESSION['mensagem'] = "Aviso: O número máximo de revisões é menor que 2. <a href='index.html'>Ir para o index</a>";
}

// ------------------------------------------------------
// Buscar último registro da tabela ensaio_flangamento
// Tenta no DB 'relatorios' primeiro, depois em 'maquinas' (fallback)
$codm = $versao_maquina = $maquina_de_ensaio = $modelo_maquina_de_ensaio = "";
$certificado_cal_maquina = $paquimetro_universal = $certificado_paquimetro = "";
$termohigrometro = $certificado_termohigrometro = "";

$sql = "SELECT 
            CODM,
            versao_maquina,
            maquina_de_ensaio_universal_ensaio_flangamento AS maquina_de_ensaio,
            modelo_maquina_de_ensaio,
            certificado_de_calibracao_maquina_de_ensaio,
            paquimetro_universal,
            certificado_de_calibracao_paquimetro_universal,
            termohigrometro,
            certificado_de_calibracao_termohigrometro
        FROM ensaio_flangamento
        ORDER BY CODM DESC
        LIMIT 1";

try {
    $result = $dbRelatorios->query($sql);
    if (!$result || $result->num_rows === 0) {
        // fallback
        $result = $dbMaquinas->query($sql);
    }
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $codm = $row['CODM'] ?? '';
        $versao_maquina = $row['versao_maquina'] ?? '';
        $maquina_de_ensaio = $row['maquina_de_ensaio'] ?? '';
        $modelo_maquina_de_ensaio = $row['modelo_maquina_de_ensaio'] ?? '';
        $certificado_cal_maquina = $row['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $paquimetro_universal = $row['paquimetro_universal'] ?? '';
        $certificado_paquimetro = $row['certificado_de_calibracao_paquimetro_universal'] ?? '';
        $termohigrometro = $row['termohigrometro'] ?? '';
        $certificado_termohigrometro = $row['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // silencioso, continuar com valores vazios
}

// ------------------------------------------------------
// Agora renderizamos o HTML (apenas saída). Tudo já preparado.
?><!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Ensaio de Flangeamento - Relatório</title>
<link rel="stylesheet" href="style.css">
<style>
/* Copiei/adaptei o CSS moderno que você aprovou */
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
/* pequenos ajustes de layout para fotos */
.file-note{font-size:.9rem;color:var(--muted);margin-top:6px}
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
  <!-- Mensagem de sessão (se houver) -->
  <?php if (!empty($_SESSION['mensagem'])): ?>
    <div class="card" style="border-left:4px solid #f59e0b">
      <?php echo $_SESSION['mensagem']; unset($_SESSION['mensagem']); ?>
    </div>
  <?php endif; ?>

  <form id="pdfForm" method="POST" action="reflangeamento.php" enctype="multipart/form-data">
    <div class="header-relatorio card">
      <h1 class="mb-0">Ensaio de Flangeamento</h1>
      <div class="responsavel">
        <label for="responsavel">Responsável pelo Relatório</label>
        <select id="responsavel" name="responsavel" required>
          <option value="">Selecione um responsável</option>
          <option value="Johnny Pereira">Johnny Pereira</option>
          <option value="Leonardo Martins">Leonardo Martins</option>
          <option value="Jean C. Santos">Jean C. Santos</option>
          <option value="Vinicius Santo">Vinicius Santo</option>
        </select>
      </div>
    </div>

    <section class="card">
      <h2>Informações do Cliente</h2>
      <p class="muted">Versão: <?php echo htmlspecialchars($versao); ?></p>
      <p class="muted">Nome do Cliente: <?php echo htmlspecialchars($cliente); ?></p>
      <p class="muted">Endereço: <?php echo htmlspecialchars($endEmpresa); ?></p>
      <h3>Número de Relatório: <?php echo htmlspecialchars($num_relatorio); ?></h3>
      <h2>Teste Solicitado</h2>
      <p class="muted">Teste(s)/Análise(s) Solicitado(a): Ensaio Flangeamento</p>
    </section>

    <section class="card">
      <h2>Resultados (Fotos)</h2>
      <div class="grid grid-2">
        <div>
          <label>Imagem 1 (Após 1ª etapa)</label>
          <input type="file" name="image1" accept="image/*">
          <div class="file-note">Foto 01: Aspecto visual do corpo de prova após o ensaio de achatamento (1ª Etapa)</div>
        </div>
        <div>
          <label>Imagem 2 (Após 2ª etapa)</label>
          <input type="file" name="image2" accept="image/*">
          <div class="file-note">Foto 02: Aspecto visual do corpo de prova após o ensaio de achatamento (2ª Etapa)</div>
        </div>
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

    <section class="grid grid-2">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr>
              <td>▪ <?php echo htmlspecialchars($maquina_de_ensaio); ?></td>
              <td>Modelo: <?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?></td>
            </tr>
            <tr>
              <td>Certificado de Calibração n°</td>
              <td><?php echo htmlspecialchars($certificado_cal_maquina); ?></td>
            </tr>
            <tr>
              <td>▪ <?php echo htmlspecialchars($paquimetro_universal); ?></td>
              <td></td>
            </tr>
            <tr>
              <td>Certificado de Calibração n°</td>
              <td><?php echo htmlspecialchars($certificado_paquimetro); ?></td>
            </tr>
            <tr>
              <td>▪ <?php echo htmlspecialchars($termohigrometro); ?></td>
              <td></td>
            </tr>
            <tr>
              <td>Certificado de Calibração n°</td>
              <td><?php echo htmlspecialchars($certificado_termohigrometro); ?></td>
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
            <option value="">Selecione o procedimento</option>
            <option value="IT001">IT 001 e IT 005</option>
            <option value="ASTM_E3">ASTM E 3 e ASTM E 112</option>
          </select>
        </div>

        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <option value=" ">Selecione o procedimento: </option>
                            <option value="1">Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 018.</option>
                            <option value="2">ASTM E 10, ASTM E 370 e ASTM E 140</option>
                            <option value="3">3Os resultados obtidos no ensaio(s) e/ou análise(s) apresentados no presente relatório têm significação restrita e se aplicam apenas às amostras ensaiadas/analisadas.</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
          </select>
        </div>
                <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="procedimentInput" name="prioridade2" >
                            <option value=" ">Selecione o procedimento: </option>
                            <option value="1">Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 018.</option>
                            <option value="2">ASTM E 10, ASTM E 370 e ASTM E 140</option>
                            <option value="3">3Os resultados obtidos no ensaio(s) e/ou análise(s) apresentados no presente relatório têm significação restrita e se aplicam apenas às amostras ensaiadas/analisadas.</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                        </select>
        </div>
         <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="procedimentInput" name="prioridade3" >
                            <option value=" ">Selecione o procedimento: </option>
                            <option value="1">Os corpos de prova foram preparados e analisados de acordo com o procedimento interno IT 018.</option>
                            <option value="2">ASTM E 10, ASTM E 370 e ASTM E 140</option>
                            <option value="3">3Os resultados obtidos no ensaio(s) e/ou análise(s) apresentados no presente relatório têm significação restrita e se aplicam apenas às amostras ensaiadas/analisadas.</option>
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

    <input type="hidden" name="num_relatorio" value="<?php echo htmlspecialchars($num_relatorio); ?>">
    <button class="bts" type="submit" name="submit">Cadastrar</button>
  </form>
</main>

</body>
</html>
