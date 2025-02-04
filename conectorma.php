<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "maquinas";
$port = 3306;

// Criar uma nova conexão
$conn = new mysqli($servername, $username, $password, $database, $port);

// Verificar conexão
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

?>
