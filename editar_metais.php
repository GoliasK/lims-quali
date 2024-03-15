<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php
// Inclua o arquivo de conexão com o banco de dados
require_once "conectorM.php";
require_once "conectorS.php";
echo "<form method='post' action='process_edits.php'>"; // Adicione um formulário e especifique a ação e o método
// Verifique se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verifique se o campo numeroversao foi enviado
    if(isset($_POST['numeroversao'])) {
        // Receba o valor do campo numeroversao do formulário
        $numeroversao = $_POST['numeroversao'];

        // Consulta SQL para selecionar os dados com base no numeroversao



        $sql = "SELECT * FROM material.especificacao
WHERE versao = (
    SELECT MAX(versao) 
    FROM amostra 
    WHERE id = '$numeroversao'
);";

        // Executar a consulta SQL usando a conexão previamente estabelecida
        $result = mysqli_query($conn, $sql);
        $conn->close();
        // Verificar se a consulta retornou algum resultado
        if ($result && mysqli_num_rows($result) > 0) {
            // Iterar sobre os resultados da consulta


            while ($row = $result->fetch_assoc()) {

            }}}};?>