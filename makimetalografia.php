<!-- esse php é voltado para gerar o pdf, de preferencia que ele funcione como uma coisa necessária para o php, pois ele é um php, e não um html.
já que considerando que esse site está funcionando, e ainda recebendo variavel de php mesmo assim  -->

<?php
session_start();

ini_set('default_charset', 'UTF-8');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "maquinas";   
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}



$CODM   = $_POST['CODM'];
$CODM   += 1; 


$versao_maquinaN = $_POST['versao_maquinaN'];
$maquina_de_ensaio_universalN = $_POST['maquina_de_ensaio_universalN'];
$modelo_maquina_de_ensaioN = $_POST['modelo_maquina_de_ensaioN'];
$certificado_de_calibracao_maquina_de_ensaioN = $_POST['certificado_de_calibracao_maquina_de_ensaioN'];
$paquimetro_universalN = $_POST['paquimetro_universalN'];
$certificado_de_calibracao_paquimetro_universalN = $_POST['certificado_de_calibracao_paquimetro_universalN'];
$maquina_auxiliarN = $_POST['maquina_auxiliarN'];
$termohigrometroN    = $_POST['termohigrometroN'];
$certificado_de_calibracao_termohigrometroN = $_POST['certificado_de_calibracao_termohigrometroN'];



$estadoSql = 1;
$id =$_SESSION['id'];
  $sql_insert = "INSERT INTO analise_metalografica (CODM,    versao_maquina,    maquina_de_ensaio_universal_analise_metalografica,     modelo_maquina_de_ensaio,     certificado_de_calibracao_maquina_de_ensaio,     paquimetro_universal,    certificado_de_calibracao_paquimetro_universal,  maquina_auxiliar,    termohigrometro,    certificado_de_calibracao_termohigrometro)
                                          VALUES ('$CODM', '$versao_maquinaN', '$maquina_de_ensaio_universalN',  '$modelo_maquina_de_ensaioN',  '$certificado_de_calibracao_maquina_de_ensaioN',  '$paquimetro_universalN', '$certificado_de_calibracao_paquimetro_universalN',               '$maquina_auxiliarN', '$termohigrometroN', '$certificado_de_calibracao_termohigrometroN')";
if ($conn->query($sql_insert) === TRUE) {
    echo "Dados inseridos com sucesso!";
} else {
    echo "Erro ao inserir dados: " . $conn->error;
}
// $text1 = 'Equipamentos utilizados na realização dos ensaios';
// $text2 ='Condições ambientais dos ensaios';
// $cert1 = 'EQ-QS:0020 ';
// $text3 ='    Máquina Universal de Ensaio de Tração   ' ;
// $fabricante = 'Fabricante Wolpert-Werke GMBH TestA 600KN ';
// $text4 ='Temperatura de realização do ensaio/análise';
// $text5 ='Certificado Calibração n°:           '. $cert1;
// $text6 ='Condições Ambientais';
// $cert2 ='EQ-QS: 008';
// $text7 ='    Paquímetro Universal:            ' .$cert2;
// $text8 ='Temperatura          22°C';
// $cert3 ='35929';
// $text9 = 'Certificado Calibração n°	    '.$cert3;
// $text10 ='Umidade		50%';
// $cert4 = 'EQ-QS: 012';
// $text11 ='    Termohigrômetro                    '. $cert4;
// $cert5 ='C/0535/19';
// $text12 ='Certificado Calibração n°	   ' .$cert5;
$conn->close();
function is_filled($value) {
    return $value !== null && $value !== '' && $value !== '-';
}
?>