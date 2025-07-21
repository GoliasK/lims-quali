<!-- Bem para aquele que vir a ler esse codigo futuramente, eu gostaria de dizer que enquanto eu codava ele,apenas duas pessoas entendia como ele funcionava 
apenas eu e o Murrei( minha esquisofrenia), agora apenas o Murrei! -->
<?php
session_start();
$requiredFields = ['COD_CLIENTE', 'versao', 'Endereco','versao',
    'COD', 'CNPJ',
    'IE', 'EMAIL', 'END_EMPRESA', 
    'END_CORRESPONDENCIA'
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

    'TELEFONE_4', 'CNPJ', 'IE', 'EMAIL',
    'END_EMPRESA', 'END_CORRESPONDENCIA'
   

];
if (!isset($_POST['versao']) || !is_numeric($_POST['versao'])) {
    echo "Error: Invalid or missing 'versao' field.";
    exit();
}

foreach ($allowedFields as $field) {
    if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
        echo "Error: Required field '$field' is missing.";
        exit();
    }
}
// Incrementa a versão em 0.01
// Isso garante que a versão seja sempre um número decimal
if (!isset($_POST['versao']) || !is_numeric($_POST['versao'])) {
    echo "Error: Invalid or missing 'versao' field.";
    exit();
}

$versao = isset($_POST['versao']) ? ($_POST['versao'] + 0.01) : ($_POST['versao'] + 0.01);
foreach ($_POST as $key => $value) {
    if (in_array($key, $allowedFields)) {
        $data[$key] = trim($value);
        }
}
require_once "conectorC.php";
$stmt = $conn->prepare(
    "   INSERT INTO clientes (
        COD_CLIENTE,versao, Endereco, COD, TELEFONE_1, TELEFONE_2, TELEFONE_3, TELEFONE_4, CNPJ, IE, EMAIL, END_EMPRESA, END_CORRESPONDENCIA
 
    )   
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
 if ($stmt ===true){
    echo " inserte teoricamente deu certo";// não deu certo ainda - algo está dando errado 
 }
// Debug: Verifica se a preparação da declaração foi bem-sucedida
if ($stmt === false) {
    die("Error in preparing the statement: " . $conn->error);
}
$stmt->bind_param(
    "sdsssssssssss", // 14 tipos: 1 double (versao), resto string
    $data['COD_CLIENTE'], $versao, $data['Endereco'], $data['COD'],
    $data['TELEFONE_1'], $data['TELEFONE_2'], $data['TELEFONE_3'], $data['TELEFONE_4'],
    $data['CNPJ'], $data['IE'], $data['EMAIL'], $data['END_EMPRESA'], $data['END_CORRESPONDENCIA']
);

$result = $stmt->execute();
if( $result===true){
    echo "bind deu certo ";
}
if ($result === false) {          
    die("Error in executing the statement: " . $stmt->error);
}
exit();
$stmt->close();
$conn->close();
?>