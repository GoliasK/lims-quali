<?php
// ENSAIO_TRACAO.PHP - Versão refatorada
// Instruções: salve como UTF-8 sem BOM e coloque no servidor.

// Mostrar erros em ambiente de desenvolvimento (remova em produção)
ini_set('display_errors', '1');
error_reporting(E_ALL);

// START SESSION antes de qualquer saída
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// DB config
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_PORT = 3306;

// Ativa relatórios de erro do mysqli (exceções)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Conectar aos bancos necessários
try {
    $dbCadastro   = new mysqli($DB_HOST, $DB_USER, $DB_PASS, 'cadastro',   $DB_PORT);
    $dbRelatorios = new mysqli($DB_HOST, $DB_USER, $DB_PASS, 'relatorios', $DB_PORT);
    $dbMaterial   = new mysqli($DB_HOST, $DB_USER, $DB_PASS, 'material',   $DB_PORT);
    $dbMaquinas   = new mysqli($DB_HOST, $DB_USER, $DB_PASS, 'maquinas',   $DB_PORT);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die('Erro de conexão com o banco de dados.');
}

// Ler valores de sessão com fallback seguro
$ordem_servico = isset($_SESSION['ordem_servico']) ? (int) $_SESSION['ordem_servico'] : 0;
$materialName  = $_SESSION['material'] ?? '';
$versao_sess   = $_SESSION['versao'] ?? '';
$cliente       = $_SESSION['cliente'] ?? '';
$endEmpresa    = $_SESSION['END_EMPRESA'] ?? '';
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$dataEntrada   = $_SESSION['data_entrada'] ?? null;
$dataPrevista  = $_SESSION['data_prevista'] ?? null;

// -------------- Revisão (gera $revisao) ----------------
$revisao = 0;
try {
    $sql_revisao = "SELECT COUNT(*) AS total_revisoes, MAX(revisao) AS max_revisao
                    FROM ensaio_tracao
                    WHERE id = ?";
    $stmt = $dbRelatorios->prepare($sql_revisao);
    $stmt->bind_param('i', $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $total_revisoes = (int)($row['total_revisoes'] ?? 0);
        $max_revisao    = isset($row['max_revisao']) ? (int)$row['max_revisao'] : 0;
        // Lógica: se não há revisão suficiente, usar 0; se já existem, incrementa (conforme sua versão original)
        $revisao = ($total_revisoes <= 1) ? 0 : ($max_revisao + 1);
    }
} catch (Throwable $e) {
    // silencioso - em produção logue em arquivo
    $revisao = 0;
}

// opcional: mensagem de aviso se max_revisao > 2 (preservando sua lógica)
if (isset($max_revisao) && $max_revisao > 2) {
    $_SESSION['mensagem'] = "Aviso: O número máximo de revisões é menor que 2. <a href='index.html'>Ir para o index</a>";
}

// -------------- Ler especificação (min/max) para esta amostra ----------------
$Limite_Resistencia_min = $Limite_Escoamento_min = $Alongamento_min = $Reducao_Area_min = '';
$Limite_Resistencia_max = $Limite_Escoamento_max = $Alongamento_max = $Reducao_Area_max = '';

if (!empty($materialName)) {
    try {
        $stmtSpec = $dbMaterial->prepare(
            "SELECT Limite_Resistencia_min, Limite_Escoamento_min, Alongamento_min, Reducao_Area_min,
                    Limite_Resistencia_max, Limite_Escoamento_max, Alongamento_max, Reducao_Area_max
             FROM especificacao
             WHERE amostra = ?
               AND versao = (SELECT MAX(versao) FROM especificacao WHERE amostra = ?)"
        );
        $stmtSpec->bind_param('ss', $materialName, $materialName);
        $stmtSpec->execute();
        $resSpec = $stmtSpec->get_result();
        if ($r = $resSpec->fetch_assoc()) {
            $Limite_Resistencia_min = $r['Limite_Resistencia_min'] ?? '';
            $Limite_Escoamento_min  = $r['Limite_Escoamento_min'] ?? '';
            $Alongamento_min        = $r['Alongamento_min'] ?? '';
            $Reducao_Area_min       = $r['Reducao_Area_min'] ?? '';
            $Limite_Resistencia_max = $r['Limite_Resistencia_max'] ?? '';
            $Limite_Escoamento_max  = $r['Limite_Escoamento_max'] ?? '';
            $Alongamento_max        = $r['Alongamento_max'] ?? '';
            $Reducao_Area_max       = $r['Reducao_Area_max'] ?? '';
        }
    } catch (Throwable $e) {
        // silencioso (poderia logar)
    }
}

// -------------- Buscar último registro de equipamentos (maquinas) ----------------
$codm = $versao_maquina = $maquina_de_ensaio_universal = $modelo_maquina_de_ensaio =
$certificado_de_calibracao_maquina_de_ensaio = $paquimetro_universal =
$certificado_de_calibracao_paquimetro_universal = $termohigrometro =
$certificado_de_calibracao_termohigrometro = '';

try {
    $sqlEquip = "SELECT CODM, versao_maquina,
                        maquina_de_ensaio_universal_ensaio_tracao,
                        modelo_maquina_de_ensaio,
                        certificado_de_calibracao_maquina_de_ensaio,
                        paquimetro_universal,
                        certificado_de_calibracao_paquimetro_universal,
                        termohigrometro,
                        certificado_de_calibracao_termohigrometro
                 FROM ensaio_tracao
                 ORDER BY CODM DESC
                 LIMIT 1";
    $resEquip = $dbMaquinas->query($sqlEquip);
    if ($resEquip && $resEquip->num_rows > 0) {
        $row = $resEquip->fetch_assoc();
        $codm = $row['CODM'] ?? '';
        $versao_maquina = $row['versao_maquina'] ?? '';
        $maquina_de_ensaio_universal = $row['maquina_de_ensaio_universal_ensaio_tracao'] ?? '';
        $modelo_maquina_de_ensaio = $row['modelo_maquina_de_ensaio'] ?? '';
        $certificado_de_calibracao_maquina_de_ensaio = $row['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
        $paquimetro_universal = $row['paquimetro_universal'] ?? '';
        $certificado_de_calibracao_paquimetro_universal = $row['certificado_de_calibracao_paquimetro_universal'] ?? '';
        $termohigrometro = $row['termohigrometro'] ?? '';
        $certificado_de_calibracao_termohigrometro = $row['certificado_de_calibracao_termohigrometro'] ?? '';
    }
} catch (Throwable $e) {
    // silencioso
}

// -------------- Número do relatório ----------------
$cod_teste = 14;
$ano = date('y');
$num_relatorio = "{$ano}.{$cliente_id}.{$os}.0{$cod_teste}.R0{$revisao}";

?>
<!doctype html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Ensaio de Tração</title>
<link rel="stylesheet" href="style.css">
<style>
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
  input[type=text], input[type=number], select, textarea, input[type=file]{width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:10px;background:#fff}
  textarea{min-height:90px}
  input:focus, select:focus, textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.18)}
  .grid{display:grid;gap:12px}.grid-2{grid-template-columns:1fr}@media(min-width:768px){.grid-2{grid-template-columns:1fr 1fr}}
  .table{width:100%;border-collapse:separate;border-spacing:0;font-size:.95rem;margin-top:12px}
  .table thead th{background:#f8fafc;padding:12px;text-align:left;border:1px solid var(--border)}
  .table tbody td{padding:12px;border:1px solid var(--border);vertical-align:middle}
  .tabela-titulo{text-align:center;font-weight:600;padding:8px 0}
  .bts{background:var(--primary);color:#fff;padding:10px 16px;border-radius:10px;border:none;cursor:pointer}
  .bts:hover{background:var(--primary-2)}
  .apresentacao{background:var(--bg)}
  .small{font-size:.9rem;color:var(--muted)}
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
    <div class="card" style="border-left:4px solid #f59e0b;">
      <?php echo $_SESSION['mensagem']; unset($_SESSION['mensagem']); ?>
    </div>
  <?php endif; ?>

  <form method="post" action="retesticida.php" enctype="multipart/form-data">
    <div class="header-relatorio card">
      <h1 >Ensaio de Tração</h1>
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
      <p class="muted">Versão: <?php echo htmlspecialchars($versao_sess); ?></p>
      <p class="muted">Nome do Cliente: <?php echo htmlspecialchars($cliente); ?></p>
      <p class="muted">Endereço: <?php echo htmlspecialchars($endEmpresa); ?></p>
      <h3>Número de Relatório: <?php echo htmlspecialchars($num_relatorio); ?></h3>
      <h2>Teste Solicitado</h2>
      <p class="muted">Ensaio de Tração</p>
    </section>

    <section class="card">
      <h2>Resultados</h2>
      <table class="table">
        <thead>
          <tr>
            <th></th>
            <th>Limite de Resistência (MPa)</th>
            <th>Limite de Escoamento (MPa)</th>
            <th>Alongamento (%)</th>
            <th>Redução de Área (%)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="small">Especificado (mín.)</td>
            <td><?php echo htmlspecialchars((string)$Limite_Resistencia_min); ?></td>
            <td><?php echo htmlspecialchars((string)$Limite_Escoamento_min); ?></td>
            <td><?php echo htmlspecialchars((string)$Alongamento_min); ?></td>
            <td><?php echo htmlspecialchars((string)$Reducao_Area_min); ?></td>
          </tr>
          <tr>
            <td class="small">Especificado (máx.)</td>
            <td><?php echo htmlspecialchars((string)$Limite_Resistencia_max); ?></td>
            <td><?php echo htmlspecialchars((string)$Limite_Escoamento_max); ?></td>
            <td><?php echo htmlspecialchars((string)$Alongamento_max); ?></td>
            <td><?php echo htmlspecialchars((string)$Reducao_Area_max); ?></td>
          </tr>
          <tr>
            <td class="small">Obtido</td>
            <td>
              <input type="number" name="Limite_Resistencia" id="Limite_Resistencia"
                     placeholder="-" step="0.001" max="9999.99" min="0"
                     oninput="if (this.value>9999.99) this.value = 9999.99;">
            </td>
            <td>
              <input type="number" name="Limite_Escoamento" id="Limite_Escoamento"
                     placeholder="-" step="0.001" max="9999.99" min="0"
                     oninput="if (this.value>9999.99) this.value = 9999.99;">
            </td>
            <td>
              <input type="number" name="Alongamento" id="Alongamento"
                     placeholder="-" step="0.001" max="9999.99" min="0"
                     oninput="if (this.value>9999.99) this.value = 9999.99;">
            </td>
            <td>
              <input type="number" name="Reducao_Area" id="Reducao_Area"
                     placeholder="-" step="0.001" max="9999.99" min="0"
                     oninput="if (this.value>9999.99) this.value = 9999.99;">
            </td>
          </tr>
        </tbody>
      </table>
    </section>

    <section class="card">
      <h2>Conclusão / Observação</h2>
      <div class="grid grid-2">
        <div>
          <label for="conclusao">Conclusão</label>
          <textarea id="conclusao" name="conclusao" maxlength="196"></textarea>
        </div>
        <div>
          <label for="comentarios">Comentários</label>
          <textarea id="comentarios" name="comentarios" maxlength="196"></textarea>
        </div>
      </div>
    </section>

    <section class="grid grid-2">
      <div class="card">
        <div class="tabela-titulo">Equipamentos Utilizados na Realização dos Ensaios</div>
        <table class="table">
          <tbody>
            <tr>
              <td>▪ <?php echo htmlspecialchars($maquina_de_ensaio_universal); ?></td>
              <td>Modelo: <?php echo htmlspecialchars($modelo_maquina_de_ensaio); ?></td>
            </tr>
            <tr>
              <td>Certificado de Calibração n°</td>
              <td><?php echo htmlspecialchars($certificado_de_calibracao_maquina_de_ensaio); ?></td>
            </tr>
            <tr>
              <td>▪ <?php echo htmlspecialchars($paquimetro_universal); ?></td>
              <td><?php echo htmlspecialchars($certificado_de_calibracao_paquimetro_universal); ?></td>
            </tr>
            <tr>
              <td>▪ <?php echo htmlspecialchars($termohigrometro); ?></td>
              <td><?php echo htmlspecialchars($certificado_de_calibracao_termohigrometro); ?></td>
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
            <option value="1">IT 021</option>
            <option value="2">QW-152 / QW-153 (ASME Seção IX)</option>
            <option value="3">QW-462.1(d) (ASME Seção IX)</option>
            <option value="4">Amostragem feita pelo cliente</option>
            <option value="5">IT 001</option>
          </select>
        </div>

        <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="prioridade1Input" name="prioridade1">
            <option value="">Selecione</option>
            <option value="1">IT 021</option>
            <option value="2">QW-152 / QW-153</option>
            <option value="3">QW-462.1(d)</option>
          </select>
        </div>
                <div>
          <label for="prioridade1Input">Prioridade 1</label>
          <select id="procedimentInput" name="prioridade1" >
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
        Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório. Formulário n° QS-LAB-002 Rev.: 00<?php echo htmlspecialchars((string)$revisao); ?>
      </p>
    </section>

    <div style="text-align:center;margin:18px 0;">
      <button class="bts" type="submit" name="submit">Cadastrar</button>
    </div>
  </form>
</main>

</body>
</html>
