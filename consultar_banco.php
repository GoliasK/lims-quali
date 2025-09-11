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
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["versao"] . "</td>";
        echo "<td>" . $row["cliente"] . "</td>";
        echo "<td>" . $row["amostra"] . "</td>";
        echo "<td>" . $row["fornecedor"] . "</td>";
        echo "<td>" . $row["material"] . "</td>";
        echo "<td>" . $row["cliente_id"] . "</td>";
        echo "<td>$dataEntradaBr</td>";
        echo "<td>$dataPrevistaBr</td>";
        echo "<td style='$corSaida'>$dataSaidaBr<br><small>$statusTexto</small></td>";

        // botões
        if (!$dataSaida) {
            echo "<td>
                    <form method='POST' action='marcar_entregue.php' style='display:inline;'>
                        <input type='hidden' name='id' value='" . $row["id"] . "'>
                        <button type='submit'>Entregue hoje</button>
                    </form>
                    <form method='POST' action='marcar_entregue.php' style='display:inline;'>
                        <input type='hidden' name='id' value='" . $row["id"] . "'>
                    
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
