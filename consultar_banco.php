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
        <th>O.S.</th>
        <th>Amostra</th>
        <th>Material</th>
        <th>COD_CLIENTE</th>
        <th>Análise Metalográfica</th>
        <th>Análise Química</th>
        <th>Ensaio de Tração</th>
        <th>Dureza de Superfície (HB ou HRC)</th>
        <th>Dureza de Núcleo (HB ou HRC)</th>
        <th>Microdureza (HV)</th>
        <th>Ensaio de Impacto Charpy (=20°C)</th>
        <th>Ensaio de Impacto Charpy (< 20°C)</th>
        <th>Análise Macrográfica</th>
        
        
        <th>Ensaio de Achatamento</th>
        <th>Ensaio de Expansão</th>
        <th>Ensaio de Flangamento</th>
        <th>Profundidade de Camada Endurecida</th>
        <th>Ensaio de Corrosão</th>
        <th>Ensaio de Dobramento</th>
        <th>Qualificação de Soldador</th>
        <th>Especificação de Procedimento de Soldagem</th>
        <th>Tratamento Térmico em Corpos de Prova</th>
        <th>Análise de Falhas</th>
        <th>Prioridade</th>
        <th>Técnico Responsável</th>
        <th>MES</th>
        <th>Data de Entrada</th>
        <th>Data prevista</th>
        <Th>Data real de saida </Th>
    </tr>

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
    $sql = "SELECT * FROM amostra  ORDER BY id DESC;";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Output dos dados em formato de tabela
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["id"] . "</td>";
            echo "<td>" . $row["amostra"] . "</td>";
            echo "<td>" . $row["material"] . "</td>";
            echo "<td>" . $row["COD_CLIENTE"] . "</td>";
            echo "<td>" . $row["analise_metalografica"] . "</td>";
            echo "<td>" . $row["analise_quimica"] . "</td>";
            echo "<td>" . $row["ensaio_tracao"] . "</td>";
            echo "<td>" . $row["dureza_superficie"] . "</td>";
            echo "<td>" . $row["dureza_nucleo"] . "</td>";
            echo "<td>" . $row["microdureza"] . "</td>";
            echo "<td>" . $row["impacto_charpy_20"] . "</td>";
            echo "<td>" . $row["impacto_charpy_menos_20"] . "</td>";
            echo "<td>" . $row["analise_macrografica"] . "</td>";
            
            
            echo "<td>" . $row["ensaio_achatamento"] . "</td>";
            echo "<td>" . $row["ensaio_expansao"] . "</td>";
            echo "<td>" . $row["ensaio_flangamento"] . "</td>";
            echo "<td>" . $row["profundidade_camada"] . "</td>";
            echo "<td>" . $row["ensaio_corrosao"] . "</td>";
            echo "<td>" . $row["ensaio_dobramento"] . "</td>";
            echo "<td>" . $row["qualificacao_soldador"] . "</td>";
            echo "<td>" . $row["especificacao_procedimento"] . "</td>";
            echo "<td>" . $row["tratamento_termico"] . "</td>";
            echo "<td>" . $row["analise_falhas"] . "</td>";
            echo "<td>" . $row["prioridade"] . "</td>";
            echo "<td>" . $row["tecnico_responsavel"] . "</td>";
            echo "<td>" . $row["MES"]. "</td>";
            echo "<td>" . $row["DATA DE ENTRADA	"]. "</td>";
            echo "<td>" . $row["DATA PREVISTA DE SAÍDA	"]. "</td>";
            echo "<td>" . $row["DATA REAL DE SAÍDA	"]. "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='25'>0 resultados</td></tr>";
    }

    $conn->close();
    ?>

</table>

</body>
</html>
