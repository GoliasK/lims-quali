<?php
// Conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cadastro";

// Criar conexão
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Verificar se há um filtro de cliente
$filter_cliente = isset($_GET['cliente']) ? $_GET['cliente'] : '';

// Modificar a query com base no filtro
if (!empty($filter_cliente)) {
    $sql = "SELECT * FROM amostra WHERE cliente LIKE ? ORDER BY versao DESC";
    $stmt = $conn->prepare($sql);
    $search_term = "%" . $filter_cliente . "%";
    $stmt->bind_param("s", $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM amostra ORDER BY versao DESC";
    $result = $conn->query($sql);
}

// Verificar se há resultados
if ($result->num_rows > 0) {
    echo "<style>
    table {
        width: 100%;
        border-collapse: collapse;
        background-color: #1e1e1e;
        color: #eee;
        font-family: Arial, sans-serif;
        margin-top: 20px;
    }
    th, td {
        padding: 10px;
        text-align: center;
        border: 1px solid #444;
        font-size: 14px;
    }
    th {
        background-color: #2a2a2a;
        color:rgb(0, 0, 0);
        font-weight: bold;
        white-space: nowrap;
        text-overflow: ellipsis;
        overflow: hidden;
    }
    tr:nth-child(even) {
        background-color: #2b2b2b;
    }
    tr:hover {
        background-color: #333;
    }
</style>";
    echo "<table id='tabela' border='1'>";
    echo "<tr>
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
          </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["versao"] . "</td>";
        echo "<td>" . $row["cliente"] . "</td>";
        echo "<td>" . $row["amostra"] . "</td>";
        echo "<td>" . $row["fornecedor"] . "</td>";
        echo "<td>" . $row["material"] . "</td>";
        echo "<td>" . $row["cliente_id"] . "</td>";
        echo "<td>" . $row["data_entrada"] . "</td>";
        echo "<td>" . $row["data_prevista"] . "</td>";
        echo "<td>" . $row["data_saida"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>Nenhum registro encontrado.</p>";
}

$conn->close();
?>