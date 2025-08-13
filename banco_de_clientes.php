<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele, apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<!DOCTYPE html>
<html>
<head>
    <title>Registro Geral de Clientes</title>

</head>
<body>

<h1 class="titulo">Banco de Clientes</h1>


    <!-- Barra de busca -->
    <form class="barra-pesquisa-minimalista" onsubmit="return false;">
        <span class="icone-lupa">🔍</span>
        <input type="text" id="filtro" placeholder="Buscar cliente...">
        <div id="dropdown-sugestoes" class="dropdown-sugestoes"></div>

    </form>

<?php
echo '<table id="tabela">';
echo '<thead><tr>
    <th>COD_CLIENTE</th>
    <th>Endereco</th>
    <th>COD</th>
    <th>Versão</th>
    <th>TELEFONE_1</th>
    <th>TELEFONE_2</th>
    <th>TELEFONE_3</th>
    <th>TELEFONE_4</th>
    <th>CNPJ</th>
    <th>IE</th>
    <th>EMAIL</th>
    <th>END_EMPRESA</th>
    <th>END_CORRESPONDENCIA</th>
</tr></thead>';

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cliente";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Pega apenas a última versão de cada cliente
$sql = "
    SELECT * FROM clientes c
    INNER JOIN (
        SELECT COD_CLIENTE, MAX(versao) AS versao_max
        FROM clientes
        GROUP BY COD_CLIENTE
    ) AS ult
    ON c.COD_CLIENTE = ult.COD_CLIENTE AND c.versao = ult.versao_max
    ORDER BY c.COD_CLIENTE ASC
";

$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['COD_CLIENTE']}</td>";
        echo "<td>{$row['Endereco']}</td>";
        echo "<td>{$row['COD']}</td>";
        echo "<td>{$row['versao']}</td>";
        echo "<td>{$row['TELEFONE_1']}</td>";
        echo "<td>{$row['TELEFONE_2']}</td>";
        echo "<td>{$row['TELEFONE_3']}</td>";
        echo "<td>{$row['TELEFONE_4']}</td>";
        echo "<td>{$row['CNPJ']}</td>";
        echo "<td>{$row['IE']}</td>";
        echo "<td>{$row['EMAIL']}</td>";
        echo "<td>{$row['END_EMPRESA']}</td>";
        echo "<td>{$row['END_CORRESPONDENCIA']}</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='13'>Nenhum cliente encontrado.</td></tr>";
}
$conn->close();
echo "</table>";
?>

<!-- Filtro de busca -->
<script>
    document.getElementById('filtro').addEventListener('keyup', function () {
        const filtro = this.value.toUpperCase();
        const linhas = document.querySelectorAll('#tabela tr:not(:first-child)');
        linhas.forEach(function (linha) {
            const textoLinha = linha.textContent.toUpperCase();
            linha.style.display = textoLinha.includes(filtro) ? '' : 'none';
        });
    });
</script>

</body>
</html>
