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
            background-color: #f                                                                                                                                             2f2f2;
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
        <th>O.S.</th>
        <th>Versão</th>
        <th>cliente</th>
        <th>Amostra</th>
        <th>Fornecedor</th>
        <th>Material</th>
        <th>COD_CLIENTE</th>
        <th>Analise Falhas</th>
        <th>Analise Macrografica</th>
        <th>Macrografia ASMED1</th>
        <th>Macrografica ASME IX</th>
        <th>Analise Metalografica</th>
        <th>Analise Quimica</th>
        <th>Camada Endurecida</th>
        <th>Impacto Charpy</th>
        
        
        <th>Ensaio de Achatamento </th>
        <th>Ensaio de Achatamento Reverso</th>
        <th>Ensaio Corrosao G36</th>
        <th>Ensaio Corrosão G48</th>
        
        <th>Ensaio de Dobramento Face Raiz AWSD1</th>
        <th>Ensaio de Dobramento Face Raiz ASME</th>
        <th>Ensaio Dobramento Lateral ASME</th>
        <th>Ensaio Dobramento Lateral AWSD1</th>
        <th>Ensaio Desgaste</th>
        <th>Ensaio DurezaHRC</th>
        <th>Ensaio DurezaHB</th>
        <th>Ensaio DurezaHV</th>
        <th>Ensaio DurezaHV N133</th>
        <th>Ensaio Expansao</th>
        <th>Ensaio Flangamento</th>
        <th>Ensaio Nick Breack</th>
        <th>Ensaio Traçâo</th>
        <th>Test de Fratura ASME IX</th>
        <th>Teste Fratura AWS1</th>
        <th>Tratamento Térmico CPS</th>
        <th>Medicao Camada Endurecimento</th>
        <th>Ensaio Traçâo Solda AWSD1</th>
        <th>Ensaio Solda ASME IX</th>
        <th>Qualificação de Soldador</th>
        <th>Especificação de Soldador</th>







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
    $sql = "SELECT * FROM amostra  ORDER BY versao DESC;";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Output dos dados em formato de tabela
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["id"] . "</td>";
            echo "<td>" . $row["versao"] . "</td>";
            echo "<td>" . $row["cliente"] . "</td>";
            echo "<td>" . $row["amostra"] . "</td>";
            echo "<td>" . $row["fornecedor"] . "</td>";
            echo "<td>" . $row["material"] . "</td>";
            echo "<td>" . $row["cliente_id"] . "</td>";
            echo "<td>" . $row["analise_falhas"] . "</td>";
            echo "<td>" . $row["analise_macrografica"] . "</td>";
            echo "<td>" . $row["macrografia_ASMED1"] . "</td>";
            echo "<td>" . $row["macrografica_ASME_IX"] . "</td>";
            echo "<td>" . $row["analise_metalografica"] . "</td>";
            echo "<td>" . $row["analise_quimica"] . "</td>";
            echo "<td>" . $row["camada_endurecida"] . "</td>";
            echo "<td>" . $row["impacto_charpy"] . "</td>";
            
            
            echo "<td>" . $row["ensaio_achatamento"] . "</td>";
            echo "<td>" . $row["ensaio_achatamento_reverso"] . "</td>";
            echo "<td>" . $row["ensaio_corrosao_G36"] . "</td>";
            echo "<td>" . $row["ensaio_corrosão_G48"] . "</td>";
            
            echo "<td>" . $row["ensaio_dobramento_face_raiz_AWSD1"] . "</td>";
            echo "<td>" . $row["ensaio_dobramento_face_raiz_ASME"] . "</td>";
            echo "<td>" . $row["ensaio_dobramento_lateral_ASME"] . "</td>";
            echo "<td>" . $row["ensaio_dobramento_lateral_AWSD1"] . "</td>";
            echo "<td>" . $row["ensaio_desgaste"] . "</td>";
            echo "<td>" . $row["ensaio_durezaHRC"] . "</td>";
            echo "<td>" . $row["ensaio_durezaHB"] . "</td>";
            echo "<td>" . $row["ensaio_durezaHV"] . "</td>";
            echo "<td>" . $row["ensaio_dureza_N133_HV"] . "</td>";
            echo "<td>" . $row["ensaio_expansao"] . "</td>";
            echo "<td>" . $row["ensaio_flangamento"] . "</td>";
            echo "<td>" . $row["ensaio_nick_breack"] . "</td>";
            echo "<td>" . $row["ensaio_tracao"] . "</td>";
            echo "<td>" . $row["teste_de_fratura_ASME_IX"] . "</td>";
            echo "<td>" . $row["teste_fratura_AWS1"] . "</td>";
            echo "<td>" . $row["tratamento_térmico_CPS"] . "</td>";
            echo "<td>" . $row["medicao_camada_endurecimento"] . "</td>";
            echo "<td>" . $row["ensaio_tracao_solda_AWSD1"] . "</td>";
            echo "<td>" . $row["ensaio_tracao_solda_ASME_IX"] . "</td>";
            echo "<td>" . $row["qualificação"] . "</td>";
            echo "<td>" . $row["especificacao"] . "</td>";



            echo "<td>" . $row["prioridade"] . "</td>";
            echo "<td>" . $row["tecnico_responsavel"] . "</td>";
            echo "<td>" . $row["mes"]. "</td>";
            echo "<td>" . $row["data_entrada"]. "</td>";
            echo "<td>" . $row["data_prevista"]. "</td>";
            echo "<td>" . $row["data_saida"]. "</td>";
            echo "</tr>";
        }}
   

    $conn->close();
    ?>

</table>

</body>
</html>
