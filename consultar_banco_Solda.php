<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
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

// Filtro de cliente (se existir)
$filter_cliente = isset($_GET['cliente']) ? $_GET['cliente'] : '';

if (!empty($filter_cliente)) {
    $sql = "SELECT * FROM solda WHERE Cliente LIKE ? ORDER BY versao DESC";
    $stmt = $conn->prepare($sql);
    $search_term = "%" . $filter_cliente . "%";
    $stmt->bind_param("s", $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM solda ORDER BY versao DESC;";
    $result = $conn->query($sql);
}

// Estilos aplicados à tabela


if ($result->num_rows > 0) {
    echo "<table id='tabela'>";
    echo "<thead><tr>
            <th>Ano</th>
            <th>Cod</th>
            <th>Sequência</th>
            <th>Versão</th>
            <th>SQL</th>
            <th>RQL</th>
            <th>Identificação Cupom</th>
            <th>N° do Relatório</th>
            <th>Cliente</th>
            <th>Técnico Responsável</th>
            <th>Observação</th>
            <th>Status Envio</th>
          </tr></thead>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["Ano"] . "</td>";
        echo "<td>" . $row["Cod"] . "</td>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["versao"] . "</td>";
        echo "<td>" . $row["RQS"] . "</td>";
        echo "<td>" . $row["EPS"] . "</td>";
        echo "<td>" . $row["IdentificacaoCupom"] . "</td>";
        echo "<td>" . $row["Sequencia"] . "</td>";
        echo "<td>" . $row["Cliente"] . "</td>";
        echo "<td>" . $row["TecnicoResponsavel"] . "</td>";
        echo "<td>" . $row["Observacao"] . "</td>";
        echo "<td>" . $row["StatusEnvio"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: #fff;'>Nenhum registro encontrado.</p>";
}

$conn->close();
?>
