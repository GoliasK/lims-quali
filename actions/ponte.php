<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "../config.php";

// Conexões específicas para CADA banco
$donn = connectToDatabase("cliente");      // Banco 'cliente'
$fonn = connectToDatabase("cadastro");     // Banco 'cadastro'  
$monn = connectToDatabase("material");     // Banco 'material'
$ronn = connectToDatabase("relatorio");   // Banco 'relatorio'

echo "Script ponte.php iniciado.<br>";

// Pegando os valores de que vem do cadastro
$secreto = $_POST['secreto'] ?? '';
$amostra = $_POST['amostra'] ?? '';
$prioridade = $_POST['prioridade'] ?? '';
$fornecedor = $_POST['fornecedor'] ?? '';
$cliente_id = $_POST['cliente_id'] ?? '';
$tecnico_responsavel = $_POST['tecnico_responsavel'] ?? '';
$material_input = trim($_POST['material'] ?? '');

// --- New Standardized Test Fields ---
$testesPadronizados = [
    'analise_metalografica', 'analise_quimica', 'dureza_superficie', 'dureza_nucleo',
    'microdureza_hv', 'profundidade_camada', 'ensaio_tracao_cilindrico', 'ensaio_tracao_seccao',
    'ensaio_tracao_especial', 'ensaio_impacto_charpy_normal', 'ensaio_impacto_charpy_subzero',
    'analise_macrografica', 'ensaio_achatamento', 'ensaio_achatamento_reverso', 'ensaio_expansao',
    'ensaio_flangeamento', 'ensaio_dobramento', 'qualificacao_soldador_rqs',
    'especificacao_procedimento_eps', 'tratamento_termico_alivio_tensoes',
    'ensaio_dimensional_solda', 'ensaio_corrosao_astm_a923a', 'ensaio_corrosao_astm_a262a',
    'ensaio_corrosao_salt_spray_b117', 'ensaio_desgaste_abrasivo_astm_g65',
    'analise_metalurgica', 'analise_metalurgica_falhas'
];

$testes_post_data = [];
foreach ($testesPadronizados as $teste) {
    $testes_post_data[$teste] = $_POST[$teste] ?? '';
}

// --- Date and Time Setup ---
setlocale(LC_TIME, 'pt_BR.utf-8');
$Ano = date('Y');
$hoje = date('Y-m-d');
$mes = date('F');
$tempo_finalizacao = null;
if ($prioridade == '1') {
    $tempo_finalizacao = date('Y-m-d H:i:s', strtotime('+24 hours'));
} elseif ($prioridade == '2') {
    $tempo_finalizacao = date('Y-m-d H:i:s', strtotime('+48 hours'));
} elseif ($prioridade == '3') {
    $tempo_finalizacao = date('Y-m-d H:i:s', strtotime('+72 hours'));
}
$estadoSql = 0;

// --- Material Logic ---
$materialid = '';
$special_cases = ['NA', 'N/A', 'NAO IDENTIFICADO', 'NÃO IDENTIFICADO'];
if (empty($material_input) || in_array(strtoupper($material_input), $special_cases)) {
    $materialid = 'N/A';
} else {
    $materialid = $material_input;
    // Logic to find or create material
}

// --- Client Logic ---
if (isset($cliente_id) && !empty($cliente_id)) {
    $sql_cliente = "SELECT COD FROM clientes WHERE COD_CLIENTE = ?";
    if ($stmt_cli = $donn->prepare($sql_cliente)) {
        $stmt_cli->bind_param('s', $cliente_id);
        $stmt_cli->execute();
        $result_cli = $stmt_cli->get_result();
        if ($result_cli->num_rows > 0) {
            $cliente = $result_cli->fetch_assoc()['COD'];
        }
        $stmt_cli->close();
    }
} else {
    $cliente = ''; // Ensure $cliente is defined
}


// --- Main Amostra INSERT ---
echo "Buscando último ID da amostra...<br>";
$query_numero_relatorio = "SELECT id FROM amostra ORDER BY id DESC LIMIT 1;";
$result = $fonn->query($query_numero_relatorio);
$row = $result->fetch_assoc();
$sequencia = ($row['id'] ?? 0) + 1;
$versao = ($row['id'] ?? 0) + 1;
echo "Novo ID (sequencia): $sequencia<br>";

$columns = array_merge(
    ['versao', 'id', 'cliente', 'amostra', 'fornecedor', 'material', 'cliente_id', 'prioridade', 'tecnico_responsavel', 'mes', 'data_entrada', 'data_prevista'],
    $testesPadronizados
);
$placeholders = implode(', ', array_fill(0, count($columns), '?'));
$types = str_repeat('s', count($columns));
$sql = "INSERT INTO amostra (" . implode(', ', $columns) . ") VALUES ($placeholders)";

$params = array_merge(
    [$versao, $sequencia, $cliente, $amostra, $fornecedor, $materialid, $cliente_id, $prioridade, $tecnico_responsavel, $mes, $hoje, $tempo_finalizacao],
    array_values($testes_post_data)
);

echo "Preparando o INSERT principal...<br>";
$stmt = $fonn->prepare($sql);

if ($stmt === false) {
    die("ERRO FATAL: A preparação do INSERT principal falhou. Erro do MySQL: " . $fonn->error . "<br>");
}

echo "Associação de parâmetros (bind_param)...<br>";
$stmt->bind_param($types, ...$params);

echo "Executando o INSERT principal...<br>";
if ($stmt->execute() === false) {
    die("ERRO FATAL: A execução do INSERT principal falhou. Erro: " . $stmt->error . "<br>");
}
echo "New record created successfully in 'amostra' table.<br>";
$stmt->close();


// --- Solda Logic ---
if (!empty($testes_post_data['qualificacao_soldador_rqs']) || !empty($testes_post_data['especificacao_procedimento_eps'])) {
    echo "Lógica de solda ativada...<br>";
    // Logic for inserting into 'solda' table
}


// --- Individual Report Tables INSERT ---
echo "Iniciando bloco de inserção de relatórios individuais...<br>";
foreach ($testesPadronizados as $tipoTeste) {
    $valorTeste = $testes_post_data[$tipoTeste];
    if (!empty($valorTeste)) {
        echo "Processando relatório para: $tipoTeste...<br>";
        $tabelaRelatorio = strtolower($tipoTeste);
        $sqlInsert = "INSERT INTO $tabelaRelatorio (id_cod, estadoSql, COD, id, versao, $tipoTeste) VALUES (?,?,?,?,?,?)";
        $stmt2 = $ronn->prepare($sqlInsert);

        if ($stmt2) {
            $stmt2->bind_param("iisisi", $cliente_id, $estadoSql, $cliente, $sequencia, $versao, $valorTeste);
            if ($stmt2->execute()) {
                 echo "Dados inseridos com sucesso na tabela $tabelaRelatorio.<br>";
            } else {
                 echo "Erro ao executar inserção para $tabelaRelatorio: " . $stmt2->error . "<br>";
            }
            $stmt2->close();
        } else {
            echo "ERRO FATAL ao preparar a inserção para a tabela $tabelaRelatorio: " . $ronn->error . "<br>";
        }
    }
}

echo "Fim do script. O redirecionamento está desativado para depuração.<br>";
 header( 'Location: ../cadastro.php?success=1' );

// Close connections
$fonn->close();
$monn->close();
$donn->close();
$ronn->close();
?>