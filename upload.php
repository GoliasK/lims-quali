<?php
// Verifica se o formulário foi enviado
if(isset($_POST["submit"])) {
    // Conexão com o banco de dados
    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "imagens_devmedia";
    $conn = new mysqli($servername, $username, $password, $database);

    // Verificar a conexão
    if ($conn->connect_error) {
        die("Falha na conexão: " . $conn->connect_error);
    }

    // Verifica se um arquivo foi enviado
    if(isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] == 0) {
        // Supondo que você tenha um campo de ordem de serviço no formulário
        $ordem_servico = $_POST["ordem_servico"];

        // Dados da imagem
        $imagem_tmp = $_FILES["imagem"]["tmp_name"];
        $nome_arquivo = $_FILES["imagem"]["name"];
        $tipo_arquivo = $_FILES["imagem"]["type"];
        $tamanho_arquivo = $_FILES["imagem"]["size"];

        // Verifica se o arquivo é uma imagem
        $permitidos = array('image/jpeg', 'image/png', 'image/gif');
        if(in_array($tipo_arquivo, $permitidos)) {
            // Abre o arquivo em modo de leitura binária
            $dados_arquivo = file_get_contents($imagem_tmp);

            // Inserir os dados no banco de dados
            $stmt = $conn->prepare("INSERT INTO imagens (ordem_servico, nome_arquivo, tipo_arquivo, tamanho_arquivo, dados_arquivo) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssib", $ordem_servico, $nome_arquivo, $tipo_arquivo, $tamanho_arquivo, $dados_arquivo);
            if($stmt->execute()) {
                echo "Imagem enviada com sucesso.";
            } else {
                echo "Erro ao enviar a imagem.";
            }
        } else {
            echo "Formato de arquivo não suportado. Por favor, envie uma imagem no formato JPEG, PNG ou GIF.";
        }
    } else {
        echo "Erro ao enviar a imagem.";
    }

    // Fechar a conexão com o banco de dados
    $conn->close();
}
?>
