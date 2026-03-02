<?php
require_once 'auth_check.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Registro de Amostras</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td, th {
            padding: 8px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            height: 30px;
        }
        th {
            background-color: #f0f0f0;
            font-size: 20px;
            font-weight: bold;
            color: #333;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>

<!-- Formulário de Filtro por Cliente -->
<form method="GET">
    <label for="filter_cliente">Filtrar por Cliente:</label>
    <input type="text" name="filter_cliente" id="filter_cliente" value="<?php echo isset($_GET['filter_cliente']) ? htmlspecialchars($_GET['filter_cliente']) : ''; ?>">
    <button type="submit">Filtrar</button>
</form>

<?php
// Inclui o arquivo de configuração para centralizar as credenciais do banco de dados
require_once '../config.php';

// Conexão com o banco de dados 'cadastro' usando a função do config.php
$conn = connectToDatabase("cadastro");

// Configurações de paginação
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 25; // Número de registros por página
$offset = ($page - 1) * $records_per_page;

// Lógica de filtro
$filter_cliente = isset($_GET['filter_cliente']) ? $_GET['filter_cliente'] : '';
$search_term = "%" . $filter_cliente . "%";

// Obter o número total de registros para a paginação
$total_sql = "SELECT COUNT(*) FROM amostra";
if (!empty($filter_cliente)) {
    $total_sql .= " WHERE cliente LIKE ?";
    $total_stmt = $conn->prepare($total_sql);
    $total_stmt->bind_param("s", $search_term);
} else {
    $total_stmt = $conn->prepare($total_sql);
}
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_records = $total_result->fetch_row()[0];
$total_pages = ceil($total_records / $records_per_page);

// Obter os registros para a página atual
$sql = "SELECT * FROM amostra";
if (!empty($filter_cliente)) {
    $sql .= " WHERE cliente LIKE ?";
}
$sql .= " ORDER BY versao DESC LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
if (!empty($filter_cliente)) {
    // Adicionado 'i' para os tipos de bind_param para LIMIT e OFFSET
    $stmt->bind_param("sii", $search_term, $records_per_page, $offset);
} else {
    $stmt->bind_param("ii", $records_per_page, $offset);
}
$stmt->execute();
$result = $stmt->get_result();

// Verifica se há resultados
if ($result && $result->num_rows > 0) {
    echo "<table>";
    echo "<tr>
        <th>O.S.</th>
        <th>Versão</th>
        <th>Cliente</th>
        <th>Amostra</th>
        <th>Fornecedor</th>
        <th>Material</th>
        <th>COD_CLIENTE</th>
        <th>Analise Falhas</th>
        <th>Analise Macrografica</th>
        <th>Macrografia ASMED1</th>
        <th>Macrografica ASME IX</th>
        <th>Analise Metalografica</th>
        <th>Analise Quimica</th>
        <th>Camada Endurecida</th>
        <th>Impacto Charpy</th>
        <th>Ensaio de Achatamento</th>
        <th>Ensaio de Achatamento Reverso</th>
        <th>Ensaio Corrosao G36</th>
        <th>Ensaio Corrosão G48</th>
        <th>Ensaio de Dobramento Face Raiz AWSD1</th>
        <th>Ensaio de Dobramento Face Raiz ASME</th>
        <th>Ensaio Dobramento Lateral ASME</th>
        <th>Ensaio Dobramento Lateral AWSD1</th>
        <th>Ensaio Desgaste</th>
        <th>Ensaio DurezaHRC</th>
        <th>Ensaio DurezaHB</th>
        <th>Ensaio DurezaHV</th>
        <th>Ensaio DurezaHV N133</th>
        <th>Ensaio Expansao</th>
        <th>Ensaio Flangamento</th>
        <th>Ensaio Nick Breack</th>
        <th>Ensaio Traçâo</th>
        <th>Test de Fratura ASME IX</th>
        <th>Teste Fratura AWS1</th>
        <th>Tratamento Térmico CPS</th>
        <th>Medicao Camada Endurecimento</th>
        <th>Ensaio Traçâo Solda AWSD1</th>
        <th>Ensaio Traçâo Solda ASME IX</th>
        <th>Qualificação de Soldador</th>
        <th>Especificação de Soldador</th>
        <th>Prioridade</th>
        <th>Técnico Responsável</th>
        <th>MES</th>
        <th>Data de Entrada</th>
        <th>Data prevista</th>
        <th>Data real de saida</th>
        <th>Ações</th>
    </tr>";

    $hoje = new DateTime(); // Definir a data de hoje

    while ($row = $result->fetch_assoc()) {
        // preparar datas
        $dataEntrada = !empty($row["data_entrada"]) ? new DateTime($row["data_entrada"]) : null;
        $dataPrevista = !empty($row["data_prevista"]) ? new DateTime($row["data_prevista"]) : null;
        $dataSaida    = !empty($row["data_saida"])    ? new DateTime($row["data_saida"])    : null;

        // cores e status
        $statusTexto = "";
        $corSaida    = "background-color:#fff; color:#000;";

        if ($dataSaida && $dataPrevista) {
            // já entregue
            if ($dataSaida <= $dataPrevista) {
                $statusTexto = "Finalizado dentro do prazo";
                $corSaida = "background-color:#22ff00; color:#000;";
            } else {
                $statusTexto = "Finalizado com atraso";
                $corSaida = "background-color:#000; color:#f00;";
            }
        } else {
            // não entregue ainda
            if ($dataPrevista) {
                $intervalo = $hoje->diff($dataPrevista);
                $diasRestantes = $intervalo->days;
                if ($intervalo->invert) {
                    $statusTexto = "ATRASADO";
                    $corSaida = "background-color:#000; color:#f00;";
                } else {
                    if ($diasRestantes > 1) {
                        $statusTexto = "Andamento";
                        $corSaida = "background-color:#ffff55; color:#000;";
                    } else {
                        $statusTexto = "Acabando";
                        $corSaida = "background-color:#f00; color:#fff;";
                    }
                }
            }
        }

        // datas em formato brasileiro
        $dataEntradaBr  = $dataEntrada ? $dataEntrada->format("d/m/Y") : "";
        $dataPrevistaBr = $dataPrevista ? $dataPrevista->format("d/m/Y") : "";
        $dataSaidaBr    = $dataSaida ? $dataSaida->format("d/m/Y") : "";

        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["versao"] . "</td>";
        echo "<td>" . $row["cliente"] . "</td>";
        echo "<td>" . $row["amostra"] . "</td>";
        echo "<td>" . $row["fornecedor"] . "</td>";
        echo "<td>" . $row["material"] . "</td>";
        echo "<td>" . $row["cliente_id"] . "</td>";
        echo "<td>" . $row["analise_falhas"] . "</td>";
        echo "<td>" . $row["analise_macrografica"] . "</td>";
        echo "<td>" . $row["macrografia_ASMED1"] . "</td>";
        echo "<td>" . $row["macrografica_ASME_IX"] . "</td>";
        echo "<td>" . $row["analise_metalografica"] . "</td>";
        echo "<td>" . $row["analise_quimica"] . "</td>";
        echo "<td>" . $row["camada_endurecida"] . "</td>";
        echo "<td>" . $row["impacto_charpy"] . "</td>";
        echo "<td>" . $row["ensaio_achatamento"] . "</td>";
        echo "<td>" . $row["ensaio_achatamento_reverso"] . "</td>";
        echo "<td>" . $row["ensaio_corrosao_G36"] . "</td>";
        echo "<td>" . $row["ensaio_corrosão_G48"] . "</td>";
        echo "<td>" . $row["ensaio_dobramento_face_raiz_AWSD1"] . "</td>";
        echo "<td>" . $row["ensaio_dobramento_face_raiz_ASME"] . "</td>";
        echo "<td>" . $row["ensaio_dobramento_lateral_ASME"] . "</td>";
        echo "<td>" . $row["ensaio_dobramento_lateral_AWSD1"] . "</td>";
        echo "<td>" . $row["ensaio_desgaste"] . "</td>";
        echo "<td>" . $row["ensaio_durezaHRC"] . "</td>";
        echo "<td>" . $row["ensaio_durezaHB"] . "</td>";
        echo "<td>" . $row["ensaio_durezaHV"] . "</td>";
        echo "<td>" . $row["ensaio_dureza_N133_HV"] . "</td>";
        echo "<td>" . $row["ensaio_expansao"] . "</td>";
        echo "<td>" . ($row["ensaio_flangamento"] ?? '') . "</td>";
        echo "<td>" . $row["ensaio_nick_breack"] . "</td>";
        echo "<td>" . $row["ensaio_tracao"] . "</td>";
        echo "<td>" . $row["teste_de_fratura_ASME_IX"] . "</td>";
        echo "<td>" . $row["teste_fratura_AWS1"] . "</td>";
        echo "<td>" . $row["tratamento_térmico_CPS"] . "</td>";
        echo "<td>" . $row["medicao_camada_endurecimento"] . "</td>";
        echo "<td>" . $row["ensaio_tracao_solda_AWSD1"] . "</td>";
        echo "<td>" . $row["ensaio_tracao_solda_ASME_IX"] . "</td>";
        echo "<td>" . $row["qualificação"] . "</td>";
        echo "<td>" . $row["especificacao"] . "</td>";
        echo "<td>" . $row["prioridade"] . "</td>";
        echo "<td>" . $row["tecnico_responsavel"] . "</td>";
        echo "<td>" . $row["mes"]. "</td>";
        echo "<td>$dataEntradaBr</td>";
        echo "<td>$dataPrevistaBr</td>";
        echo "<td style='$corSaida'>$dataSaidaBr<br><small>$statusTexto</small></td>";

        // botões
        echo "<td>";
        if (!$dataSaida) {
            echo "<form method='POST' action='marcar_entregue.php' style='display:inline;'>
                    <input type='hidden' name='id' value='" . $row["id"] . "'>
                    <button type='submit'>Entregue hoje</button>
                  </form>";
        } else {
            echo "✔️ Entregue";
        }
        echo "</td>";

        echo "</tr>";
    }
    echo "</table>";

    // Links de paginação
    echo "<div class='pagination' style='text-align: center; margin-top: 20px; font-size: 18px;'>";
    $query_params = !empty($filter_cliente) ? "&filter_cliente=" . urlencode($filter_cliente) : "";

    if ($page > 1) {
        echo "<a href='?page=" . ($page - 1) . $query_params . "' style='text-decoration: none; padding: 5px 10px; border: 1px solid #ccc; margin: 2px;'>&laquo; Anterior</a> ";
    }

    // Lógica para mostrar um número limitado de páginas
    $range = 2;
    $start = max(1, $page - $range);
    $end = min($total_pages, $page + $range);

    if ($start > 1) {
        echo "<a href='?page=1" . $query_params . "' style='text-decoration: none; padding: 5px 10px; border: 1px solid #ccc; margin: 2px;'>1</a> ";
        if ($start > 2) {
            echo "<span>...</span> ";
        }
    }

    for ($i = $start; $i <= $end; $i++) {
        if ($i == $page) {
            echo "<strong style='padding: 5px 10px; border: 1px solid #000; background-color: #f0f0f0; margin: 2px;'>$i</strong> ";
        } else {
            echo "<a href='?page=$i" . $query_params . "' style='text-decoration: none; padding: 5px 10px; border: 1px solid #ccc; margin: 2px;'>$i</a> ";
        }
    }

    if ($end < $total_pages) {
        if ($end < $total_pages - 1) {
            echo "<span>...</span> ";
        }
        echo "<a href='?page=$total_pages" . $query_params . "' style='text-decoration: none; padding: 5px 10px; border: 1px solid #ccc; margin: 2px;'>$total_pages</a> ";
    }


    if ($page < $total_pages) {
        echo "<a href='?page=" . ($page + 1) . $query_params . "' style='text-decoration: none; padding: 5px 10px; border: 1px solid #ccc; margin: 2px;'>Próximo &raquo;</a>";
    }
    echo "</div>";

} else {
    echo "<p>Nenhum registro encontrado.</p>";
}

$conn->close();
?>
</body>
</html>
