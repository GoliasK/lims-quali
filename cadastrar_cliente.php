


<?php

// Inclui o arquivo de conexão com o banco de dados
require_once 'conector.php';

// Verifica se os dados do formulário foram submetidos
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtém os valores dos campos do formulário
    $COD = $_POST['COD'];
    $Endereco = $_POST['Endereco'];
    $TELEFONE_1 = $_POST['TELEFONE_1'];
    $TELEFONE_2 = $_POST['TELEFONE_2'];
    $TELEFONE_3 = $_POST['TELEFONE_3'];
    $TELEFONE_4 = $_POST['TELEFONE_4'];
    $CNPJ = $_POST['CNPJ'];
    $IE = $_POST['IE'];
    $EMAIL = $_POST['EMAIL'];
    $END_EMPRESA = $_POST['END_EMPRESA'];
    $END_CORRESPONDENCIA = $_POST['END_CORRESPONDENCIA'];

    // Consulta para encontrar o próximo COD_CLIENTE disponível
    $next_cod_sql = "SELECT COD_CLIENTE FROM clientes WHERE COD IS NULL OR COD = '' LIMIT 1";
    $next_cod_result = $conn->query($next_cod_sql);

    if ($next_cod_result && $next_cod_result->num_rows > 0) {
        $next_cod_row = $next_cod_result->fetch_assoc();
        $COD_CLIENTE = $next_cod_row['COD_CLIENTE'];

        // Prepara a consulta SQL para atualizar o registro com os novos dados
        $update_sql = "UPDATE clientes SET COD=?, Endereco=?, TELEFONE_1=?, TELEFONE_2=?, TELEFONE_3=?, TELEFONE_4=?, CNPJ=?, IE=?, EMAIL=?, END_EMPRESA=?, END_CORRESPONDENCIA=? WHERE COD_CLIENTE=?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ssssssssssss", $COD, $Endereco, $TELEFONE_1, $TELEFONE_2, $TELEFONE_3, $TELEFONE_4, $CNPJ, $IE, $EMAIL, $END_EMPRESA, $END_CORRESPONDENCIA, $COD_CLIENTE);

        if ($update_stmt->execute()) {
            echo "Registro atualizado com sucesso!";
        } else {
            echo "Erro ao atualizar registro: " . $update_stmt->error;
        }
        $update_stmt->close();
    } else {
        echo "Não foi possível encontrar um próximo COD_CLIENTE disponível.";
    }
    $sql = "SHOW CREATE TABLE clientes;";
    // Executando a consulta
    $sql = "SHOW CREATE TABLE clientes;";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        // Pegando o resultado
        $row = $result->fetch_assoc();
        $createTableSQL = $row['Create Table']; // Pega o comando SQL de criação
    
        // Exibindo formatado no HTML
        echo "<h3>Comando SQL para criação da tabela:</h3>";
        echo "<pre>" . htmlspecialchars($createTableSQL) . "</pre>";
    } else {
        echo "Nenhum resultado encontrado.";
    }
    // Fecha a conexão
    $conn->close();
}
?>
