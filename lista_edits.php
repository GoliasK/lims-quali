<?php
session_start();

// --- Função de conexão ---
function conectarBanco($dbname) {
    $conn = new mysqli("localhost", "root", "", $dbname, 3306);
    if ($conn->connect_error) {
        die("Erro na conexão com $dbname: " . $conn->connect_error);
    }
    return $conn;
}

$ordem_servico = $_POST['ordem_servico'] ?? null;
$_SESSION['ordem_servico'] = $ordem_servico;

// --- Buscar dados principais ---
$connCadastro = conectarBanco("cadastro");
$connCliente  = conectarBanco("cliente");
$connRelatorios = conectarBanco("relatorios");

// Endereço do cliente
$resCliente = $connCliente->query("SELECT Endereco FROM clientes LIMIT 1");
$endereco = ($resCliente && $row = $resCliente->fetch_assoc()) ? $row['Endereco'] : null;

// Versão da amostra
$resVersao = $connCadastro->query("SELECT versao FROM amostra WHERE id='$ordem_servico' ORDER BY versao DESC LIMIT 1");
$versao = ($resVersao && $row = $resVersao->fetch_assoc()) ? $row['versao'] : null;

// Dados completos da amostra
$stmt = $connCadastro->prepare("SELECT id, cliente, amostra, material, cliente_id, data_entrada, data_prevista 
                                FROM amostra WHERE id=? ORDER BY versao DESC LIMIT 1");
$stmt->bind_param("i", $ordem_servico);
$stmt->execute();
$stmt->bind_result($id, $cliente, $amostra, $material, $cliente_id, $data_entrada, $data_prevista);
$stmt->fetch();
$_SESSION = array_merge($_SESSION, compact('versao','id','cliente','amostra','material','cliente_id','data_entrada','data_prevista','endereco'));

// --- Definir os testes ---
$tiposTeste = [
    'analise_macrografica','analise_metalografica','analise_quimica','impacto_charpy',
    'ensaio_achatamento','ensaio_achatamento_reverso','ensaio_dobramento_face_raiz_asme',
    'ensaio_dobramento_lateral_ASME','ensaio_durezaHRC','ensaio_durezaHB','ensaio_durezaHV',
    'ensaio_expansao','ensaio_flangamento','ensaio_tracao','ensaio_tracao_solda_ASME_IX'
];

// --- Buscar estado de cada teste ---
$dadosTestes = [];
foreach ($tiposTeste as $teste) {
    $sqlValor = "SELECT $teste, estadoSql FROM $teste WHERE id='$ordem_servico' ORDER BY versao DESC LIMIT 1";
    $res = $connRelatorios->query($sqlValor);
    if ($res && $row = $res->fetch_assoc()) {
        if (!empty($row[$teste]) && $row[$teste] > 0) {
            $dadosTestes[] = [
                'nome' => $teste,
                'estado' => $row['estadoSql']
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<title>Selecionar Relatório</title>
<style>
body { font-family: Arial, sans-serif; background:#f8f9fa; padding:20px; }
h1 { text-align:center; margin-bottom:20px; }
.container { max-width:1000px; margin:auto; background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
table { width:100%; border-collapse:collapse; }
th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd; }
th { background:#007bff; color:white; }
.status-btn { padding:8px 14px; border-radius:6px; color:white; text-decoration:none; font-weight:bold; transition:0.3s; display:inline-block; }
.status-0 { background:#6c757d; } /* recém-gerado */
.status-1 { background:#ffc107; color:black; } /* pendente */
.status-2 { background:#28a745; } /* finalizada */
.status-btn:hover { opacity:0.8; }
</style>
</head>
<body>
<div class="container">
    <h1>Relatórios da OS <?php echo htmlspecialchars($ordem_servico); ?></h1>
    <p><b>Cliente:</b> <?php echo htmlspecialchars($cliente); ?> — <b>Endereço:</b> <?php echo htmlspecialchars($endereco); ?></p>
    <p><b>Material:</b> <?php echo htmlspecialchars($material); ?> — <b>Versão:</b> <?php echo htmlspecialchars($versao); ?></p>
    <table>
        <tr><th>Tipo de Teste</th><th>Estado</th></tr>
        <?php foreach ($dadosTestes as $t): 
            $estadoClass = "status-".$t['estado']; ?>
            <tr>
                <td><?php echo htmlspecialchars($t['nome']); ?></td>
                <td>
                    <a class="status-btn <?php echo $estadoClass; ?>" 
                       href="relatorio_edits.php?ordem_servico=<?php echo urlencode($ordem_servico); ?>&tipo_teste=<?php echo urlencode($t['nome']); ?>">
                       <?php echo $t['estado']; ?>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
