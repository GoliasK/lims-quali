<?php
require_once '../config.php';

// Conexão com o banco de dados
$conn = connectToDatabase('cliente');

// Parâmetros de busca e paginação
$search_term = isset($_GET['search']) ? $_GET['search'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 15;
$offset = ($page - 1) * $records_per_page;

// Subquery para pegar a última versão de cada cliente
$subquery = "SELECT COD_CLIENTE, MAX(versao) AS versao_max FROM clientes GROUP BY COD_CLIENTE";

// Contar o total de registros para a paginação
$count_sql = "SELECT COUNT(*) as total FROM clientes c INNER JOIN ({$subquery}) AS ult ON c.COD_CLIENTE = ult.COD_CLIENTE AND c.versao = ult.versao_max";
if (!empty($search_term)) {
    $count_sql .= " WHERE c.COD LIKE ?";
    $stmt_count = $conn->prepare($count_sql);
    $search_like = "%" . $search_term . "%";
    $stmt_count->bind_param("s", $search_like);
} else {
    $stmt_count = $conn->prepare($count_sql);
}
$stmt_count->execute();
$result_count = $stmt_count->get_result();
$total_records = $result_count->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);

// Buscar os registros para a página atual
$sql = "
    SELECT c.* FROM clientes c
    INNER JOIN ({$subquery}) AS ult ON c.COD_CLIENTE = ult.COD_CLIENTE AND c.versao = ult.versao_max
";
if (!empty($search_term)) {
    $sql .= " WHERE c.COD LIKE ?";
}
$sql .= " ORDER BY c.COD_CLIENTE ASC LIMIT ? OFFSET ?";

$stmt = $conn->prepare($sql);
if (!empty($search_term)) {
    $search_like = "%" . $search_term . "%";
    $stmt->bind_param("sii", $search_like, $records_per_page, $offset);
} else {
    $stmt->bind_param("ii", $records_per_page, $offset);
}

$stmt->execute();
$result = $stmt->get_result();

// Construir a tabela HTML
$table_html = '<table id="tabela">';
$table_html .= '<thead><tr>
    <th>COD_CLIENTE</th>
    <th>COD</th>
    <th>Endereço</th>
    <th>Versão</th>
    <th>Telefone 1</th>
    <th>Telefone 2</th>
    <th>CNPJ</th>
    <th>IE</th>
    <th>Email</th>
</tr></thead>';

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $table_html .= "<tr>";
        $table_html .= "<td>{$row['COD_CLIENTE']}</td>";
        $table_html .= "<td>{$row['COD']}</td>";
        $table_html .= "<td>{$row['Endereco']}</td>";
        $table_html .= "<td>{$row['versao']}</td>";
        $table_html .= "<td>{$row['TELEFONE_1']}</td>";
        $table_html .= "<td>{$row['TELEFONE_2']}</td>";
        $table_html .= "<td>{$row['CNPJ']}</td>";
        $table_html .= "<td>{$row['IE']}</td>";
        $table_html .= "<td>{$row['EMAIL']}</td>";
        $table_html .= "</tr>";
    }
} else {
    $table_html .= "<tr><td colspan='9'>Nenhum cliente encontrado.</td></tr>";
}
$table_html .= "</table>";

// Função para construir a paginação
function build_pagination($page, $total_pages, $search_term) {
    $pagination_html = '';
    if ($total_pages > 1) {
        $pagination_html .= '<div class="pagination">';
        
        $base_url = '?search=' . urlencode($search_term);

        if ($page > 1) {
            $pagination_html .= '<a href="' . $base_url . '&page=1"><< Primeira</a>';
            $pagination_html .= '<a href="' . $base_url . '&page=' . ($page - 1) . '">< Anterior</a>';
        }

        for ($i = max(1, $page - 2); $i <= min($page + 2, $total_pages); $i++) {
            if ($i == $page) {
                $pagination_html .= '<a href="' . $base_url . '&page=' . $i . '" class="active">' . $i . '</a>';
            } else {
                $pagination_html .= '<a href="' . $base_url . '&page=' . $i . '">' . $i . '</a>';
            }
        }

        if ($page < $total_pages) {
            $pagination_html .= '<a href="' . $base_url . '&page=' . ($page + 1) . '">Próxima ></a>';
            $pagination_html .= '<a href="' . $base_url . '&page=' . $total_pages . '">Última >></a>';
        }
        $pagination_html .= '</div>';
    }
    return $pagination_html;
}

$pagination_html = build_pagination($page, $total_pages, $search_term);

$conn->close();

// Retornar JSON
header('Content-Type: application/json');
echo json_encode(['table' => $table_html, 'pagination' => $pagination_html]);
?>
