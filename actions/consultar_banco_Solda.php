<?php
// Configuração de erros para um endpoint de API: não exibir, apenas logar.
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Array para coletar mensagens de debug
$debug = [];
$debug[] = "Iniciando o script actions/consultar_banco_Solda.php";

// Inicializa as variáveis de resposta para garantir que sempre existam
$table_html = "<p>Nenhum dado para exibir.</p>";
$pagination_html = "";

try {
    require_once '../config.php';
    $debug[] = "config.php incluído com sucesso.";

    // Conexão com o banco de dados
    $debug[] = "Tentando conectar ao banco de dados 'cadastro'";
    $conn = connectToDatabase('cadastro');

    // Adicionado para tratar falha de conexão retornando null
    if ($conn === null) {
        throw new Exception("Falha ao conectar ao banco de dados. Verifique as credenciais, o nome do banco e o host no painel da Hostinger.");
    }

    if ($conn) {
        $debug[] = "Conexão com o banco de dados bem-sucedida.";
        if ($conn->connect_error) {
            // Isso não deve acontecer se connectToDatabase tratar os erros, mas é uma boa verificação
            throw new Exception("Erro de conexão explícito: " . $conn->connect_error);
        }
    } else {
        // Se connectToDatabase retornar false/null
        throw new Exception("A função connectToDatabase falhou e não retornou um objeto de conexão.");
    }

    $filter_cliente = isset($_GET['cliente']) ? $_GET['cliente'] : '';
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $records_per_page = 20;
    $offset = ($page - 1) * $records_per_page;
    $debug[] = "Parâmetros recebidos: cliente='{$filter_cliente}', page={$page}";

    // Contar total de registros
    $count_sql = "SELECT COUNT(*) as total FROM solda";
    if (!empty($filter_cliente)) {
        $count_sql .= " WHERE Cliente LIKE ?";
    }
    $stmt_count = $conn->prepare($count_sql);
    if (!$stmt_count) {
        throw new Exception("Falha ao preparar a query de contagem: " . $conn->error);
    }
    if (!empty($filter_cliente)) {
        $search_term = "%" . $filter_cliente . "%";
        $stmt_count->bind_param("s", $search_term);
    }
    $stmt_count->execute();
    $result_count = $stmt_count->get_result();
    $total_records = $result_count->fetch_assoc()['total'];
    $total_pages = ceil($total_records / $records_per_page);
    $debug[] = "Total de registros encontrados: {$total_records}. Total de páginas: {$total_pages}.";

    // Buscar registros para a página atual
    $sql = "SELECT * FROM solda";
    if (!empty($filter_cliente)) {
        $sql .= " WHERE Cliente LIKE ?";
    }
    $sql .= " ORDER BY versao DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Falha ao preparar a query de busca: " . $conn->error);
    }
    if (!empty($filter_cliente)) {
        $search_term = "%" . $filter_cliente . "%";
        $stmt->bind_param("sii", $search_term, $records_per_page, $offset);
    } else {
        $stmt->bind_param("ii", $records_per_page, $offset);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $debug[] = "Query de busca executada. Número de linhas retornadas: " . $result->num_rows;

    if ($result->num_rows > 0) {
        $table_html = "<table id='tabela'>";
        $table_html .= "<thead><tr><th>Ano</th><th>Cod</th><th>Sequência</th><th>Versão</th><th>RQS</th><th>EPS</th><th>Identificação Cupom</th><th>N° do Relatório</th><th>Cliente</th><th>Técnico Responsável</th><th>Observação</th><th>Status Envio</th></tr></thead>";
        while ($row = $result->fetch_assoc()) {
            $table_html .= "<tr>";
            $table_html .= "<td>" . htmlspecialchars($row["Ano"] ?? '') . "</td>";
            $table_html .= "<td>" . htmlspecialchars($row["Cod"] ?? '') . "</td>";
            $table_html .= "<td>" . htmlspecialchars($row["Sequencia"] ?? '') . "</td>";
            $table_html .= "<td>" . htmlspecialchars($row["versao"] ?? '') . "</td>";
            $table_html .= "<td>" . htmlspecialchars($row["RQS"] ?? '') . "</td>";
            $table_html .= "<td>" . htmlspecialchars($row["EPS"] ?? '') . "</td>";
            $table_html .= "<td>" . htmlspecialchars($row["IdentificacaoCupom"] ?? '') . "</td>";
            $table_html .= "<td>" . htmlspecialchars($row["id"] ?? '') . "</td>";
            $table_html .= "<td>" . htmlspecialchars($row["Cliente"] ?? '') . "</td>";
            $table_html .= "<td>" . htmlspecialchars($row["TecnicoResponsavel"] ?? '') . "</td>";
            $table_html .= "<td>" . htmlspecialchars($row["Observacao"] ?? '') . "</td>";
            $table_html .= "<td>" . htmlspecialchars($row["StatusEnvio"] ?? '') . "</td>";
            $table_html .= "</tr>";
        }
        $table_html .= "</table>";
        $debug[] = "Tabela HTML gerada com sucesso.";
    } else {
        $table_html = "<p>Nenhum registro encontrado para os critérios de busca.</p>";
        $debug[] = "Nenhum registro encontrado.";
    }

    function build_pagination($page, $total_pages, $filter_cliente) {
        $pagination_html = '';
        if ($total_pages > 1) {
            $pagination_html .= '<div class="pagination">';
            $range = 2;
            $escaped_filter = htmlspecialchars($filter_cliente, ENT_QUOTES, 'UTF-8');

            if ($page > 1) {
                $pagination_html .= '<a href="#" onclick="carregarRegistros(\''. $escaped_filter . '\', 1)"><< Primeira</a>';
                $pagination_html .= '<a href="#" onclick="carregarRegistros(\''. $escaped_filter . '\', ' . ($page - 1) . ')">< Anterior</a>';
            }
            for ($i = ($page - $range); $i < (($page + $range) + 1); $i++) {
                if (($i > 0) && ($i <= $total_pages)) {
                    if ($i == $page) {
                        $pagination_html .= '<a href="#" class="active">' . $i . '</a>';
                    } else {
                        $pagination_html .= '<a href="#" onclick="carregarRegistros(\''. $escaped_filter . '\', ' . $i . ')">' . $i . '</a>';
                    }
                }
            }
            if ($page < $total_pages) {
                $pagination_html .= '<a href="#" onclick="carregarRegistros(\''. $escaped_filter . '\', ' . ($page + 1) . ')">Próxima ></a>';
                $pagination_html .= '<a href="#" onclick="carregarRegistros(\''. $escaped_filter . '\', ' . $total_pages . ')">Última >></a>';
            }
            $pagination_html .= '</div>';
        }
        return $pagination_html;
    }

    $pagination_html = build_pagination($page, $total_pages, $filter_cliente);
    $debug[] = "Paginação HTML gerada.";

    $conn->close();
    $debug[] = "Conexão com o banco de dados fechada.";

} catch (Exception $e) {
    // Se qualquer erro acontecer, ele será capturado aqui
    $debug[] = "ERRO CAPTURADO: " . $e->getMessage();
    // Garante que o HTML da tabela mostre o erro
    $table_html = "<p>Ocorreu um erro no servidor: " . htmlspecialchars($e->getMessage()) . "</p>";
}

// Prepara a resposta final
$response = [
    'table' => $table_html,
    'pagination' => $pagination_html,
    'debug' => $debug
];

// Envia a resposta como JSON
header('Content-Type: application/json');
echo json_encode($response);
?>