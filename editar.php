<!DOCTYPE html>

        <main class="apresentacao">

    <div class="container">
    <h1>Formulário de Edição de Cadastro</h1>
    <h2> -- </h2>
    <h2>Primeiro Selecione uma OS/Versão :</h2>
    <td><input type="text" id="numeroversaoinput" name="numeroversao" required></td>


<?php
    require_once "conectorS.php";
$numeroversao =  $_POST['numeroversao'];
$sql = "SELECT * FROM amostra WHERE versao = 'numeroversao';";

echo "<td><label> OS: </td>";
echo "<td><input type='text' value='" . $row["id"] . "'></td>";

echo "<td><label></label></td>"





?>




        
    


