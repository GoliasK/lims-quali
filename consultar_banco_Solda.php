<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<!DOCTYPE html>
<html>
<head>
    <title>Registro de Amostras</title>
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

</body>
</html>
