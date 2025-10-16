
// <!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
// apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->

<?php
// Verifica se foi recebido um número de OS
if(isset($_POST['os'])) {
    // Obtém a OS fornecida
    $os = $_POST['os'];
    
    // Conexão com o banco de dados
    require_once '../config.php';
    $conn = connectToDatabase('material');

    // Consulta SQL para buscar a última versao registrada para a OS fornecida
    $sql = "SELECT MAX(versao) AS ultima_versao FROM especificacao WHERE Id = ?";
    
    // Preparação da consulta
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $os);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Verifica se a consulta retornou resultados
    if ($result->num_rows > 0) {
        // Obtém o resultado da consulta
        $row = $result->fetch_assoc();
        // Fecha a conexão e libera os recursos
        $stmt->close();
        $conn->close();
        
        // Redireciona para a página de edição com a última versão
        header("Location: editar_metais.php?os=$os&versao=" . $row["ultima_versao"]);
        exit(); // Certifica-se de que o código posterior não será executado após o redirecionamento
    } else {
        // Caso não haja resultados, retorna uma mensagem de erro
        echo "Nenhuma versão encontrada para esta OS.";
    }
} else {
    // Caso não tenha sido fornecida uma OS, retorna uma mensagem de erro
    echo "Nenhuma OS fornecida.";
}
?>
