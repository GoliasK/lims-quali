<?php
require_once '../config.php';

// Conexão com o banco de dados
$conn = connectToDatabase('material');

$filter_amostra = isset($_GET['amostra']) ? $_GET['amostra'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 10;
$offset = ($page - 1) * $records_per_page;

// Get total number of records
$count_sql = "SELECT COUNT(*) as total FROM especificacao";
if (!empty($filter_amostra)) {
    $count_sql .= " WHERE amostra LIKE ?";
    $stmt_count = $conn->prepare($count_sql);
    $search_term = "%" . $filter_amostra . "%";
    $stmt_count->bind_param("s", $search_term);
} else {
    $stmt_count = $conn->prepare($count_sql);
}
$stmt_count->execute();
$result_count = $stmt_count->get_result();
$total_records = $result_count->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

// Get records for the current page
$sql = "SELECT * FROM especificacao";
if (!empty($filter_amostra)) {
    $sql .= " WHERE amostra LIKE ?";
}
$sql .= " ORDER BY versao DESC LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
if (!empty($filter_amostra)) {
    $search_term = "%" . $filter_amostra . "%";
    $stmt->bind_param("sii", $search_term, $records_per_page, $offset);
} else {
    $stmt->bind_param("ii", $records_per_page, $offset);
}

$stmt->execute();
$result = $stmt->get_result();

$table_html = '';
if ($result->num_rows > 0) {
    $table_html .= "<table id='tabela'>";
    $table_html .= "<thead><tr>
            <th>Amostra</th>
            <th>Fornecedor</th>
            <th>Id</th>
            <th>Versão</th>
            <th>C_min</th>
            <th>Mn</th>
            <th>P</th>  
            <th>S</th>
            <th>Si</th>
            <th>Cr</th>
            <th>Ni</th>
            <th>Mo</th>
            <th>Cu</th>
            <th>N</th>
            <th>Al</th>
            <th>V</th>
            <th>W</th>

            <th>Co</th>
            <th>Ti</th>
            <th>Pb</th>
            <th>B</th>
            <th>Ca</th>
            <th>Mg</th>
            <th>Ce</th>
            <th>Zr</th>
            <th>Ta</th>
            <th>Sn</th>

            <th>Lim_Res</th>
            <th>Lim_Esc</th>
            <th>Alongam</th>
            <th>Red_Are</th>

            <th>Dur_Bri</th>
            <th>Dur_Roc_C</th>
            <th>Dur_Roc_A</th>
            <th>Dur_Vics</th>

            <th>Dur_BriN</th>
            <th>Dur_RocN_C</th>
            <th>Dur_RocN_A</th>
            <th>Dur_VicN</th>

            <th>Dur_BriS</th>
            <th>Dur_RocS_C</th>
            <th>Dur_RocS_A</th>
            <th>Dur_VicS</th>

            <th>Imp_Charpy</th>

            <th>Camada_End</th>

        </tr></thead>";

    while ($row = $result->fetch_assoc()) {
        $table_html .= "<tr>";
        $table_html .= '<td rowspan="2" style="vertical-align: middle; text-align: center;">' . $row['amostra'] . '</td>';
        $table_html .= '<td rowspan="2" style="vertical-align: middle; text-align: center;">' . $row['fornecedor'] . '</td>';
        $table_html .= '<td rowspan="2" style="vertical-align: middle; text-align: center;">' . $row['CODM'] . '</td>';
        $table_html .= '<td rowspan="2" style="vertical-align: middle; text-align: center;">' . $row['versao'] . '</td>';
        $table_html .= '<td>' . $row['C_min'] . '</td>';
        $table_html .= '<td>' . $row["Mn_min"] . '</td>';
        $table_html .= '<td>' . $row["P_min"] . '</td>';
        $table_html .= '<td>' . $row["S_min"] . '</td>';
        $table_html .= '<td>' . $row["Si_min"] . '</td>';
        $table_html .= '<td>' . $row["Cr_min"] . '</td>';
        $table_html .= '<td>' . $row["Ni_min"] . '</td>';
        $table_html .= '<td>' . $row["Mo_min"] . '</td>';
        $table_html .= '<td>' . $row["Cu_min"] . '</td>';
        $table_html .= '<td>' . $row["N_min"] . '</td>';
        $table_html .= '<td>' . $row["Al_min"] . '</td>';
        $table_html .= '<td>' . $row["V_min"] . '</td>';
        $table_html .= '<td>' . $row["W_min"] . '</td>';

        $table_html .= '<td>' . $row["Co_min"] . '</td>';
        $table_html .= '<td>' . $row["Ti_min"] . '</td>';
        $table_html .= '<td>' . $row["Pb_min"] . '</td>';
        $table_html .= '<td>' . $row["B_min"] . '</td>';
        $table_html .= '<td>' . $row["Ca_min"] . '</td>';
        $table_html .= '<td>' . $row["Mg_min"] . '</td>';
        $table_html .= '<td>' . $row["Ce_min"] . '</td>';
        $table_html .= '<td>' . $row["Zr_min"] . '</td>';
        $table_html .= '<td>' . $row["Ta_min"] . '</td>';
        $table_html .= '<td>' . $row["Sn_min"] . '</td>';

        $table_html .= '<td>' . $row["Limite_Resistencia_min"] . '</td>';
        $table_html .= '<td>' . $row["Limite_Escoamento_min"] . '</td>';
        $table_html .= '<td>' . $row["Alongamento_min"] . '</td>';
        $table_html .= '<td>' . $row["Reducao_Area_min"] . '</td>';
        
    $table_html .= '<td>' . $row["Dureza_Brinell_min"] . '</td>';
    $table_html .= '<td>' . $row["Dureza_Rockwell_C_min"] . '</td>';
    $table_html .= '<td>' . $row["Dureza_Rockwell_A_min"] . '</td>';
    $table_html .= '<td>' . $row["Dureza_Vickers_min"] . '</td>';
    $table_html .= '<td>' . $row["Dureza_BrinellN_min"] . '</td>';
    $table_html .= '<td>' . $row["Dureza_RockwellN_C_min"] . '</td>';
    $table_html .= '<td>' . $row["Dureza_RockwellN_A_min"] . '</td>';
    $table_html .= '<td>' . $row["Dureza_VickersN_min"] . '</td>';
    $table_html .= '<td>' . $row["Dureza_BrinellS_min"] . '</td>';
    $table_html .= '<td>' . $row["Dureza_RockwellS_C_min"] . '</td>';
    $table_html .= '<td>' . $row["Dureza_RockwellS_A_min"] . '</td>';
    $table_html .= '<td>' . $row["Dureza_VickersS_min"] . '</td>';
    $table_html .= '<td>' . $row["Impacto_Charpy_min"] . '</td>';
    $table_html .= '<td>' . $row["Camada_Endurecida_min"] . '</td>';


                $table_html .= "</tr>";
        
                // Segunda linha para os valores máximos
                $table_html .= "<tr>";
            
                $table_html .= '<td>' . $row["C_max"] . '</td>';
                $table_html .= '<td>' . $row["Mn_max"] . '</td>';
                $table_html .= '<td>' . $row["P_max"] . '</td>';
                $table_html .= '<td>' . $row["S_max"] . '</td>';
                $table_html .= '<td>' . $row["Si_max"] . '</td>';
                $table_html .= '<td>' . $row["Cr_max"] . '</td>';
                $table_html .= '<td>' . $row["Ni_max"] . '</td>';
                $table_html .= '<td>' . $row["Mo_max"] . '</td>';
                $table_html .= '<td>' . $row["Cu_max"] . '</td>';
                $table_html .= '<td>' . $row["N_max"] . '</td>';
                $table_html .= '<td>' . $row["Al_max"] . '</td>';
                $table_html .= '<td>' . $row["V_max"] . '</td>';
                $table_html .= '<td>' . $row["W_max"] . '</td>';
                $table_html .= '<td>' . $row["Co_max"] . '</td>';
                $table_html .= '<td>' . $row["Ti_max"] . '</td>';
                $table_html .= '<td>' . $row["Pb_max"] . '</td>';
                $table_html .= '<td>' . $row["B_max"] . '</td>';
                $table_html .= '<td>' . $row["Ca_max"] . '</td>';
                $table_html .= '<td>' . $row["Mg_max"] . '</td>';
                $table_html .= '<td>' . $row["Ce_max"] . '</td>';
                $table_html .= '<td>' . $row["Zr_max"] . '</td>';
                $table_html .= '<td>' . $row["Ta_max"] . '</td>';
                $table_html .= '<td>' . $row["Sn_max"] . '</td>';
                

                $table_html .= '<td>' . $row["Limite_Resistencia_max"] . '</td>';
                $table_html .= '<td>' . $row["Limite_Escoamento_max"] . '</td>';
                $table_html .= '<td>' . $row["Alongamento_max"] . '</td>';
                $table_html .= '<td>' . $row["Reducao_Area_max"] . '</td>';
                $table_html .= '<td>' . $row["Dureza_Brinell_max"] . '</td>';
                $table_html .= '<td>' . $row["Dureza_Rockwell_C_max"] . '</td>';
                $table_html .= '<td>' . $row["Dureza_Rockwell_A_max"] . '</td>';
                $table_html .= '<td>' . $row["Dureza_Vickers_max"] . '</td>';
                $table_html .= '<td>' . $row["Dureza_BrinellN_max"] . '</td>';
                $table_html .= '<td>' . $row["Dureza_RockwellN_C_max"] . '</td>';
                $table_html .= '<td>' . $row["Dureza_RockwellN_A_max"] . '</td>';
                $table_html .= '<td>' . $row["Dureza_VickersN_max"] . '</td>';
                $table_html .= '<td>' . $row["Dureza_BrinellS_max"] . '</td>';
                $table_html .= '<td>' . $row["Dureza_RockwellS_C_max"] . '</td>';
                $table_html .= '<td>' . $row["Dureza_RockwellS_A_max"] . '</td>';
                $table_html .= '<td>' . $row["Dureza_VickersS_max"] . '</td>';
                $table_html .= '<td>' . $row["Impacto_Charpy_max"] . '</td>';
                $table_html .= '<td>' . $row["Camada_Endurecida_max"] . '</td>';
                
                
                $table_html .= "</tr>";
    }
    $table_html .= "</table>";
} else {
    $table_html = "<p>Nenhum registro encontrado.</p>";
}

function build_pagination($page, $total_pages, $filter_amostra) {
    $pagination_html = '';
    if ($total_pages > 1) {
        $pagination_html .= '<div class="pagination">';
        $range = 2;

        if ($page > 1) {
            $pagination_html .= '<a href="#" onclick="carregarRegistros(\'' . $filter_amostra . '\', 1)"><< Primeira</a>';
            $pagination_html .= '<a href="#" onclick="carregarRegistros(\'' . $filter_amostra . '\', ' . ($page - 1) . ')">< Anterior</a>';
        }

        for ($i = ($page - $range); $i < (($page + $range) + 1); $i++) {
            if (($i > 0) && ($i <= $total_pages)) {
                if ($i == $page) {
                    $pagination_html .= '<a href="#" class="active">' . $i . '</a>';
                } else {
                    $pagination_html .= '<a href="#" onclick="carregarRegistros(\'' . $filter_amostra . '\', ' . $i . ')">' . $i . '</a>';
                }
            }
        }

        if ($page < $total_pages) {
            $pagination_html .= '<a href="#" onclick="carregarRegistros(\'' . $filter_amostra . '\', ' . ($page + 1) . ')">Próxima ></a>';
            $pagination_html .= '<a href="#" onclick="carregarRegistros(\'' . $filter_amostra . '\', ' . $total_pages . ')">Última >></a>';
        }

        $pagination_html .= '</div>';
    }
    return $pagination_html;
}

$pagination_html = build_pagination($page, $total_pages, $filter_amostra);

$conn->close();

header('Content-Type: application/json');
echo json_encode(['table' => $table_html, 'pagination' => $pagination_html]);
?>
