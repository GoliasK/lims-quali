<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Selecionar OS</title>
  <style>
    :root {
      --bg:#d0d1d4; --card:#fff; --text:#0f172a; --muted:#64748b; --border:#e5e7eb;
      --primary:#2563eb; --primary-2:#1e40af; --radius:12px;
      --shadow:0 1px 2px rgba(16,24,40,.08),0 2px 10px rgba(16,24,40,.06);
    }
    *{box-sizing:border-box}
    body {
      font-family: system-ui, Arial, sans-serif;
      background: var(--bg);
      color: var(--text);
      margin: 0;
      line-height: 1.4;
    }
    .cabecalho {
      position: sticky;
      top: 0;
      z-index: 10;
      background: var(--card);
      border-bottom: 1px solid var(--border);
      box-shadow: var(--shadow);
    }
    .cabecalho__menu {
      max-width: 1100px;
      margin: 0 auto;
      padding: 10px 16px;
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .cabecalho__menu__link {
      padding: 8px 12px;
      border-radius: 10px;
      text-decoration: none;
      color: var(--text);
      border: 1px solid transparent;
    }
    .cabecalho__menu__link:hover {
      background: #f1f5f9;
      border-color: var(--border);
    }
    .container {
      max-width: 1100px;
      margin: 24px auto;
      padding: 0 16px;
    }
    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 20px;
      margin-bottom: 16px;
    }
    h1 {
      font-size: 1.6rem;
      margin: 0 0 20px;
    }
    .table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      font-size: .95rem;
    }
    .table thead th {
      background:#f8fafc;
      font-weight:600;
      text-align:left;
      padding:12px;
      border-top:1px solid var(--border);
      border-left:1px solid var(--border);
      border-right:1px solid var(--border);
    }
    .table tbody td {
      padding:12px;
      border-left:1px solid var(--border);
      border-right:1px solid var(--border);
      vertical-align:top;
    }
    .table tbody tr+tr td { border-top:1px solid var(--border) }
    .highlighted-button {
      display:inline-block;
      padding:8px 12px;
      background: var(--primary);
      color:white !important;
      border-radius:8px;
      text-decoration:none;
      font-weight:600;
      transition: background .2s;
    }
    .highlighted-button:hover {
      background: var(--primary-2);
    }
    a.table-link {
      text-decoration: none;
      color: var(--primary);
      font-weight: 500;
    }
    a.table-link:hover {
      text-decoration: underline;
    }
    .info {
      margin-bottom: 10px;
      font-size: 1rem;
      color: var(--muted);
    }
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

<div class="container">
  <div class="card">
    <h1>Selecionar Ordem de Serviço</h1>

<?php
session_start();
$ordem_servico = $_POST['ordem_servico'];
$_SESSION['ordem_servico'] = $ordem_servico;

$servername = "localhost";
$username = "root";
$password = "";
$database = "cadastro";
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("<p class='info'>Erro de conexão: " . $conn->connect_error . "</p>");
}

// Buscar versão da amostra
$sql3 = "SELECT versao FROM amostra WHERE id = '$ordem_servico' ORDER BY versao DESC LIMIT 1";
$result3 = $conn->query($sql3);
$versao = ($result3 && $row3 = $result3->fetch_assoc()) ? $row3["versao"] : "N/A";
echo "<p class='info'>Versão atual: $versao</p>";

// Buscar dados principais da amostra
$stmtc = $conn->prepare("SELECT id, cliente, amostra, material, fornecedor, cliente_id, data_entrada, data_prevista FROM amostra WHERE id=? ORDER BY versao DESC LIMIT 1");
$stmtc->bind_param("i", $ordem_servico);
$stmtc->execute();
$stmtc->bind_result($id, $cliente, $amostra, $material, $fornecedor, $cliente_id, $data_entrada, $data_prevista);
$stmtc->fetch();
$stmtc->close();

// Buscar endereço do cliente
$gonn = new mysqli($servername, $username, $password, "cliente");
$stmt2 = $gonn->prepare("
    SELECT END_EMPRESA FROM clientes 
    WHERE COD_CLIENTE = ? 
      AND versao = (SELECT MAX(versao) FROM clientes WHERE COD_CLIENTE = ?)
");
$stmt2->bind_param("ss", $cliente_id, $cliente_id);
$stmt2->execute();
$result = $stmt2->get_result();
$endereco = ($result && $result->num_rows > 0) ? $result->fetch_assoc()['END_EMPRESA'] : "Endereço não encontrado";

// Salvar na sessão
$_SESSION['id']=$id; $_SESSION['versao']=$versao; $_SESSION['cliente']=$cliente;
$_SESSION['amostra']=$amostra; $_SESSION['fornecedor']=$fornecedor; $_SESSION['material']=$material;
$_SESSION['cliente_id']=$cliente_id; $_SESSION['data_entrada']=$data_entrada; $_SESSION['data_prevista']=$data_prevista;
$_SESSION['END_EMPRESA']=$endereco;

echo "<p class='info'>Endereço: {$_SESSION['END_EMPRESA']}</p>";

// Listar testes
$tiposTeste = ['analise_macrografica', 'analise_metalografica', 'analise_quimica', 'impacto_charpy', 'ensaio_achatamento', 'ensaio_achatamento_reverso', 'ensaio_dobramento_face_raiz_asme', 'ensaio_dobramento_lateral_ASME', 'ensaio_durezaHRC', 'ensaio_durezaHB', 'ensaio_durezaHV', 'ensaio_expansao', 'ensaio_flangamento', 'ensaio_tracao', 'ensaio_tracao_solda_ASME_IX',]; // (mantém igual)
$opcoesDestacadas = ['analise_macrografica', 'analise_metalografica', 'analise_quimica', 'ensaio_durezaHRC', 'ensaio_durezaHB', 'ensaio_durezaHV', 'impacto_charpy', 'ensaio_expansao', 'ensaio_dobramento_face_raiz_asme', 'ensaio_tracao_solda_ASME_IX', 'ensaio_dobramento_lateral_ASME', 'ensaio_flangamento', 'ensaio_achatamento', 'ensaio_tracao', 'ensaio_achatamento_reverso']; // (mantém igual)
$ronn = new mysqli($servername, $username, $password, "relatorios");

echo "<table class='table'><thead><tr><th>Lista de testes</th><th>Estado</th></tr></thead><tbody>";
foreach ($tiposTeste as $tipoTeste) {
    $sql = "SELECT * FROM {$tipoTeste} WHERE id='$ordem_servico' AND {$tipoTeste}>=1 ORDER BY versao DESC LIMIT 1";
    $result = $ronn->query($sql);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $estadoSql = $row['estadoSql'] ?? "N/A";
        $link = "relatorio_teste.php?ordem_servico={$ordem_servico}&tipo_teste={$tipoTeste}";
        if (in_array($tipoTeste, $opcoesDestacadas)) {
            echo "<tr><td><a href='$link' class='highlighted-button'>$tipoTeste</a></td><td>$estadoSql</td></tr>";
        } else {
            echo "<tr><td><a href='$link' class='table-link'>$tipoTeste</a></td><td>$estadoSql</td></tr>";
        }
    }
}
echo "</tbody></table>";

$conn->close();
$ronn->close();
?>
  </div>
</div>

</body>
</html>
