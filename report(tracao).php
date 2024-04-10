<?php
// Verifica se a ordem de serviço foi enviada
if (isset($_POST['ordem_servico'])) {
    // Obtém a ordem de serviço do formulário
    $ordem_servico = $_POST['ordem_servico'];

    // Configurações do banco de dados
    $servername = "localhost"; // Nome do servidor
    $username = "root"; // Nome de usuário do MySQL
    $password = ""; // Senha do MySQL
    $database = "relatorios"; // Nome do banco de dados

    // Cria uma nova conexão com o banco de dados
    $conn = new mysqli($servername, $username, $password, $database);

    // Verifica se a conexão foi estabelecida com sucesso
    if ($conn->connect_error) {
        die("Erro na conexão: " . $conn->connect_error);
    }

    // Query SQL para obter os dados do cliente
    $sql = "SELECT COD FROM ensaio_tracao WHERE id = $ordem_servico ORDER BY versao DESC LIMIT 1";

    // Executa a consulta SQL
    $result = $conn->query($sql);

    // Verifica se a consulta retornou resultados
    if ($result->num_rows > 0) {
        // Extrai os dados do cliente
        while ($row = $result->fetch_assoc()) {
            $client_name = $row["COD"];
        }
    } else {
        $client_name = "Cliente não encontrado";
    }

    // Fecha a conexão com o banco de dados
    $conn->close();
    
    // Agora, você pode criar o relatório utilizando os dados obtidos
    $minimum = "Insira o valor mínimo"; // Exemplo de valor mínimo
    $maximum = "Insira o valor máximo"; // Exemplo de valor máximo
    $reception_date = "Insira a data de recebimento"; // Exemplo de data de recebimento
    $conclusion_date = date("d/m/Y"); // Data de conclusão atual
    $technical_personnel = "Usuário atual"; // Nome do usuário atual

    // Inclui o template do relatório
    require_once 'templat(tracao).html';
} else {
    echo "Ordem de serviço não especificada.";
}
?>
