<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8">
    <meta content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BANCO DE SOLDA</title>
    <link rel="stylesheet" href="././css/stylec.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        table {
            width: 100%;
            border-collapse: separate;
            
        }
         td {
            flex box-sizing: 1;
            text-align:  left;
            font-size: 16px;
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            text-align: center;                                                                                                                                                                  
            height: 30px;
        }
        th {
            background-color: #f2f2f2;
            font-size: 20px;
            font-weight: bold;
            color: #333; /* cor do texto */
            background-color: #f0f0f0; /* cor de fundo */
            padding: 10px;
            text-align: center;                                                                                                                                                                                         
            height: 10px;
            
            
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
            

        }
        tr:hover {
            background-color: #ddd;
            
        }
        th {
    white-space: nowrap; /* Impede que o texto quebre em várias linhas */
    overflow: hidden;    /* Oculta o excesso de texto */
    text-overflow: ellipsis; /* Adiciona "..." ao final se o texto for muito longo */
}
    </style>
</head>
<body>

<table>
    <tr>
        
        <th>Ano</th>
        <th>Cod</th>
        <th>Sequencia</th>
        <th>Versão</th>
        
        <th> SQL</th>
        <th> RQL</th>
        <th>Identificação Cupom</th>
        <th>N° do Relatório</th>
        <th>Cliente</th>
        <th>Técnico Responsável</th>
        <th>Observação</th>
        <th>Status Envio</th>
    </tr>
    <!-- Placeholder for data rows -->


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

    // Consulta SQL para selecionar todos os registros
    $sql = "SELECT * FROM solda  ORDER BY versao DESC;";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Output dos dados em formato de tabela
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
    } 

    $conn->close();
    ?>

</table>

<script>
    // Função para filtrar a tabela com base no texto digitado
    function filtrarTabela() {
        var filtro = document.getElementById('filtro').value.toUpperCase();
        var tabela = document.getElementById('tabela');
        var linhas = tabela.getElementsByTagName('tr');

        // Iterar sobre as linhas da tabela e mostrar/esconder com base no filtro
        for (var i = 0; i < linhas.length; i++) {
            var celulas = linhas[i].getElementsByTagName('td');
            var mostrar = false;
            for (var j = 0; j < celulas.length; j++) {
                var textoCelula = celulas[j].textContent.toUpperCase() || celulas[j].innerText.toUpperCase();
                if (textoCelula.indexOf(filtro) > -1) {
                    mostrar = true;
                    break;
                }
            }
            linhas[i].style.display = mostrar ? '' : 'none';
        }
    }

    // Adicionar um ouvinte de eventos para o campo de filtro
    document.getElementById('filtro').addEventListener('keyup', filtrarTabela);
</script>
</body>
</html>
