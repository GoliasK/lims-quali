<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele, apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<!DOCTYPE html>
<html>
<head>
    <title>Registro Geral de Clientes</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td, th {
            font-size: 16px;
            padding: 6px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background-color: #f0f0f0;
            color: #333;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #e2e2e2;
        }
        h1 {
            position: sticky;
            top: 45px;
            background-color: white;
            z-index: 900;
        }
.cabecalho {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    background-color: #111;
    z-index: 1000;
    display: flex;
    justify-content: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    padding: 10px 0;
}

.cabecalho__menu {
    display: flex;
    gap: 20px;
}
.cabecalho__titulo {
    display: flex;
    gap: 20px;
}

.cabecalho__menu__link {
    color: #cceeff;
    font-weight: bold;
    text-decoration: none;
}

.cabecalho__menu__link:hover {
    color: #fff;
    text-decoration: underline;
}

/* Barra de pesquisa fixa */
.barra-pesquisa-minimalista {
    position: fixed;
    top: 60px;
    right: 20px;
    z-index: 1000;
    display: flex;
    align-items: center;
    background-color: #1e1e1e;
    border: 1px solid #444;
    border-radius: 8px;
    padding: 6px 10px;
    width: 340px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.4);
}
.barra-pesquisa-minimalista input {
    flex: 1;
    border: none;
    background: transparent;
    color: #fff;
    font-size: 16px;
    outline: none;
     width: auto;
}

thead th {
    position: sticky;
    top: 106px; /* valor ajustado conforme seu layout fixo acima */
    background-color: #222; /* Fundo visível */
    color: #fff;
    z-index: 500;
    width: 200%;    
}
thead h1 {
    position: fixed;
    top: 75px; /* valor ajustado conforme seu layout fixo acima */
    background-color: #222; /* Fundo visível */
    color: #fff;
    z-index: 500;
    width: 200%;      
}
.titulo {
    width: 130%;
    margin: 0;
    padding: 15px 30px;
    background-color: #1e1e1e; /* ou a cor que você quiser */
    color: white;
    font-size: 24px;
    text-align: left; /* Alinha o texto à esquerda */
    position: sticky;
    top: 49px; /* Ajuste conforme o tamanho do menu fixo */
    z-index: 900;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}



    </style>
</head>
<body>

<h1 class="titulo">Banco de Materiais</h1>


    <!-- Barra de busca -->
    <form class="barra-pesquisa-minimalista" onsubmit="return false;">
        <span class="icone-lupa">🔍</span>
        <input type="text" id="filtro" placeholder="Buscar amostra...">
    </form>

<?php
echo '<br>';
echo '<br>';
echo '<br>';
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
