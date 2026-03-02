<?php
// editar_metais.php - Refatorado
// Este script busca dados de uma OS e versão específicas e exibe um formulário para edição.

require_once __DIR__ . '/../config.php';

// Helpers
function h($s) {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

function render_field($label, $name, $value, $is_readonly = false) {
    $readonly_attr = $is_readonly ? 'readonly' : '';
    echo "<div class='field'>";
    echo "<span>" . h($label) . "</span>";
    echo "<input type='text' name='" . h($name) . "' value='" . h($value) . "' $readonly_attr>";
    echo "</div>";
}

function render_paired_field($base_label, $base_name, $row) {
    echo "<div class='field field--wide'>";
    echo "<span>" . h($base_label) . "</span>";
    echo "<div class='pair'>";
    echo "<input type='text' name='{$base_name}_min' placeholder='Mínimo' value='" . h($row["{$base_name}_min"] ?? '') . "'>";
    echo "<input type='text' name='{$base_name}_max' placeholder='Máximo' value='" . h($row["{$base_name}_max"] ?? '') . "'>";
    echo "</div>";
    echo "</div>";
}

// Obter OS e Versão da URL
$os = $_GET['os'] ?? null;
$versao = $_GET['versao'] ?? null;
$material_data = null;
$message = '';

if (!$os || !$versao) {
    $message = "ID do Material (OS) e a Versão são necessários.";
} else {
    $conn = connectToDatabase('material');
    if ($conn) {
        $stmt = $conn->prepare("SELECT * FROM especificacao WHERE CODM = ? AND versao = ?");
        if ($stmt) {
            $stmt->bind_param('sd', $os, $versao);
            $stmt->execute();
            $result = $stmt->get_result();
            $material_data = $result->fetch_assoc();
            $stmt->close();

            if (!$material_data) {
                $message = "Nenhum material encontrado para o ID " . h($os) . " e Versão " . h($versao) . ". Por favor, verifique o ID e a versão ou <a href='../banco_de_metais.html'>consulte o banco de metais</a>.";
            }
        } else {
            $message = "Erro ao preparar a consulta: " . $conn->error;
        }
        $conn->close();
    } else {
        $message = "Não foi possível conectar ao banco de dados.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Editar Material</title>
<link rel="stylesheet" href="../style.css">
<!-- A CSS está no final do arquivo para priorizar o conteúdo -->
</head>
<body class="apresentacao">

<header class="cabecalho">
  <nav class="cabecalho__menu">
    <a class="cabecalho__menu__link" href="../index.html">Home</a>
    <a class="cabecalho__menu__link" href="../cadastro_cliente.html">Cadastro Cliente</a>
    <a class="cabecalho__menu__link" href="../banco_de_metais.html">Banco de Metais</a>
    <a class="cabecalho__menu__link" href="../editar_metais.html">Editar Metais</a>
    <a class="cabecalho__menu__link" href="../selecionaros.html">Relatórios</a>
  </nav>
</header>

<main class="container">
    <div class="card">
        <h1>Editor de Material</h1>
        <?php if ($message): ?>
            <p class="lead" style="color: #c0392b;"><?= h($message); ?></p>
            <a href="../editar_metais.html" class="bts">Voltar à busca</a>
        <?php elseif ($material_data): ?>
            <p class="lead">Editando material ID <strong><?= h($os) ?></strong>, Versão <strong><?= h($versao) ?></strong>.</p>
            
            <form action="process_edits_metais.php" method="POST">
                <!-- Campos ocultos para identificar o registro a ser atualizado -->
                <input type="hidden" name="CODM" value="<?= h($material_data['CODM']) ?>">
                <input type="hidden" name="versao_original" value="<?= h($material_data['versao']) ?>">

                <div class="tabela-container">
                    <h2>Informações Gerais</h2>
                    <div class="grid-form">
                        <?php
                        render_field('ID (CODM)', 'CODM_display', $material_data['CODM'], true);
                        render_field('Nova Versão', 'versao', number_format((float)$material_data['versao'] + 0.1, 2, '.', ''));
                        render_field('Amostra', 'amostra', $material_data['amostra']);
                        render_field('Fornecedor', 'fornecedor', $material_data['fornecedor']);
                        ?>
                    </div>
                </div>

                <div class="tabela-container">
                    <h2>Composição Química (% peso)</h2>
                    <div class="grid-form">
                        <?php
                        $composicao_fields = ["C","Mn","P","S","Si","Cr","Ni","Mo","Cu","N","Al","V","W","Co","Ti","Pb","B","Ca","Mg","Ce","Zr","Ta","Sn"];
                        foreach ($composicao_fields as $field) {
                            render_paired_field($field, $field, $material_data);
                        }
                        ?>
                    </div>
                </div>

                <div class="tabela-container">
                    <h2>Propriedades Mecânicas (Tração)</h2>
                    <div class="grid-form">
                        <?php
                        $tracao_fields = ["Limite_Resistencia","Limite_Escoamento","Alongamento","Reducao_Area"];
                        foreach ($tracao_fields as $field) {
                            render_paired_field($field, $field, $material_data);
                        }
                        ?>
                    </div>
                </div>

                <div class="tabela-container">
                    <h2>Propriedades Mecânicas (Dureza)</h2>
                    <div class="grid-form">
                        <?php
                        render_paired_field('Dureza Brinell', 'Dureza_Brinell', $material_data);
                        render_paired_field('Dureza Rockwell C', 'Dureza_Rockwell_C', $material_data);
                        render_paired_field('Dureza Rockwell A', 'Dureza_Rockwell_A', $material_data);
                        render_paired_field('Dureza Vickers', 'Dureza_Vickers', $material_data);
                        render_paired_field('Dureza Brinell (Núcleo)', 'Dureza_BrinellN', $material_data);
                        render_paired_field('Dureza Rockwell C (Núcleo)', 'Dureza_RockwellN_C', $material_data);
                        render_paired_field('Dureza Rockwell A (Núcleo)', 'Dureza_RockwellN_A', $material_data);
                        render_paired_field('Dureza Vickers (Núcleo)', 'Dureza_VickersN', $material_data);
                        render_paired_field('Dureza Brinell (Superfície)', 'Dureza_BrinellS', $material_data);
                        render_paired_field('Dureza Rockwell C (Superfície)', 'Dureza_RockwellS_C', $material_data);
                        render_paired_field('Dureza Rockwell A (Superfície)', 'Dureza_RockwellS_A', $material_data);
                        render_paired_field('Dureza Vickers (Superfície)', 'Dureza_VickersS', $material_data);
                        render_paired_field('Impacto Charpy', 'Impacto_Charpy', $material_data);
                        render_paired_field('Camada Endurecida', 'Camada_Endurecida', $material_data);
                        ?>
                    </div>
                </div>

                <button type="submit" class="btn-salvar">Salvar Alterações</button>
            </form>

        <?php endif; ?>
    </div>
</main>

<style>
:root{--primary:#2563eb;--primary-dark:#1e40af;--surface:#fff;--bg:#f8fafc;--border:#e5e7eb;--text:#1f2937;--radius:12px;--shadow:0 4px 12px rgba(0,0,0,.08);}
*{box-sizing:border-box}
body{margin:0;background:var(--bg);color:var(--text);font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;padding:24px;}
.container{max-width:1200px;margin:0 auto;}
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:20px;margin:20px 0;}
.cabecalho{margin-bottom:24px;text-align:center}
.cabecalho__menu__link{color:var(--primary);text-decoration:none;margin:0 10px;font-weight:500;}
.cabecalho__menu__link:hover{color:var(--primary-dark)}
.tabela-container{background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);padding:20px;margin:20px auto;max-width:1100px}
.tabela-container > h2{margin:0 0 14px 0;font-size:1.1rem;font-weight:700;color:var(--primary-dark);padding-bottom:8px;border-bottom:2px solid var(--border)}
.grid-form{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:16px}
.field{grid-column:span 3;display:flex;flex-direction:column;gap:6px;background:#fdfdff;border:1px solid var(--border);border-radius:10px;padding:10px 12px}
.field > span{font-size:.85rem;font-weight:600;color:#374151;}
.field > input{width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:8px;background:#fff;font-size:.95rem;transition:all .2s}
.field > input:focus{outline:none;border-color:#93c5fd;box-shadow:0 0 0 3px rgba(37,99,235,.25)}
.field > input[readonly]{background:#f3f4f6;color:#6b7280;cursor:not-allowed;}
.field--wide{grid-column:span 6}
.field--full{grid-column:span 12}
.pair{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.btn-salvar{display:block;margin:24px auto 0;padding:12px 28px;border:0;border-radius:20px;font-weight:700;color:#fff;cursor:pointer;background:linear-gradient(135deg,var(--primary),#38bdf8);box-shadow:0 6px 16px rgba(37,99,235,.25);transition: all .2s;}
.btn-salvar:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(37,99,235,.3);}
@media (max-width:1100px){.field{grid-column:span 4}}
@media (max-width:900px){.field{grid-column:span 6}}
@media (max-width:600px){body{padding:14px}.field{grid-column:span 12}}
</style>

</body>
</html>