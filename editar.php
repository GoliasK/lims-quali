<!DOCTYPE html>

        <main class="apresentacao">

    <div class="container">
    <h1>Formulário de Edição de Cadastro</h1>
    <h2> -- </h2>
    <h2>Lembre-se que sera registrado :</h2>
    <td><input type="text" id="numeroversaoInput" name="numeroversao" required></td>


<?php
    require_once "conectorS.php";
$numeroversao =  $_POST['numeroversao'];
$sql = "SELECT * FROM amostra WHERE versao = 'numeroversao';";
if(isset($_POST['numeroversao'])) {
    // Atribua o valor do campo numeroversao a uma variável
    $numeroversao = $_POST['numeroversao'];
echo "<td><label> OS: </td>";
echo "<td><input type='text' value='" . $row["id"] . "'></td>";
echo "<td><input type='text' value='" . $row["cliente"] . "'></td>";
echo "<td><label></label></td>";

} else {
    // Caso o campo numeroversao não tenha sido enviado, você pode definir um valor padrão ou exibir uma mensagem de erro
    echo "O campo 'numeroversao' não foi enviado.";
}



?>




        
    


