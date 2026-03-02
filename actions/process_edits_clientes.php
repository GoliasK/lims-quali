<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php
session_start();
$requiredFields = [
     'END_EMPRESA'
    
];

foreach ($requiredFields as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        echo "Error: Required field '$field' is missing.";
        exit();
    }} 
$data = [
        'COD_CLIENTE' => null,
        'Endereco' => null,
        'versao' => null,
        'COD' => null,
        'TELEFONE_1' => null,
        'TELEFONE_2' => null,
        'TELEFONE_3' => null,
        'TELEFONE_4' => null,
        'CNPJ' => null,
        'IE' => null,
        'EMAIL' => null,
        'END_EMPRESA' => null,
        'END_CORRESPONDENCIA' => null
        
        
];


$allowedFields = [
    'COD_CLIENTE', 'Endereco','versao',
    'COD', 'TELEFONE_1', 'TELEFONE_2',
    'TELEFONE_3',
    'TELEFONE_4', 'CNPJ', 'IE', 'EMAIL',
    'END_EMPRESA', 'END_CORRESPONDENCIA'
   

];
foreach ($allowedFields as $field) {
    $data[$field] = trim($_POST[$field]);
}

$versao = $data['versao'];
if ($versao == 0) {// Versão 0
    $versao = 1; // Definindo a versão como 1
} else {
    $versao = $data['versao']+0.1; // Mantendo a versão original
}


require_once '../config.php';
$conn = connectToDatabase('cliente');
$stmt = $conn->prepare("
    UPDATE clientes SET
        versao = ?,
        Endereco = ?,
        COD = ?,
        TELEFONE_1 = ?,
        TELEFONE_2 = ?,
        TELEFONE_3 = ?,
        TELEFONE_4 = ?,
        CNPJ = ?,
        IE = ?,
        EMAIL = ?,
        END_EMPRESA = ?,
        END_CORRESPONDENCIA = ? 
    WHERE COD_CLIENTE = ?
");
$stmt->bind_param(
    "dssssssssssss",
    $versao, $data['Endereco'], $data['COD'],
    $data['TELEFONE_1'], $data['TELEFONE_2'], $data['TELEFONE_3'], $data['TELEFONE_4'],
    $data['CNPJ'], $data['IE'], $data['EMAIL'], $data['END_EMPRESA'], $data['END_CORRESPONDENCIA'],
    $data['COD_CLIENTE']
);


$result = $stmt->execute();
if( $result===true){
    echo "bind deu certo ";
}
if ($result === false) {          
    die("Error in executing the statement: " . $stmt->error);
}

 header( 'Location: ../banco_de_clientes.html?status=success' );
$stmt->close();
$conn->close();
exit();

?>
" Vamos descobrir quem é mais forte, vamos deixar isso claro de uma vez "
Sypha: " Que idiotice, Limite a sua insanidade da ideia de tentar me desafiar"


