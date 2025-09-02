<?php
// arquivo: templatedobramento_asme.php  (exemplo de nome)
// SALVE COMO UTF-8 SEM BOM

// --- DEV: mostrar erros (remova em produção) ---
ini_set('display_errors', 1);
error_reporting(E_ALL);

// --- iniciar sessão ANTES de qualquer saída ---
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// --- Conexões ao banco ---
$servername = "localhost";
$username   = "root";
$password   = "";
$port       = 3306;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $dbCadastro   = new mysqli($servername, $username, $password, "cadastro",   $port);
    $dbRelatorios = new mysqli($servername, $username, $password, "relatorios", $port);
    $dbMaterial   = new mysqli($servername, $username, $password, "material",   $port);
    $dbMaquinas   = new mysqli($servername, $username, $password, "maquinas",   $port);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die("Erro de conexão com o banco.");
}

// --- Sessão / fallback ---
$ordem_servico = (int) ($_SESSION['ordem_servico'] ?? 0);
$versao        = $_SESSION['versao']        ?? '';
$cliente       = $_SESSION['cliente']       ?? '';
$endEmpresa    = $_SESSION['END_EMPRESA']   ?? '';
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$dataEntrada   = $_SESSION['data_entrada']  ?? null;
$dataPrevista  = $_SESSION['data_prevista'] ?? null;

// --- gerar número de relatório ---
$ano = date("y");
$cod_teste = 8; // conforme seu arquivo original

// --- buscar a última revisão/ sequencia para a OS ---
$max_revisao = 0;
$max_sequencia = 0;
try {
    $stmt = $dbRelatorios->prepare("SELECT MAX(revisao) AS max_revisao, MAX(sequencia) AS max_sequencia FROM ensaio_dobramento_lateral_asme WHERE id = ?");
    $stmt->bind_param("i", $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $max_revisao   = (int) ($row['max_revisao'] ?? 0);
        $max_sequencia = (int) ($row['max_sequencia'] ?? 0);
    }
} catch (Throwable $e) {
    // log se quiser
}

// --- buscar os dados do registro com a maior sequência (se existir) ---
$ensaio = []; // fallback array
if ($max_sequencia > 0) {
    try {
        $stmt2 = $dbRelatorios->prepare("
            SELECT
                responsavel,
                ensaio_dobramento_lateral_ASME,
                endereco,
                conclusao,
                comentarios,
                procediment,
                prioridade1,
                prioridade2,
                prioridade3,
                prioridade4,
                tipo_dobramento1,
                tipo_dobramento2,
                tipo_dobramento3,
                tipo_dobramento4,
                dlc1, dlc2, dlc3, dlc4,
                `identificação1`  AS identificacao1,
                `identificação2`  AS identificacao2,
                `identificação3`  AS identificacao3,
                `identificação4`  AS identificacao4,
                metal_solda,
                nota,
                revisao
            FROM ensaio_dobramento_lateral_asme
            WHERE id = ? AND sequencia = ?
            LIMIT 1
        ");
        $stmt2->bind_param("ii", $ordem_servico, $max_sequencia);
        $stmt2->execute();
        $res2 = $stmt2->get_result();
        if ($row2 = $res2->fetch_assoc()) {
            $ensaio = $row2;
        }
    } catch (Throwable $e) {
        // silencioso - fallback vazio
        $ensaio = [];
    }
}

// --- decidir revisão a usar (seguindo a lógica anterior: +1 sobre max_revisao) ---
$revisao = ($max_revisao > 0) ? $max_revisao + 1 : 1;
$_SESSION['revisao'] = $revisao;
$num_relatorio = "$ano.$cliente_id.$os.0$cod_teste.R0$revisao";

// --- traduzir códigos de procedimento/prioridade para texto (array para evitar switch repetitivo) ---
$procedures_map = [
    1 => "Preparação das amostras conforme ASME Seção IX Edição 2021 QW-462.2",
    2 => "Realização dos ensaios conforme ASME Seção IX Edição 2021 - QW-161.2; QW-161.3; QW-162 e QW-163.",
    3 => "Procedimento interno IT 007",
    4 => "4",
    5 => "5",
];

$procediment_code = (int)($ensaio['procediment'] ?? 0);
$procediment_text = $procedures_map[$procediment_code] ?? '';

// prioridades
$prioridade_1 = $procedures_map[(int)($ensaio['prioridade1'] ?? 0)] ?? '';
$prioridade_2 = $procedures_map[(int)($ensaio['prioridade2'] ?? 0)] ?? '';
$prioridade_3 = $procedures_map[(int)($ensaio['prioridade3'] ?? 0)] ?? '';
$prioridade_4 = $procedures_map[(int)($ensaio['prioridade4'] ?? 0)] ?? '';

// --- campos individuais com fallback seguro ---
$responsavel = $ensaio['responsavel'] ?? '';
$enderecoRow = $ensaio['endereco'] ?? '';
$conclusao   = $ensaio['conclusao'] ?? '';
$comentarios = $ensaio['comentarios'] ?? '';
$metal_solda = $ensaio['metal_solda'] ?? '';
$nota        = $ensaio['nota'] ?? '';

$tipo_dobramento1 = $ensaio['tipo_dobramento1'] ?? '';
$tipo_dobramento2 = $ensaio['tipo_dobramento2'] ?? '';
$tipo_dobramento3 = $ensaio['tipo_dobramento3'] ?? '';
$tipo_dobramento4 = $ensaio['tipo_dobramento4'] ?? '';

$dlc1 = $ensaio['dlc1'] ?? '';
$dlc2 = $ensaio['dlc2'] ?? '';
$dlc3 = $ensaio['dlc3'] ?? '';
$dlc4 = $ensaio['dlc4'] ?? '';

$ident1 = $ensaio['identificacao1'] ?? '';
$ident2 = $ensaio['identificacao2'] ?? '';
$ident3 = $ensaio['identificacao3'] ?? '';
$ident4 = $ensaio['identificacao4'] ?? '';

// --- buscar dados de "máquinas" (último registro) para preencher a tabela de equipamentos ---
$maquina_de_ensaio = $modelo_maquina_de_ensaio = $certificado_de_calibracao_maquina_de_ensaio = '';
$paquimetro_universal = $certificado_de_calibracao_paquimetro_universal = '';
$termohigrometro = $certificado_de_calibracao_termohigrometro = '';

try {
    $stmt3 = $dbMaquinas->prepare("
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
    ");
    $stmt3->execute();
    $res3 = $stmt3->get_result();
    if ($row3 = $res3->fetch_assoc()) {
        $maquina_de_ensaio = $row3['maquina_de_ensaio_universal_ensaio_dobramento_lateral_ASME'] ?? '';
        $modelo_maquina_de_ensaio = $row3['modelo_maquina_de_ensaio'] ?? '';
        $certificado_de_calibracao_maquina_de_ensaio = $row3['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $paquimetro_universal = $row3['paquimetro_universal'] ?? '';
        $certificado_de_calibracao_paquimetro_universal = $row3['certificado_de_calibracao_paquimetro_universal'] ?? '';
        $termohigrometro = $row3['termohigrometro'] ?? '';
        $certificado_de_calibracao_termohigrometro = $row3['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // nada
}

// --- fim do bloco PHP de preparação --- 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Ensaio de Dobramento - ASME</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="style.css"> 
<style>
:root{
  --bg:#f6f7fb;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e5e7eb;
  --primary:#2563eb;--primary-2:#1e40af;--radius:12px;
  --shadow:0 1px 2px rgba(16,24,40,.08),0 2px 10px rgba(16,24,40,.06);
}
*{box-sizing:border-box} html{scroll-behavior:smooth}
body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--bg);color:var(--text);margin:0;padding:0}
.cabecalho{position:sticky;top:0;background:var(--card);border-bottom:1px solid var(--border);z-index:10}
.cabecalho__menu{max-width:1100px;margin:0 auto;display:flex;gap:10px;padding:10px}
.cabecalho__menu__link{padding:8px 12px;border-radius:8px;text-decoration:none;color:var(--text)}
.cabecalho__menu__link:hover{background:#f1f5f9}
.container{max-width:1100px;margin:24px auto;padding:0 16px}
.card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:18px;margin-bottom:16px}
.header-relatorio{display:flex;justify-content:space-between;align-items:center;gap:12px}
.header-relatorio h1{margin:0;font-size:22px}
.responsavel label{font-size:.9rem;color:var(--muted)}
h2{margin:8px 0 12px;font-size:18px}
.muted{color:var(--muted)}
label{display:block;margin-bottom:6px;color:var(--muted)}
input[type="text"], input[type="number"], select, textarea, input[type="file"]{
  width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:10px;background:#fff;font-size:.95rem
}
textarea{min-height:90px}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.15)}
.grid{display:grid;gap:12px}
.grid-2{grid-template-columns:1fr}
@media(min-width:768px){.grid-2{grid-template-columns:1fr 1fr}}
.table{width:100%;border-collapse:separate;border-spacing:0;font-size:.95rem}
.table thead th{background:#f8fafc;font-weight:600;text-align:left;padding:12px;border-top:1px solid var(--border)}
.table tbody td{padding:12px;border-top:1px solid var(--border);vertical-align:top}
.tabela-titulo{text-align:center;font-weight:600;padding:8px 0}
.bts{background:var(--primary);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer;font-weight:600}
.bts:hover{background:var(--primary-2)}
.small-input{max-width:160px}
.inline-row{display:flex;gap:8px;align-items:center}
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
  <form id="pdfForm" method="POST" action="redobralatasmeedit.php" enctype="multipart/form-data">
    <div class="header-relatorio card">
      <h1>Ensaio de Dobramento - Conforme norma ASME IX</h1>
      <div class="responsavel">
        <label for="responsavel">Responsável pelo Relatório:</label>
        <select id="responsavel" name="responsavel" required>
          <?php if ($responsavel): ?>
            <option value="<?php echo htmlspecialchars($responsavel); ?>"><?php echo htmlspecialchars($responsavel); ?></option>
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
      <h3>Número de Relatório: <?php echo htmlspecialchars($num_relatorio); ?></h3>
      <p class="muted">Endereço: <?php echo htmlspecialchars($endEmpresa); ?></p>

      <label for="metal_solda">Metal de Solda:</label>
      <input type="text" id="metal_solda" name="metal_solda" maxlength="196" required value="<?php echo htmlspecialchars($metal_solda); ?>">
    </section>

    <section class="card">
      <h2>Teste Solicitado</h2>
      <p class="muted">Ensaio de Dobramento - Conforme norma ASME IX</p>

      <h2>Resultados</h2>
      <div class="card" style="padding:12px">
        <table class="table" aria-label="Resultados Dobramento">
          <thead>
            <tr>
              <th>CP's</th>
              <th>Tipo de Dobramento</th>
              <th>Identificação e dimensões das descontinuidades</th>
            </tr>
          </thead>
          <tbody>
            <!-- linha 1 -->
            <tr>
              <td>
                <div class="inline-row">
                  DL <input class="small-input" type="number" id="dlc1" name="dlc1" step="0.001" max="99999.99" min="0" value="<?php echo htmlspecialchars($dlc1); ?>"
                    oninput="if(this.value && this.value>99999.99) this.value=99999.99;">
                </div>
              </td>
              <td><input type="text" id="tipo_dobramento1" name="tipo_dobramento1" maxlength="20" value="<?php echo htmlspecialchars($tipo_dobramento1); ?>"></td>
              <td><input type="text" id="identificação1" name="identificação1" maxlength="30" value="<?php echo htmlspecialchars($ident1); ?>"></td>
            </tr>
            <!-- linha 2 -->
            <tr>
              <td>
                DL <input class="small-input" type="number" id="dlc2" name="dlc2" step="0.001" max="99999.99" min="0" value="<?php echo htmlspecialchars($dlc2); ?>"
                  oninput="if(this.value && this.value>99999.99) this.value=99999.99;">
              </td>
              <td><input type="text" id="tipo_dobramento2" name="tipo_dobramento2" maxlength="20" value="<?php echo htmlspecialchars($tipo_dobramento2); ?>"></td>
              <td><input type="text" id="identificação2" name="identificação2" maxlength="30" value="<?php echo htmlspecialchars($ident2); ?>"></td>
            </tr>
            <!-- linha 3 -->
            <tr>
              <td>
                DL <input class="small-input" type="number" id="dlc3" name="dlc3" step="0.001" max="99999.99" min="0" value="<?php echo htmlspecialchars($dlc3); ?>"
                  oninput="if(this.value && this.value>99999.99) this.value=99999.99;">
              </td>
              <td><input type="text" id="tipo_dobramento3" name="tipo_dobramento3" maxlength="20" value="<?php echo htmlspecialchars($tipo_dobramento3); ?>"></td>
              <td><input type="text" id="identificação3" name="identificação3" maxlength="30" value="<?php echo htmlspecialchars($ident3); ?>"></td>
            </tr>
            <!-- linha 4 -->
            <tr>
              <td>
                DL <input class="small-input" type="number" id="dlc4" name="dlc4" step="0.001" max="99999.99" min="0" value="<?php echo htmlspecialchars($dlc4); ?>"
                  oninput="if(this.value && this.value>99999.99) this.value=99999.99;">
              </td>
              <td><input type="text" id="tipo_dobramento4" name="tipo_dobramento4" maxlength="20" value="<?php echo htmlspecialchars($tipo_dobramento4); ?>"></td>
              <td><input type="text" id="identificação4" name="identificação4" maxlength="30" value="<?php echo htmlspecialchars($ident4); ?>"></td>
            </tr>
          </tbody>
        </table>

        <label for="nota">Nota (a):</label>
        <input type="text" id="nota" name="nota" value="<?php echo htmlspecialchars($nota); ?>">
      </div>
    </section>

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <label for="conclusao">Conclusão:</label>
      <input type="text" id="conclusao" name="conclusao" maxlength="196" value="<?php echo htmlspecialchars($conclusao); ?>">

      <label for="comentarios">Comentários:</label>
      <input type="text" id="comentarios" name="comentarios" maxlength="196" value="<?php echo htmlspecialchars($comentarios); ?>">
    </section>

    <section class="grid grid-2">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr><td>▪ <?php echo htmlspecialchars($maquina_de_ensaio); ?></td><td>Modelo: <?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?></td></tr>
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
            <option value="<?php echo htmlspecialchars($procediment_code); ?>"><?php echo htmlspecialchars($procediment_text); ?></option>
            <option value="1">Preparação - ASME QW-462.2</option>
            <option value="2">Realização - ASME QW-161/QW-162/QW-163</option>
            <option value="3">Procedimento interno IT 007</option>
            <option value="4">4</option>
            <option value="5">5</option>
          </select>
        </div>

        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <option value="<?php echo htmlspecialchars($ensaio['prioridade1'] ?? ''); ?>"><?php echo htmlspecialchars($prioridade_1); ?></option>
            <option value="1">Preparação - ASME QW-462.2</option>
            <option value="2">Realização - ASME QW-161/QW-162/QW-163</option>
            <option value="3">Procedimento interno IT 007</option>
            <option value="4">4</option>
            <option value="5">5</option>
          </select>
        </div>

        <div>
          <label for="prioridade2Input">Prioridade 2</label>
          <select id="prioridade2Input" name="prioridade2">
            <option value="<?php echo htmlspecialchars($ensaio['prioridade2'] ?? ''); ?>"><?php echo htmlspecialchars($prioridade_2); ?></option>
            <option value="1">Preparação - ASME QW-462.2</option>
            <option value="2">Realização - ASME QW-161/QW-162/QW-163</option>
            <option value="3">Procedimento interno IT 007</option>
            <option value="4">4</option>
            <option value="5">5</option>
          </select>
        </div>

        <div>
          <label for="prioridade3Input">Prioridade 3</label>
          <select id="prioridade3Input" name="prioridade3">
            <option value="<?php echo htmlspecialchars($ensaio['prioridade3'] ?? ''); ?>"><?php echo htmlspecialchars($prioridade_3); ?></option>
            <option value="1">Preparação - ASME QW-462.2</option>
            <option value="2">Realização - ASME QW-161/QW-162/QW-163</option>
            <option value="3">Procedimento interno IT 007</option>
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

    <div style="text-align:center;margin-bottom:40px">
      <button class="bts" type="submit" name="submit">Cadastrar</button>
    </div>
  </form>
</main>
</body>
</html>
