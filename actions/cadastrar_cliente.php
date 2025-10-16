<!-- esse php é voltado para gerar o pdf, de preferencia que ele funcione como uma coisa necessária para o php, pois ele é um php, e não um html.
já que considerando que esse site está funcionando, e ainda recebendo variavel de php mesmo assim  
Em analize: 0 
-->
<?php

// Inclui o arquivo de conexão com o banco de dados
require_once '../config.php';
$conn = connectToDatabase('cliente');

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

    // Consulta para pegar o próximo COD_CLIENTE
    $sql_max_cod = "SELECT MAX(COD_CLIENTE) AS max_cod FROM clientes";
    $result = $conn->query($sql_max_cod);

    if ($result) {
        $row = $result->fetch_assoc();
        $COD_CLIENTE = $row['max_cod'] + 1; // Próximo código

        // Prepara a consulta SQL para inserir o novo cliente
        $insert_sql = "INSERT INTO clientes (COD_CLIENTE, COD, Endereco, TELEFONE_1, TELEFONE_2, TELEFONE_3, TELEFONE_4, CNPJ, IE, EMAIL, END_EMPRESA, END_CORRESPONDENCIA)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("isssssssssss", $COD_CLIENTE, $COD, $Endereco, $TELEFONE_1, $TELEFONE_2, $TELEFONE_3, $TELEFONE_4, $CNPJ, $IE, $EMAIL, $END_EMPRESA, $END_CORRESPONDENCIA);

        if ($insert_stmt->execute()) {
            echo "Registro inserido com sucesso!";
        } else {
            echo "Erro ao inserir registro: " . $insert_stmt->error;
        }
        $insert_stmt->close();

    } else {
        echo "Erro ao obter o próximo COD_CLIENTE: " . $conn->error;
    }

    // Exibe o comando SQL de criação da tabela
    $sql = "SHOW CREATE TABLE clientes";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) { 
        $row = $result->fetch_assoc();
        $createTableSQL = $row['Create Table'];
        echo "<h3>Comando SQL para criação da tabela:</h3>";
        echo "<pre>" . htmlspecialchars($createTableSQL) . "</pre>";
    } else {
        echo "Nenhum resultado encontrado para o SHOW CREATE TABLE.";
    }

    // Fecha a conexão
    $conn->close();
}
?>
