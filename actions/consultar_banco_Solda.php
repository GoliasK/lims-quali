<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php
require_once '../config.php';

// Conexão com o banco de dados
$conn = connectToDatabase('cadastro');

$filter_cliente = isset($_GET['cliente']) ? $_GET['cliente'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$records_per_page = 20;
$offset = ($page - 1) * $records_per_page;

// Get total number of records
$count_sql = "SELECT COUNT(*) as total FROM solda";
if (!empty($filter_cliente)) {
    $count_sql .= " WHERE Cliente LIKE ?";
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
$sql = "SELECT * FROM solda";
if (!empty($filter_cliente)) {
    $sql .= " WHERE Cliente LIKE ?";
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
    $table_html .= "<thead><tr>\n            <th>Ano</th>\n            <th>Cod</th>\n            <th>Sequência</th>\n            <th>Versão</th>\n            <th>SQL</th>\n            <th>RQL</th>\n            <th>Identificação Cupom</th>\n            <th>N° do Relatório</th>\n            <th>Cliente</th>\n            <th>Técnico Responsável</th>\n            <th>Observação</th>\n            <th>Status Envio</th>\n          </tr></thead>";

    while ($row = $result->fetch_assoc()) {
        $table_html .= "<tr>";
        $table_html .= "<td>" . $row["Ano"] . "</td>";
        $table_html .= "<td>" . $row["Cod"] . "</td>";
        $table_html .= "<td>" . $row["id"] . "</td>";
        $table_html .= "<td>" . $row["versao"] . "</td>";
        $table_html .= "<td>" . $row["RQS"] . "</td>";
        $table_html .= "<td>" . $row["EPS"] . "</td>";
        $table_html .= "<td>" . $row["IdentificacaoCupom"] . "</td>";
        $table_html .= "<td>" . $row["Sequencia"] . "</td>";
        $table_html .= "<td>" . $row["Cliente"] . "</td>";
        $table_html .= "<td>" . $row["TecnicoResponsavel"] . "</td>";
        $table_html .= "<td>" . $row["Observacao"] . "</td>";
        $table_html .= "<td>" . $row["StatusEnvio"] . "</td>";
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

        if ($page > 1) {
            $pagination_html .= '<a href="#" onclick="carregarRegistros(\\' . $filter_cliente . '\\', 1)"><< Primeira</a>';
            $pagination_html .= '<a href="#" onclick="carregarRegistros(\\' . $filter_cliente . '\\', ' . ($page - 1) . ')">< Anterior</a>';
        }

        for ($i = ($page - $range); $i < (($page + $range) + 1); $i++) {
            if (($i > 0) && ($i <= $total_pages)) {
                if ($i == $page) {
                    $pagination_html .= '<a href="#" class="active">' . $i . '</a>';
                } else {
                    $pagination_html .= '<a href="#" onclick="carregarRegistros(\\' . $filter_cliente . '\\', ' . $i . ')">' . $i . '</a>';
                }
            }
        }

        if ($page < $total_pages) {
            $pagination_html .= '<a href="#" onclick="carregarRegistros(\\' . $filter_cliente . '\\', ' . ($page + 1) . ')">Próxima ></a>';
            $pagination_html .= '<a href="#" onclick="carregarRegistros(\\' . $filter_cliente . '\\', ' . $total_pages . ')">Última >></a>';
        }

        $pagination_html .= '</div>';
    }
    return $pagination_html;
}

$pagination_html = build_pagination($page, $total_pages, $filter_cliente);

$conn->close();

header('Content-Type: application/json');
echo json_encode(['table' => $table_html, 'pagination' => $pagination_html]);
?>
