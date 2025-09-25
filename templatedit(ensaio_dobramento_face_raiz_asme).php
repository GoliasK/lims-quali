<?php
declare(strict_types=1);
// ENSAIO: Ensaio de Dobramento – CSA W47.1-09 (refatorado / moderno)
// --- IMPORTANTE: nenhum output antes do session_start() ---
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Helper para escape de saída
function s($v): string {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE);
}

// ---------- CONFIGURAÇÃO DO BANCO ----------
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_PORT = 3306;

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $dbRel = new mysqli($DB_HOST, $DB_USER, $DB_PASS, 'relatorios', $DB_PORT);
    $dbMachines = new mysqli($DB_HOST, $DB_USER, $DB_PASS, 'maquinas', $DB_PORT);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    // Em produção você deveria logar o erro em arquivo em vez de exibir
    die('Erro ao conectar ao banco de dados.');
}

// ---------- SESSÃO / FALTAS (fallbacks) ----------
$ordem_servico = isset($_SESSION['ordem_servico']) ? (int)$_SESSION['ordem_servico'] : 0;
$versao        = $_SESSION['versao'] ?? '—';
$cliente       = $_SESSION['cliente'] ?? '—';
$END_EMPRESA   = $_SESSION['END_EMPRESA'] ?? '—';
$cliente_id    = str_pad((string)($_SESSION['cliente_id'] ?? 0), 4, "0", STR_PAD_LEFT);
$os            = str_pad((string)($_SESSION['id'] ?? 0), 4, "0", STR_PAD_LEFT);
$data_entrada  = $_SESSION['data_entrada'] ?? null;
$data_prevista = $_SESSION['data_prevista'] ?? null;

// ---------- CALCULAR REVISÃO (MAX + 1) ----------
$revisao = 1;
try {
    $stmt = $dbRel->prepare("SELECT MAX(revisao) AS max_revisao FROM ensaio_dobramento_face_raiz_asme WHERE id = ?");
    $stmt->bind_param('i', $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($row = $res->fetch_assoc()) {
        $max_rev = $row['max_revisao'] ?? null;
        $revisao = ($max_rev !== null) ? ((int)$max_rev + 1) : 1;
    }
    $stmt->close();
} catch (Throwable $e) {
    // mantendo $revisao = 1 em caso de falha
    $revisao = 1;
}

// ---------- BUSCAR ÚLTIMO REGISTRO (se existir) ----------
$record = [];
try {
    $stmt = $dbRel->prepare("SELECT * FROM ensaio_dobramento_face_raiz_asme WHERE id = ? ORDER BY sequencia DESC, revisao DESC LIMIT 1");
    $stmt->bind_param('i', $ordem_servico);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows) {
        $record = $res->fetch_assoc();
    }
    $stmt->close();
} catch (Throwable $e) {
    $record = [];
}

// Normalizar campos (fallbacks e mapeamento de possíveis chaves com acento)
$responsavel = $record['responsavel'] ?? '';
$endereco = $record['endereco'] ?? '';
$conclusao = $record['conclusao'] ?? '';
$comentarios = $record['comentarios'] ?? '';
$procediment = $record['procediment'] ?? '';
$prioridade1 = $record['prioridade1'] ?? '';
$prioridade2 = $record['prioridade2'] ?? '';
$prioridade3 = $record['prioridade3'] ?? '';
$prioridade4 = $record['prioridade4'] ?? '';

$dlc1 = ($record['dlc1'] ?? '') !== '' ? $record['dlc1'] : '-';
$dlc2 = ($record['dlc2'] ?? '') !== '' ? $record['dlc2'] : '-';
$dlc3 = ($record['dlc3'] ?? '') !== '' ? $record['dlc3'] : '-';
$dlc4 = ($record['dlc4'] ?? '') !== '' ? $record['dlc4'] : '-';

$tipo_dobramento1 = $record['tipo_dobramento1'] ?? '';
$tipo_dobramento2 = $record['tipo_dobramento2'] ?? '';
$tipo_dobramento3 = $record['tipo_dobramento3'] ?? '';
$tipo_dobramento4 = $record['tipo_dobramento4'] ?? '';

$altcp1 = ($record['altcp1'] ?? '') !== '' ? $record['altcp1'] : '-';
$altcp2 = ($record['altcp2'] ?? '') !== '' ? $record['altcp2'] : '-';
$altcp3 = ($record['altcp3'] ?? '') !== '' ? $record['altcp3'] : '-';
$altcp4 = ($record['altcp4'] ?? '') !== '' ? $record['altcp4'] : '-';

// identificações (tenta chave com acento e sem)
$identificacao1 = $record['identificação1'] ?? ($record['identificacao1'] ?? '');
$identificacao2 = $record['identificação2'] ?? ($record['identificacao2'] ?? '');
$identificacao3 = $record['identificação3'] ?? ($record['identificacao3'] ?? '');
$identificacao4 = $record['identificação4'] ?? ($record['identificacao4'] ?? '');

$ensaio_flag = $record['ensaio_dobramento_face_raiz_asme'] ?? '';

// ---------- mapear texto das opções (se forem códigos numéricos) ----------
$procediment_ = '';
$prioridade_1 = '';
$prioridade_2 = '';
$prioridade_3 = '';
$prioridade_4 = '';

switch ($procediment) {
   case 1:
       $procediment_ = "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
       break;
   case 2:
       $procediment_ = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
       break;
   case 3:
       $procediment_ = "Procedimento interno IT 002.";
       break;
   case 4:
     $procediment_ ="4.";
       break;
     case 5:
       $procediment_="5.";
   default:
       echo  " ";
       break;
 }
 switch ($prioridade1) {
     case 1:
         $prioridade_1 = "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
         break;
     case 2:
         $prioridade_1 = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
         break;
     case 3:
         $prioridade_1 = "Procedimento interno IT 002.";
         break;
     case 4:
         $prioridade_1 = "4.";
         break;
     case 5:
         $prioridade_1 = "5.";
     default:
         echo " ";
         break;
   }
   switch ($prioridade2) {
     case 1:
         $prioridade_2 =  "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
         break;
     case 2:
         $prioridade_2 =  "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
         break;
     case 3:
         $prioridade_2 =  "Procedimento interno IT 002.";
         break;
     case 4:
         $prioridade_2 = "4.";
         break;
     case 5:
         $prioridade_2 = "5.";
     default:
         echo "";
         break;
   }
   switch ($prioridade3) {
     case 1:
         $prioridade_3 =  "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
         break;
     case 2:
         $prioridade_3 = "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
         break;
     case 3:
         $prioridade_3 = "Procedimento interno IT 002.";
         break;
     case 4:
         $prioridade_3 = "4.";
         break;
     case 5:
         $prioridade_3 = "5.";
     default:
         echo "";
         break;
   }
   switch ($prioridade4) {
     case 1:
         $prioridade_4 =  "Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09.";
         break;
     case 2:
         $prioridade_4 =  "Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09.";
         break;
     case 3:
         $prioridade_4 =  "Procedimento interno IT 002.";
         break;
     case 4:
         $prioridade_4 = "4.";
         break;
     case 5:
         $prioridade_4 = "5.";
     default:
         echo "";
         break;
   }
// ---------- buscar dados de equipamentos (último registro na tabela de máquinas específica) ----------
try {
    $stmt = $dbMachines->prepare("SELECT CODM, versao_maquina, maquina_de_ensaio_universal_ensaio_dobramento_face_raiz_asme, modelo_maquina_de_ensaio, certificado_de_calibracao_maquina_de_ensaio, paquimetro_universal, certificado_de_calibracao_paquimetro_universal, termohigrometro, certificado_de_calibracao_termohigrometro FROM ensaio_dobramento_face_raiz_asme ORDER BY CODM DESC LIMIT 1");
    $stmt->execute();
    $res = $stmt->get_result();
    $mach = $res && $res->num_rows ? $res->fetch_assoc() : [];
    $stmt->close();
} catch (Throwable $e) {
    $mach = [];
}

$maquina_ensaio = $mach['maquina_de_ensaio_universal_ensaio_dobramento_face_raiz_asme'] ?? '';
$modelo_maquina = $mach['modelo_maquina_de_ensaio'] ?? '';
$cert_maquina = $mach['certificado_de_calibracao_maquina_de_ensaio'] ?? '';
$paquimetro_universal = $mach['paquimetro_universal'] ?? '';
$cert_paquimetro = $mach['certificado_de_calibracao_paquimetro_universal'] ?? '';
$termohigrometro = $mach['termohigrometro'] ?? '';
$cert_termohigrometro = $mach['certificado_de_calibracao_termohigrometro'] ?? '';

// ---------- número do relatório ----------
$ano = date('y');
$cod_teste = 7;
$num_relatorio = "{$ano}.{$cliente_id}.{$os}.0{$cod_teste}.R00{$revisao}";

// ---------- HTML (após toda a lógica PHP) ----------
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Ensaio de Dobramento - CSA W47.1-09</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
  <style>
    :root{--bg:#f6f7fb;--card:#fff;--text:#0f172a;--muted:#64748b;--border:#e5e7eb;--primary:#2563eb;--radius:12px;--shadow:0 1px 2px rgba(16,24,40,.08),0 2px 10px rgba(16,24,40,.06);} 
    *{box-sizing:border-box} body{font-family:system-ui, -apple-system, "Segoe UI", Roboto, Arial; background:var(--bg); color:var(--text); margin:0; padding:0 0 60px;} 
    .container{max-width:1100px;margin:20px auto;padding:16px} 
    .cabecalho{position:sticky;top:0;background:var(--card);border-bottom:1px solid var(--border);z-index:20} 
    .cabecalho__menu{max-width:1100px;margin:0 auto;padding:10px 16px;display:flex;gap:8px;flex-wrap:wrap} 
    .cabecalho__menu__link{padding:8px 12px;text-decoration:none;color:var(--text);border-radius:8px} 
    .card{background:var(--card);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:18px;margin-bottom:16px} 
    h1{margin:0 0 8px;font-size:20px} h2{margin:0 0 8px;font-size:18px} 
    .grid{display:grid; gap:12px} .grid-2{grid-template-columns:1fr} @media(min-width:768px){ .grid-2{grid-template-columns:1fr 1fr} } 
    label{display:block;color:var(--muted);font-size:.95rem;margin-bottom:6px} 
    input[type="text"], input[type="number"], select, textarea, input[type="file"]{width:100%;padding:10px;border:1px solid var(--border);border-radius:10px;background:#fff} 
    textarea{min-height:90px} 
    .table{width:100%;border-collapse:collapse;margin-top:12px} 
    .table td,.table th{border:1px solid var(--border);padding:10px} 
    .tabela-titulo{background:#f8fafc;padding:8px;font-weight:600;text-align:center} 
    .bts{background:var(--primary);color:#fff;border:none;padding:10px 16px;border-radius:10px;cursor:pointer} 
    .muted{color:var(--muted)} 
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
      <div class="card" style="border-left:4px solid #f59e0b"><?php echo s($_SESSION['mensagem']); unset($_SESSION['mensagem']);?></div>
    <?php endif; ?>
  
    <form method="post" action="redobrafacasmeedit.php" enctype="multipart/form-data">

      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center">
          <h1>Ensaio de Dobramento – Conforme norma CSA W47.1-09</h1>
          <div style="min-width:220px">
            <label for="responsavel">Responsável pelo Relatório</label>
            <select id="responsavel" name="responsavel" required>
              <option value="<?php echo s($responsavel); ?>"><?php echo s($responsavel ?: 'Selecione um responsável'); ?></option>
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
        <section class="grid" style="margin-top:14px">
          <h2>Informações do Cliente</h2>
          <p class="muted">Versão: <?php echo s($versao); ?></p>
          <p class="muted">Nome do Cliente: <?php echo s($cliente); ?></p>
          <p class="muted">Endereço: <?php echo s($END_EMPRESA); ?></p>
          <h3>Número de Relatório: <?php echo s($num_relatorio); ?></h3>
          <h2>Teste Solicitado</h2>
          <p class="muted">Ensaio de Dobramento – Conforme norma CSA W47.1-09</p>
        
      </div>

      <div class="card">
        <h2>Resultados</h2>
        <table class="table">
          <thead>
            <tr>
              <th>CP's</th>
              <th>Tipo de Dobramento</th>
              <th>Identificação e dimensões das descontinuidades</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>DL <input type="number" id="dlc1" name="dlc1" maxlength="7" value="<?php echo s($dlc1); ?>" step="0.001" max="99999.99" oninput="if(this.value>99999.99)this.value=99999.99; if(this.value<0) this.value='';"></td>
              <td><input type="text" id="tipo_dobramento1" name="tipo_dobramento1" maxlength="20" value="<?php echo s($tipo_dobramento1); ?>"></td>
              <td><input type="text" id="identificacao1" name="identificação1" maxlength="30" value="<?php echo s($identificacao1); ?>"></td>
            </tr>
            <tr>
              <td>DL <input type="number" id="dlc2" name="dlc2" maxlength="7" value="<?php echo s($dlc2); ?>" step="0.001" max="99999.99" oninput="if(this.value>99999.99)this.value=99999.99; if(this.value<0) this.value='';"></td>
              <td><input type="text" id="tipo_dobramento2" name="tipo_dobramento2" maxlength="20" value="<?php echo s($tipo_dobramento2); ?>"></td>
              <td><input type="text" id="identificacao2" name="identificação2" maxlength="30" value="<?php echo s($identificacao2); ?>"></td>
            </tr>
            <tr>
              <td>DL <input type="number" id="dlc3" name="dlc3" maxlength="7" value="<?php echo s($dlc3); ?>" step="0.001" max="99999.99" oninput="if(this.value>99999.99)this.value=99999.99; if(this.value<0) this.value='';"></td>
              <td><input type="text" id="tipo_dobramento3" name="tipo_dobramento3" maxlength="20" value="<?php echo s($tipo_dobramento3); ?>"></td>
              <td><input type="text" id="identificacao3" name="identificação3" maxlength="30" value="<?php echo s($identificacao3); ?>"></td>
            </tr>
            <tr>
              <td>DL <input type="number" id="dlc4" name="dlc4" maxlength="7" value="<?php echo s($dlc4); ?>" step="0.001" max="99999.99" oninput="if(this.value>99999.99)this.value=99999.99; if(this.value<0) this.value='';"></td>
              <td><input type="text" id="tipo_dobramento4" name="tipo_dobramento4" maxlength="20" value="<?php echo s($tipo_dobramento4); ?>"></td>
              <td><input type="text" id="identificacao4" name="identificação4" maxlength="30" value="<?php echo s($identificacao4); ?>"></td>
            </tr>
          </tbody>
        </table>

        <h2 style="margin-top:14px">Conclusão/Observação</h2>
        <label for="conclusao">Conclusão:</label>
        <input type="text" id="conclusao" name="conclusao" maxlength="196" value="<?php echo s($conclusao); ?>">
        <label for="comentarios" style="margin-top:8px">Comentários:</label>
        <input type="text" id="comentarios" name="comentarios" maxlength="196" value="<?php echo s($comentarios); ?>">
      </div>

      <div class="card grid grid-2">
        <div>
          <div class="tabela-titulo">Equipamentos Utilizados</div>
          <table class="table">
            <tbody>
              <tr><td>▪ <?php echo s($maquina_ensaio); ?></td><td>Modelo: <?php echo s($modelo_maquina); ?></td></tr>
              <tr><td>Certificado de Calibração n°</td><td><?php echo s($cert_maquina); ?></td></tr>
              <tr><td>▪ Paquímetro</td><td><?php echo s($paquimetro_universal); ?></td></tr>
              <tr><td>Certificado de Calibração n°</td><td><?php echo s($cert_paquimetro); ?></td></tr>
              <tr><td>▪ Termohigrômetro</td><td><?php echo s($termohigrometro); ?></td></tr>
              <tr><td>Certificado de Calibração n°</td><td><?php echo s($cert_termohigrometro); ?></td></tr>
            </tbody>
          </table>
        </div>

        <div>
          <div class="tabela-titulo">Condições Ambientais</div>
          <table class="table">
            <tbody>
              <tr><td>Temperatura de realização</td><td>22°C</td></tr>
              <tr><td>Condições</td><td><?php echo s($ensaio_flag ?: '-'); ?></td></tr>
              <tr><td>Temperatura (medição)</td><td>22°C</td></tr>
              <tr><td>Umidade</td><td>50%</td></tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <h2>Procedimentos / Métodos</h2>
        <div class="grid grid-2">
          <div>
            <label for="procedimentInput">Procedimento principal</label>
             <td> <select id="procedimentInput" name="procediment" >
                    <option value="<?php echo $procediment; ?>"><?php echo $procediment_; ?></option>
                        <option value="1">Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09;</option>
                        <option value="2">Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09;</option>
                        <option value="3">Procedimento interno IT 002</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
            </select>
          </div>

          <div>
            <label>Prioridade 1</label>
            <select name="prioridade1">
                 <option value="<?php echo $prioridade1; ?>"><?php echo $prioridade_1; ?></option>
                        <option value="1">Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09;</option>
                        <option value="2">Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09;</option>
                        <option value="3">Procedimento interno IT 002</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
            </select>
          </div>

          <div>
            <label>Prioridade 2</label>
            <select name="prioridade2">
            <option value="<?php echo $prioridade2; ?>"><?php echo $prioridade_2; ?></option>
                        <option value="1">Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09;</option>
                        <option value="2">Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09;</option>
                        <option value="3">Procedimento interno IT 002</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
            </select>
          </div>

          <div>
            <label>Prioridade 3</label>
            <select name="prioridade3">
             <option value="<?php echo $prioridade3; ?>"><?php echo $prioridade_3; ?></option>
                        <option value="1">Os corpos de prova foram preparados conforme figura 8 da norma CSA W47.1-09;</option>
                        <option value="2">Os ensaios foram realizados conforme figura 18 da norma CSA W47.1-09;</option>
                        <option value="3">Procedimento interno IT 002</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
            </select>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="tabela-titulo">Datas & Responsáveis Técnicos</div>
        <table class="table">
          <thead>
            <tr><th>Data de Recepção</th><th>Data de Conclusão</th><th>Responsável Técnico 1</th><th>Responsável Técnico 2</th></tr>
          </thead>
          <tbody>
            <tr>
              <td><?php echo $data_entrada ? s(date('d/m/Y', strtotime($data_entrada))) : '-'; ?></td>
              <td><?php echo $data_prevista ? s(date('d/m/Y', strtotime($data_prevista))) : '-'; ?></td>
              <td>Leonardo Martins T.<br><span class="muted">Técnico de Laboratório</span></td>
              <td>Johnny A. Pereira<br><span class="muted">Técnico Responsável</span><br>CREA SP 5063009411</td>
            </tr>
          </tbody>
        </table>

        <p class="muted" style="margin-top:12px">Este Relatório de Ensaio/Análise só deve ser reproduzido completo. Reprodução de partes requer aprovação escrita do Laboratório. Formulário n° QS-LAB-002 Rev.: 00<?php echo s((string)$revisao); ?></p>
      </div>

      <div style="text-align:center;margin-top:10px">
        <button class="bts" type="submit" name="submit">Cadastrar</button>
      </div>

    </form>

  </main>
</body>
</html>
