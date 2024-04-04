<?php
// Verifica se os dados da OS foram enviados pelo formulário
if(isset($_POST['ordenservico'])) {
    // Obtém o número da OS enviado pelo formulário
    $ordemServico = $_POST['ordenservico'];
    
    // Aqui você irá se conectar ao banco de dados para recuperar os dados da OS com base no número da OS fornecido
    // Substitua os valores de conexão abaixo com suas próprias credenciais de banco de dados

    // Estabelecer a conexão com o banco de dados
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "cadastro";
    $port = 3306;

    // Crie a conexão com o banco de dados
    $conn = new mysqli($servername, $username, $password, $database);

    // Verifica se a conexão foi estabelecida com sucesso
    if ($conn->connect_error) {
        die("Falha na conexão com o banco de dados: " . $conn->connect_error);
    }
 // Consulta SQL para verificar se a OS existe na tabela amostra

 $sql = "SELECT versao 
 FROM amostra 
 WHERE versao = (
     SELECT MAX(versao) 
     FROM amostra 
     WHERE id = '$ordemServico'
 );";
    // Executa a consulta
    $result = $conn->query($sql);

    // Verifica se há resultados da consulta
    if ($result->num_rows > 0) {
        header("Location: lista_testes.php?ordem_servico=$ordemServico");
        exit();
    } else {
        // Caso não haja resultados, exibe uma mensagem informando que a OS não foi encontrada
        echo "A OS informada não foi encontrada.";
    }

    // Fecha a conexão com o banco de dados
    $conn->close();
} else {
    // Se os dados da OS não foram enviados, exibe uma mensagem de erro
    echo "Erro: Nenhum número de OS fornecido.";
}
?>