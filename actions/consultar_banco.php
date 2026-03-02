<?php
require_once '../config.php';

// Conexão com o banco de dados
$conn = connectToDatabase('cadastro');

$filter_cliente = isset($_GET['cliente']) ? $_GET['cliente'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 20;
$offset = ($page - 1) * $records_per_page;

// Get total number of records
$count_sql = "SELECT COUNT(*) as total FROM amostra";
if (!empty($filter_cliente)) {
    $count_sql .= " WHERE cliente LIKE ?";
    $stmt_count = $conn->prepare($count_sql);
    $search_term = "%" . $filter_cliente . "%";
    $stmt_count->bind_param("s", $search_term);
} else {
    $stmt_count = $conn->prepare($count_sql);
}
$stmt_count->execute();
$result_count = $stmt_count->get_result();
$total_records = $result_count->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

// Get records for the current page
$sql = "SELECT * FROM amostra";
if (!empty($filter_cliente)) {
    $sql .= " WHERE cliente LIKE ?";
}
$sql .= " ORDER BY versao DESC LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
if (!empty($filter_cliente)) {
    $search_term = "%" . $filter_cliente . "%";
    $stmt->bind_param("sii", $search_term, $records_per_page, $offset);
} else {
    $stmt->bind_param("ii", $records_per_page, $offset);
}

$stmt->execute();
$result = $stmt->get_result();

$table_html = '';
if ($result->num_rows > 0) {
    $table_html .= "<table id='tabela'>";
    $table_html .= '<thead>
          <tr>
            <th>O.S.</th>
            <th>Versão</th>
            <th>Cliente</th>
            <th>Amostra</th>
            <th>Fornecedor</th>
            <th>Material</th>
            <th>COD_CLIENTE</th>
            <th>Data de Entrada</th>
            <th>Data Prevista</th>
            <th>Data Real de Saída</th>
            <th class="acoes-column">Ações</th>
          </tr>
          <tr id="filter-row">
            <th><input type="text" onkeyup="filterTable()" placeholder="Filtrar..."></th>
            <th><input type="text" onkeyup="filterTable()" placeholder="Filtrar..."></th>
            <th><input type="text" onkeyup="filterTable()" placeholder="Filtrar..."></th>
            <th><input type="text" onkeyup="filterTable()" placeholder="Filtrar..."></th>
            <th><input type="text" onkeyup="filterTable()" placeholder="Filtrar..."></th>
            <th><input type="text" onkeyup="filterTable()" placeholder="Filtrar..."></th>
            <th><input type="text" onkeyup="filterTable()" placeholder="Filtrar..."></th>
            <th><input type="text" onkeyup="filterTable()" placeholder="Filtrar..."></th>
            <th><input type="text" onkeyup="filterTable()" placeholder="Filtrar..."></th>
            <th><input type="text" onkeyup="filterTable()" placeholder="Filtrar..."></th>
            <th></th>
          </tr>
        </thead>';

    $hoje = new DateTime();

    while ($row = $result->fetch_assoc()) {
        // preparar datas
        $dataPrevista = !empty($row["data_prevista"]) ? new DateTime($row["data_prevista"]) : null;
        $dataSaida    = !empty($row["data_saida"])    ? new DateTime($row["data_saida"])    : null;

        // cores e status
        $statusTexto = "";
        $corSaida    = "background-color:#fff; color:#000;";

        if ($dataSaida && $dataPrevista) {
            // já entregue
            if ($dataSaida <= $dataPrevista) {
                $statusTexto = "Finalizado dentro do prazo";
                $corSaida = "background-color:#22ff00; color:#000;"; // branco
            } else {
                $statusTexto = "Finalizado com atraso";
                $corSaida = "background-color:#000; color:#f00;"; // preto fundo, texto vermelho
            }
        } else {
            // não entregue ainda
            if ($dataPrevista) {
                $horasRestantes = ($dataPrevista->getTimestamp() - $hoje->getTimestamp())/3600;
                if ($horasRestantes > 18) {
                    $statusTexto = "Andamento";
                    $corSaida = "background-color:#ffff55; color:#000;"; // amarelo
                } elseif ($horasRestantes <= 18 && $horasRestantes > 0) {
                    $statusTexto = "Acabando";
                    $corSaida = "background-color:#f00; color:#fff;"; // vermelho
                } else {
                    $statusTexto = "ATRASADO";
                    $corSaida = "background-color:#000; color:#f00;"; // preto fundo, texto vermelho
                }
            }
        }

        // datas em formato brasileiro
        $dataEntradaBr  = !empty($row["data_entrada"]) ? (new DateTime($row["data_entrada"]))->format("d/m/Y") : "";
        $dataPrevistaBr = $dataPrevista ? $dataPrevista->format("d/m/Y") : "";
        $dataSaidaBr    = $dataSaida ? $dataSaida->format("d/m/Y") : "";

        // imprimir linha
        $table_html .= "<tr>";
        $table_html .= "<td>" . $row["id"] . "</td>";
        $table_html .= "<td>" . $row["versao"] . "</td>";
        $table_html .= "<td>" . $row["cliente"] . "</td>";
        $table_html .= "<td>" . $row["amostra"] . "</td>";
        $table_html .= "<td>" . $row["fornecedor"] . "</td>";
        $table_html .= "<td>" . $row["material"] . "</td>";
        $table_html .= "<td>" . $row["cliente_id"] . "</td>";
        $table_html .= "<td>$dataEntradaBr</td>";
        $table_html .= "<td>$dataPrevistaBr</td>";
        $table_html .= "<td style='$corSaida'>$dataSaidaBr<br><small>$statusTexto</small></td>";

        // Ensaios
        $ensaios = [
            'analise_metalografica' => 'Análise Metalográfica',
            'analise_quimica' => 'Análise Química',
            'ensaio_tracao' => 'Ensaio de Tração',
            'ensaio_corrosao_G36' => 'Ensaio de Corrosão G36',
            'ensaio_corrosão_G48' => 'Ensaio de Corrosão G48',
            'ensaio_durezaHV' => 'Ensaio de Dureza HV',
            'impacto_charpy' => 'Impacto Charpy',
            'analise_macrografica' => 'Análise Macrografica',
            'macrografia_ASMED1' => 'Macrografia ASMED1',
            'macrografica_ASME_IX' => 'Macrografia ASME IX',
            'ensaio_achatamento' => 'Ensaio de Achatamento',
            'ensaio_achatamento_reverso' => 'Ensaio de Achatamento Reverso',
            'ensaio_expansao' => 'Ensaio de Expansão',
            'ensaio_dobramento_face_raiz_ASME' => 'Ensaio de Dobramento Face Raiz ASME',
            'ensaio_dobramento_lateral_ASME' => 'Ensaio de Dobramento Lateral ASME',
            'ensaio_durezaHB' => 'Ensaio de Dureza HB',
            'ensaio_durezaHRC' => 'Ensaio de Dureza HRC',
            'ensaio_flangeamento' => 'Ensaio de Flangeamento',
            'camada_endurecida' => 'Camada Endurecida',
            'qualificação' => 'Qualificação',
            'especificacao' => 'Especificação',
            'tratamento_térmico_CPS' => 'Tratamento Térmico CPS',
            'analise_falhas' => 'Análise de Falhas',
            'ensaio_desgaste' => 'Ensaio de Desgaste',
            'ensaio_dobramento_face_raiz_AWSD1' => 'Ensaio de Dobramento Face Raiz AWSD1',
            'ensaio_dobramento_lateral_AWSD1' => 'Ensaio de Dobramento Lateral AWSD1',
            'ensaio_dureza_N133_HV' => 'Ensaio de Dureza N133 HV',
            'ensaio_nick_breack' => 'Ensaio Nick Breack',
            'ensaio_tracao_solda_AWSD1' => 'Ensaio de Tração Solda AWSD1',
            'ensaio_tracao_solda_ASME_IX' => 'Ensaio de Tração Solda ASME IX',
            'teste_de_fratura_ASME_IX' => 'Teste de Fratura ASME IX',
            'teste_fratura_AWS1' => 'Teste Fratura AWS1',
            'medicao_camada_endurecimento' => 'Medição Camada Endurecimento',
            'dureza_de_superficie' => 'Dureza de Superfície',
            'dureza_de_nucleo' => 'Dureza de Núcleo',
            'analise_metalurgica' => 'Análise Metalúrgica',
            'profundidade_de_camada_endurecida' => 'Profundidade de Camada Endurecida',
            'ensaio_corrosao' => 'Ensaio de Corrosão',
            'ensaio_dobramento' => 'Ensaio de Dobramento',
            'ensaio_dimensional' => 'Ensaio Dimensional',
            'salt_spray' => 'Salt Spray',
            'dureza_superficie' => 'Dureza Superfície',
            'dureza_nucleo' => 'Dureza Núcleo',
            'microdureza_hv' => 'Microdureza HV',
            'profundidade_camada' => 'Profundidade Camada',
            'ensaio_tracao_cilindrico' => 'Ensaio de Tração Cilíndrico',
            'ensaio_tracao_seccao' => 'Ensaio de Tração Seccao',
            'ensaio_tracao_especial' => 'Ensaio de Tração Especial',
            'ensaio_impacto_charpy_normal' => 'Ensaio de Impacto Charpy Normal',
            'ensaio_impacto_charpy_subzero' => 'Ensaio de Impacto Charpy Subzero',
            'qualificacao_soldador_rqs' => 'Qualificação Soldador RQS',
            'especificacao_procedimento_eps' => 'Especificação Procedimento EPS',
            'tratamento_termico_alivio_tensoes' => 'Tratamento Térmico Alívio Tensões',
            'ensaio_dimensional_solda' => 'Ensaio Dimensional Solda',
            'ensaio_corrosao_astm_a923a' => 'Ensaio de Corrosão ASTM A923A',
            'ensaio_corrosao_astm_a262a' => 'Ensaio de Corrosão ASTM A262A',
            'ensaio_corrosao_salt_spray_b117' => 'Ensaio de Corrosão Salt Spray B117',
            'ensaio_desgaste_abrasivo_astm_g65' => 'Ensaio de Desgaste Abrasivo ASTM G65',
            'analise_metalurgica_falhas' => 'Análise Metalúrgica Falhas',
        ];

        $ensaios_list_html = '';
        foreach ($ensaios as $coluna => $nome_ensaio) {
            if (isset($row[$coluna]) && $row[$coluna] == 1) { 
                $ensaios_list_html .= '<li>✅ ' . $nome_ensaio . '</li>';
            }
        }

        if (!empty($ensaios_list_html)) {
            $ensaios_html = '<div class="tooltip"><span>Ver Ensaios</span><div class="tooltiptext"><ul class="ensaios-list">' . $ensaios_list_html . '</ul></div></div>';
        } else {
            $ensaios_html = '';
        }

        // botões
        if (!$dataSaida) {
            $table_html .= "<td class='acoes-column'>
                    <input type='date' class='data-saida-input' data-id='" . $row["id"] . "' value='" . date('Y-m-d') . "'>
                    <button class='btn-entregar' data-id='" . $row["id"] . "'>Marcar como Entregue</button>
                    " . $ensaios_html . "
                  </td>";
        } else {
            $table_html .= "<td class='acoes-column'>✔️ Entregue " . $ensaios_html . "</td>";
        }

        $table_html .= "</tr>";
    }

    $table_html .= "</table>";
} else {
    $table_html = "<p>Nenhum registro encontrado.</p>";
}

function build_pagination($page, $total_pages, $filter_cliente) {
    $pagination_html = '';
    if ($total_pages > 1) {
        $pagination_html .= '<div class="pagination">';
        $range = 2;

        $escaped_filter_cliente = htmlspecialchars($filter_cliente, ENT_QUOTES, 'UTF-8');

        if ($page > 1) {
            $pagination_html .= '<a href="#" onclick="carregarClientes(\''. $escaped_filter_cliente . '\', 1)"><< Primeira</a>';
            $pagination_html .= '<a href="#" onclick="carregarClientes(\''. $escaped_filter_cliente . '\', ' . ($page - 1) . ')">< Anterior</a>';
        }

        for ($i = ($page - $range); $i < (($page + $range) + 1); $i++) {
            if (($i > 0) && ($i <= $total_pages)) {
                if ($i == $page) {
                    $pagination_html .= '<a href="#" class="active">' . $i . '</a>';
                } else {
                    $pagination_html .= '<a href="#" onclick="carregarClientes(\''. $escaped_filter_cliente . '\', ' . $i . ')">' . $i . '</a>';
                }
            }
        }

        if ($page < $total_pages) {
            $pagination_html .= '<a href="#" onclick="carregarClientes(\''. $escaped_filter_cliente . '\', ' . ($page + 1) . ')">Próxima ></a>';
            $pagination_html .= '<a href="#" onclick="carregarClientes(\''. $escaped_filter_cliente . '\', ' . $total_pages . ')">Última >></a>';
        }

        $pagination_html .= '</div>';
    }
    return $pagination_html;
} 

$pagination_html = build_pagination($page, $total_pages, $filter_cliente);

$conn->close();

header('Content-Type: application/json');

$response = [
    'table' => $table_html,
    'pagination' => $pagination_html
];

echo json_encode($response);
?>