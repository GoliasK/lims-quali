<?php
// Arquivo de diagnóstico temporário para verificar a tabela de usuários.

echo "<pre>"; // Para formatar a saída e facilitar a leitura

require_once '../config.php';

echo "Tentando conectar ao banco de dados de usuários...\n";

try {
    // Conecta ao banco de dados configurado para usuários
    $conn = connectToDatabase('_user');
    echo "Conexão com o banco de dados bem-sucedida!\n\n";

    // Prepara e executa a consulta para buscar todos os usuários
    $sql = "SELECT id, username, role, password FROM usuarios";
    echo "Executando a consulta: " . htmlspecialchars($sql) . "\n\n";
    
    $result = $conn->query($sql);

    if ($result === false) {
        echo "ERRO AO EXECUTAR A CONSULTA!\n";
        echo "Mensagem de erro: " . htmlspecialchars($conn->error) . "\n";
    } elseif ($result->num_rows > 0) {
        echo "Usuários encontrados na tabela:\n";
        // Itera sobre os resultados e os exibe
        while($row = $result->fetch_assoc()) {
            print_r($row);
            echo "\n";
        }
    } else {
        echo "Nenhum usuário encontrado na tabela 'usuarios'.\n";
        echo "A tabela parece estar vazia. Você executou o comando INSERT?\n";
    }

    $conn->close();

} catch (Exception $e) {
    echo "Ocorreu uma exceção: " . $e->getMessage() . "\n";
}

echo "</pre>";
?>
