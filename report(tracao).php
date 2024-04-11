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
            $cliente = $row["COD"];
        }
    } else {
        $cliente = "Cliente não encontrado";
    }

    // Fecha a conexão com o banco de dados
    $conn->close();

    // Atualiza as variáveis de sessão com os dados da ordem de serviço
    $_SESSION['versao'] = $data['versao'];
    $_SESSION['id'] = $data['id'];
    $_SESSION['cliente'] = $cliente;
    $_SESSION['amostra'] = $data['amostra'];
    $_SESSION['material'] = $data['material'];
    $_SESSION['COD_CLIENTE'] = $data['COD_CLIENTE'];
    $_SESSION['ensaio_tracao'] = $data['ensaio_tracao'];
    $_SESSION['Limite_Resistencia_min'] = $data['Limite_Resistencia_min'];
    $_SESSION['Limite_Escoamento_min'] = $data['Limite_Escoamento_min'];
    $_SESSION['Alongamento_min'] = $data['Alongamento_min'];
    $_SESSION['Reducao_Area_min'] = $data['Reducao_Area_min'];
    $_SESSION['Limite_Resistencia_max'] = $data['Limite_Resistencia_max'];
    $_SESSION['Limite_Escoamento_max'] = $data['Limite_Escoamento_max'];
    $_SESSION['Alongamento_max'] = $data['Alongamento_max'];
    $_SESSION['Reducao_Area_max'] = $data['Reducao_Area_max'];

    // Inclui o template do relatório
    extract($data);
    require_once 'templat(tracao).html';
} else {
    echo "Ordem de serviço não especificada.";
}
?>