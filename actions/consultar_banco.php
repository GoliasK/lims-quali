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
    $table_html .= "<thead><tr>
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
            <th>Ações</th>
          </tr></thead>";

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

        // botões
        if (!$dataSaida) {
            $table_html .= "<td>
                    <form method='POST' action='marcar_entregue.php' style='display:inline;'>
                        <input type='hidden' name='id' value='" . $row["id"] . "'>
                        <button type='submit'>Entregue hoje</button>
                    </form>
                  </td>";
        } else {
            $table_html .= "<td>✔️ Entregue</td>";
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

        if ($page > 1) {
            $pagination_html .= '<a href="#" onclick="carregarRegistros(\'' . $filter_cliente . '\', 1)"><< Primeira</a>';
            $pagination_html .= '<a href="#" onclick="carregarRegistros(\'' . $filter_cliente . '\', ' . ($page - 1) . ')">< Anterior</a>';
        }

        for ($i = ($page - $range); $i < (($page + $range) + 1); $i++) {
            if (($i > 0) && ($i <= $total_pages)) {
                if ($i == $page) {
                    $pagination_html .= '<a href="#" class="active">' . $i . '</a>';
                } else {
                    $pagination_html .= '<a href="#" onclick="carregarRegistros(\'' . $filter_cliente . '\', ' . $i . ')">' . $i . '</a>';
                }
            }
        }

        if ($page < $total_pages) {
            $pagination_html .= '<a href="#" onclick="carregarRegistros(\'' . $filter_cliente . '\', ' . ($page + 1) . ')">Próxima ></a>';
            $pagination_html .= '<a href="#" onclick="carregarRegistros(\'' . $filter_cliente . '\', ' . $total_pages . ')">Última >></a>';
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
