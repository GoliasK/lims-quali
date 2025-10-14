<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload e Exibição de Imagem</title>
</head>
<body>
    <h2>Upload e Exibição de Imagem</h2>

    <!-- Formulário para upload de imagem -->
    <form action="upload.php" method="post" enctype="multipart/form-data">
        <label for="ordem_servico">Ordem de Serviço:</label>
        <input type="text" name="ordem_servico" id="ordem_servico" placeholder="Ordem de Serviço">
        <br>
        <label for="imagem">Selecione uma imagem para enviar:</label>
        <input type="file" name="imagem" id="imagem">
        <br>
        <input type="submit" value="Enviar Imagem" name="submit">
    </form>

    <?php
    // Verifica se a variável $_POST["submit"] está definida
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
                // Define o diretório onde a imagem será armazenada
                $diretorio = "uploads/";
                
                // Move o arquivo para o diretório
                $caminho_arquivo = $diretorio . $nome_arquivo;
                if(move_uploaded_file($imagem_tmp, $caminho_arquivo)) {
                    // Inserir os dados no banco de dados
                    $stmt = $conn->prepare("INSERT INTO imagens (ordem_servico, nome_arquivo, tipo_arquivo, tamanho_arquivo, caminho_arquivo) VALUES (?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssis", $ordem_servico, $nome_arquivo, $tipo_arquivo, $tamanho_arquivo, $caminho_arquivo);
                    if($stmt->execute()) {
                        echo "Imagem enviada com sucesso.";

                        // Exibir a imagem enviada
                        echo "<div>";
                        echo "<h3>Ordem de Serviço: $ordem_servico</h3>";
                        echo "<img src='$caminho_arquivo' />";
                        echo "</div>";
                    } else {
                        echo "Erro ao enviar a imagem.";
                    }
                } else {
                    echo "Erro ao mover o arquivo para o servidor.";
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
</body>
</html>
