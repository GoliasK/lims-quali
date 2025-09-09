<?php
// Conexão com o banco de dados
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cadastro";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

$filter_cliente = isset($_GET['cliente']) ? $_GET['cliente'] : '';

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

if ($result->num_rows > 0) {
    echo "<table id='tabela'>";
    echo "<thead><tr>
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
        $dataPrevista = !empty($row["data_prevista"]) ? new DateTime($row["data_prevista"]) : null;
        $dataSaida = !empty($row["data_saida"]) ? new DateTime($row["data_saida"]) : null;

        // Definir cor da célula
        $corSaida = "";
if (!$dataSaida) {
    // Ainda não entregue
    if ($dataPrevista && $dataPrevista < $hoje) {
        $corSaida = "style='background-color:#ff9999;'"; // vermelho claro (atrasado e não entregue)
    } else {
        $corSaida = "style='background-color:#eee;'"; // cinza (em andamento, dentro do prazo)
    }
} else {
    // Já entregue
    if ($dataPrevista && $dataSaida > $dataPrevista) {
        $corSaida = "style='background-color:#cc0000; color:#fff;'"; // vermelho escuro (entregue atrasado)
    } else {
        $corSaida = "style='background-color:#fff;'"; // branco (entregue no prazo)
    }
}


        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["versao"] . "</td>";
        echo "<td>" . $row["cliente"] . "</td>";
        echo "<td>" . $row["amostra"] . "</td>";
        echo "<td>" . $row["fornecedor"] . "</td>";
        echo "<td>" . $row["material"] . "</td>";
        echo "<td>" . $row["cliente_id"] . "</td>";
// Converter para formato brasileiro
$dataEntradaBr  = !empty($row["data_entrada"]) ? (new DateTime($row["data_entrada"]))->format("d/m/Y") : "";
$dataPrevistaBr = !empty($row["data_prevista"]) ? (new DateTime($row["data_prevista"]))->format("d/m/Y") : "";
$dataSaidaBr    = $dataSaida ? $dataSaida->format("d/m/Y") : "";

echo "<td>$dataEntradaBr</td>";
echo "<td>$dataPrevistaBr</td>";
echo "<td $corSaida>$dataSaidaBr</td>";


        // Botão de entregue
        if (!$dataSaida) {
            echo "<td>
                    <form method='POST' action='marcar_entregue.php' style='display:inline;'>
                        <input type='hidden' name='id' value='" . $row["id"] . "'>
                        <button type='submit'>Entregue hoje</button>
                    </form>
                    <form method='POST' action='marcar_entregue.php' style='display:inline;'>
                        <input type='hidden' name='id' value='" . $row["id"] . "'>
                        <input type='date' name='data_custom'>
                        <button type='submit'>Salvar</button>
                    </form>
                  </td>";
        } else {
            echo "<td>✔️ Entregue</td>";
        }

        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>Nenhum registro encontrado.</p>";
}

$conn->close();
?>
