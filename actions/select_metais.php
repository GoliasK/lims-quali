

<?php
// Inclua a lógica de conexão com o banco de dados
require_once '../config.php';
$conn = connectToDatabase('material');

// Verifica se o termo de pesquisa foi recebido da requisição AJAX
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';
// Debug - Mostra o valor do termo
echo 'Search Term: ' . $searchTerm;

// Crie a consulta SQL para buscar o material pelo nome
$sql = "SELECT CODM, amostra FROM especificacao";

// Se houver um termo de pesquisa, ajuste a consulta SQL para filtrar os resultados
if (!empty($searchTerm)) {
    $searchTerm = '%' . $searchTerm . '%';
    $sql .= " WHERE amostra LIKE ?";
}

// Prepare a consulta SQL
$stmt = $conn->prepare($sql);

// Se houver um termo de pesquisa, vincule-o à consulta preparada
if (!empty($searchTerm)) {
    $stmt->bind_param('s', $searchTerm);
}

// Execute a consulta SQL
$stmt->execute();
$result = $stmt->get_result();

// Construa a marcação HTML para as opções do dropdown
$options = '';
    while ($row = $result->fetch_assoc()) {
        $options .= "<option value='" . $row["CODM"] . "' data-material-id='" . $row["CODM"] . "'>" . $row["amostra"] . "</option>"; 
}
// Retorne a marcação HTML para o elemento select
echo $options;
?>
