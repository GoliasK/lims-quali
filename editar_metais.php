<?php
// editar_metais.php - refatorado e coeso
// Ajuste o caminho do include se necessário.
require_once __DIR__ . '/conectorM.php'; // espera que este arquivo configure $conn (mysqli)

// Helper para imprimir com segurança
function h($s){ return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

$numeroversao = $_POST['numeroversao'] ?? null;
$especificacao = null;
$metais = null;
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $numeroversao) {
    // Busca a última versão da tabela especificacao (campo CODM igual ao numeroversao)
    $stmt = $conn->prepare("
        SELECT * 
        FROM especificacao 
        WHERE CODM = ? 
        ORDER BY versao DESC 
        LIMIT 1
    ");
    if ($stmt) {
        $stmt->bind_param('s', $numeroversao);
        $stmt->execute();
        $res = $stmt->get_result();
        $especificacao = $res->fetch_assoc();
        $stmt->close();
    } else {
        $message = "Erro na query de especificação: " . $conn->error;
    }
  }

// Não fechamos $conn ainda; a página pode submeter para processamento posterior (process_edits_metais.php)
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Editar Metais</title>
<style>
:root{
  --primary:#2563eb; 
  --primary-dark:#1e40af;
  --surface:#fff;
  --bg:#f8fafc;
  --border:#e5e7eb;
  --text:#1f2937;
  --radius:12px;
  --shadow:0 4px 12px rgba(0,0,0,.08);
}

*{ box-sizing:border-box; }

body{
  margin:0; background:var(--bg);
  color:var(--text); font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;
  padding:24px;
}

.cabecalho{ margin-bottom:24px; text-align:center; }
.cabecalho__menu__link{ color:var(--primary); text-decoration:none; margin:0 10px; }
.cabecalho__menu__link:hover{ color:var(--primary-dark); }

/* cartão/section */
.tabela-container{
  background:var(--surface);
  border:1px solid var(--border);
  border-radius:var(--radius);
  box-shadow:var(--shadow);
  padding:20px;
  margin:20px auto;
  max-width:1100px;
}
.tabela-container > h2{
  margin:0 0 14px 0;
  font-size:1.05rem; font-weight:700; color:var(--primary-dark);
  padding-bottom:6px; border-bottom:2px solid var(--border);
}

/* ===== GRID RESPONSIVO DE 12 COLUNAS ===== */
.grid-form{
  display:grid;
  grid-template-columns: repeat(12, minmax(0, 1fr));
  gap:12px;
}

/* cada campo */
.field{
  grid-column: span 3;              /* 4 campos por linha no desktop */
  display:grid;
  grid-template-rows: auto auto;
  align-items:start;
  background:#fafafa;
  border:1px solid var(--border);
  border-radius:10px;
  padding:10px 12px;
}

/* rótulo (texto) */
.field > span{
  font-size:.85rem; font-weight:600; color:#374151;
  margin-bottom:6px; line-height:1.2;
  overflow-wrap:anywhere;           /* quebra rótulos longos */
  word-break:break-word;
  hyphens:auto;
}

/* input/select */
.field > input,
.field > select,
.field > textarea{
  width:100%;
  min-width:0;                      /* permite encolher no grid */
  max-width:100%;
  padding:10px 12px;
  border:1px solid var(--border);
  border-radius:8px;
  background:#fff;
  font-size:.95rem;
  transition:border-color .2s, box-shadow .2s, background .2s;
}
.field > input:focus,
.field > select:focus,
.field > textarea:focus{
  outline:none;
  border-color:#93c5fd;
  background:#fff;
  box-shadow:0 0 0 3px rgba(37,99,235,.25);
}

/* utilitários de largura */
.field--wide  { grid-column: span 6; }  /* metade da linha */
.field--full  { grid-column: span 12; } /* linha inteira */

/* pares (min/max) lado a lado, opcionais */
.pair{ display:grid; grid-template-columns: 1fr 1fr; gap:10px; }

/* responsividade */
@media (max-width: 1100px){
  .field{ grid-column: span 4; }   /* 3 por linha */
}
@media (max-width: 900px){
  .field{ grid-column: span 6; }   /* 2 por linha */
}
@media (max-width: 600px){
  body{ padding:14px; }
  .tabela-container{ padding:16px; }
  .field{ grid-column: span 12; }  /* 1 por linha no mobile */
}

/* botão salvar */
.btn-salvar{
  display:block; margin:24px auto 0;
  padding:12px 28px; border:0; border-radius:20px;
  font-weight:700; color:#fff; cursor:pointer;
  background:linear-gradient(135deg, var(--primary), #38bdf8);
  box-shadow:0 6px 16px rgba(37,99,235,.25);
}
.btn-salvar:hover{ transform:translateY(-1px); }
</style>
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

<?php
// Inclua o arquivo de conexão com o banco de dados
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verifique se o campo numeroversao foi enviado
    if(isset($_POST['numeroversao'])) {
        // Receba o valor do campo numeroversao do formulário
        $numeroversao = $_POST['numeroversao'];

        $sql = "SELECT * 
        FROM especificacao 
        WHERE versao = (
            SELECT MAX(versao) 
            FROM especificacao 
            WHERE CODM = '$numeroversao'
        );";

       // Executar a consulta SQL usando a conexão previamente estabelecida
       $result = mysqli_query($conn, $sql);
       $conn->close();
       // Verificar se a consulta retornou algum resultado
       if ($result && mysqli_num_rows($result) > 0) {
           // Iterar sobre os resultados da consulta


           while ($row = $result->fetch_assoc()) {


            echo " <style>";
            echo ".tabela-container {";
            echo "    display: inline-block;";
            echo "     margin-right: 20px; /* Margem entre as tabelas */";
            echo "  }";
            echo ".input-group {";
            echo "    display: flex;";
            echo "     align-items: center;";
            echo " }";
            echo " </style>";
            // Iterar sobre os resultados da consulta
// Primeiro bloco de informações gerais
echo "<div class='tabela-container'>";
echo "<h2>Análise ou Ensaios</h2>";
while ($row = $result->fetch_assoc()) {
    echo "<table>";
    echo "<tr><td>CODM:</td><td><input type='text' name='CODM' value='" . $row["CODM"] . "'></td></tr>";
    echo "<tr><td>Versão:</td><td><input type='text' name='versao' value='" . $row["versao"] . "'></td></tr>";
    echo "<tr><td>Amostra:</td><td><input type='text' name='amostra' value='" . $row["amostra"] . "'></td></tr>";
    echo "<tr><td>Fornecedor:</td><td><input type='text' name='fornecedor' value='" . $row["fornecedor"] . "'></td></tr>";
    echo "</table>";
}
echo "</div>";

// Reinicia ponteiro para reutilizar $result
mysqli_data_seek($result, 0);
$row = $result->fetch_assoc();

// Helper para imprimir tabelas de min/max
function renderTabela($titulo, $campos, $row) {
    echo "<div class='tabela-container'>";
    echo "<h2>{$titulo}</h2>";
    echo "<div class='grid-form'>";
    foreach ($campos as $campo) {
        echo "<div class='field'>";
        echo "<span>{$campo} (min)</span>";
        echo "<input type='text' name='{$campo}_min' value='" . h($row["{$campo}_min"] ?? '') . "'>";
        echo "</div>";
        echo "<div class='field'>";
        echo "<span>{$campo} (max)</span>";
        echo "<input type='text' name='{$campo}_max' value='" . h($row["{$campo}_max"] ?? '') . "'>";
        echo "</div>";
    }
    echo "</div>"; // fecha grid-form
    echo "</div>"; // fecha tabela-container
}
echo "<br>";

// Agora você só lista os campos em arrays
renderTabela("Composição (% peso)", [
    "C","Mn","P","S","Si","Cr","Ni","Mo","Cu","N","Al","V","W","Co","Ti","Pb","B","Ca","Mg","Ce","Zr","Ta","Sn"
], $row);

renderTabela("Ensaio de Tração", [
    "Limite_Resistencia","Limite_Escoamento","Alongamento","Reducao_Area"
], $row);

renderTabela("Ensaio de Dureza - Núcleo", [
    "Dureza_Brinell","Dureza_Rockwell_C","Dureza_Rockwell_A","Dureza_Vickers",
    "Dureza_BrinellN","Dureza_RockwellN_C","Dureza_RockwellN_A","Dureza_VickersN"
], $row);

renderTabela("Ensaio de Dureza - Superfície", [
    "Dureza_BrinellS","Dureza_RockwellS_C","Dureza_RockwellS_A","Dureza_VickersS",
    "Impacto_Charpy","Camada_Endurecida"
], $row);
echo "</div>";

}} else {
    // Se o campo numeroversao não foi enviado, exiba uma mensagem de erro
    echo "O campo 'numeroversao' não foi enviado.";
}
} else {
// Se o formulário não foi enviado, exiba uma mensagem de erro
echo "O formulário não foi enviado.";
}}
echo "<input type='hidden' name='numeroversao' value='" . $numeroversao . "'>"; // Adicione um campo oculto para armazenar a versão atual
echo "<br>";
echo "<td><input type='submit' value='Save Changes'></td>"; // Adicionar um botão de envio
echo "</form>"; 

?>
