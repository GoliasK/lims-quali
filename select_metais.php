<?php
// Inclua a lógica de conexão com o banco de dados
require_once 'conector.php';

// Verifica se o termo de pesquisa foi recebido da requisição AJAX
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';


// Crie a consulta SQL para buscar a amostra pelo nome
$sql = "SELECT Id, amostra FROM especificacao";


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

// Obtenha o resultado da consulta
$result = $stmt->get_result();

// Verifique se há resultados retornados pela consulta
if ($result->num_rows > 0) {
    // Se houver resultados, itere sobre cada linha e retorne os itens formatados
    while ($row = $result->fetch_assoc()) {
        echo "<option value='" . $row["id"] . "' data-material-id='" . $row["id"] . "'>" . $row["amostra"] . "</option>";
    }
} else {
    // Se não houver resultados, retorne uma mensagem indicando que nenhum resultado foi encontrado
    echo "<option value=''>Nenhum resultado encontrado</option>";
}

// Feche o statement preparado e a conexão com o banco de dados para liberar recursos
$stmt->close();
$conn->close();
?>
