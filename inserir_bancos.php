<!-- esse php é voltado para gerar o pdf, de preferencia que ele funcione como uma coisa necessária para o php, pois ele é um php, e não um html.
já que considerando que esse site está funcionando, e ainda recebendo variavel de php mesmo assim  
Em analize: 0 
-->
<?php
require 'vendor/autoload.php'; // PhpSpreadsheet autoload
use PhpOffice\PhpSpreadsheet\IOFactory;

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "cadastro";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["arquivo_excel"])) {
try {
    $arquivo_excel = $_FILES["arquivo_excel"]["tmp_name"];
    $spreadsheet = IOFactory::load($arquivo_excel);
    $planilha_ativa = $spreadsheet->getActiveSheet();
    $highestRow = $planilha_ativa->getHighestRow();

    for ($row = 2; $row <= $highestRow; $row++) {
        $analise_metalografica = $planilha_ativa->getCell("A$row")->getValue();
        $analise_quimica =       $planilha_ativa->getCell("B$row")->getValue();
        $ensaio_tracao =         $planilha_ativa->getCell("C$row")->getValue();
        $dureza_de_superficie =  $planilha_ativa->getCell("D$row")->getValue();
        $dureza_de_nucleo =      $planilha_ativa->getCell("E$row")->getValue();
        $ensaio_durezaHV =       $planilha_ativa->getCell("F$row")->getValue();
        $impacto_charpy =        $planilha_ativa->getCell("G$row")->getValue();
        $analise_macrografica =  $planilha_ativa->getCell("H$row")->getValue();
        $analise_metalurgica =   $planilha_ativa->getCell("I$row")->getValue();
        $ensaio_achatamento =    $planilha_ativa->getCell("J$row")->getValue();
        $ensaio_expansao =       $planilha_ativa->getCell("K$row")->getValue();
        $ensaio_flangamento =    $planilha_ativa->getCell("L$row")->getValue();
        $profundidade_de_camada_endurecida = $planilha_ativa->getCell("M$row")->getValue();
        $ensaio_corrosao =       $planilha_ativa->getCell("N$row")->getValue();
        $ensaio_dobramento =     $planilha_ativa->getCell("O$row")->getValue();
        $qualificacao_de_soldador = $planilha_ativa->getCell("P$row")->getValue();
        $eps =                   $planilha_ativa->getCell("Q$row")->getValue();
        $tratamento_termico =    $planilha_ativa->getCell("R$row")->getValue();
        $analise_de_falhas =     $planilha_ativa->getCell("S$row")->getValue();
        $ensaio_dimensional =    $planilha_ativa->getCell("T$row")->getValue();
        $salt_spray =            $planilha_ativa->getCell("U$row")->getValue();
        $os =                    $planilha_ativa->getCell("V$row")->getValue();
        $amostra =               $planilha_ativa->getCell("W$row")->getValue();
        $material =              $planilha_ativa->getCell("X$row")->getValue();
        $cliente =               $planilha_ativa->getCell("Y$row")->getValue();
        $cliente_id =            $planilha_ativa->getCell("Z$row")->getValue();
        $responsavel =           $planilha_ativa->getCell("AA$row")->getValue();
        $prioridade =            $planilha_ativa->getCell("AB$row")->getValue();
        $mes =                   $planilha_ativa->getCell("AC$row")->getValue();
        $data_entrada =          $planilha_ativa->getCell("AD$row")->getValue();
        $data_prevista =         $planilha_ativa->getCell("AE$row")->getValue();
        $data_real_de_saida =    $planilha_ativa->getCell("AF$row")->getValue();
        $status =                $planilha_ativa->getCell("AG$row")->getValue();
        $nProposta =             $planilha_ativa->getCell("AH$row")->getValue();
        $versao = $os; 
        // INSIRA os nomes corretos das colunas abaixo (como estão no seu banco de dados!)

// Debugging: Check the number of columns and values
var_dump($analise_metalografica, $analise_quimica, $versao, $ensaio_tracao, $dureza_de_superficie, $dureza_de_nucleo,
    $ensaio_durezaHV, $analise_macrografica, $impacto_charpy, $analise_metalurgica, $ensaio_achatamento,
    $ensaio_expansao, $ensaio_flangamento, $profundidade_de_camada_endurecida, $ensaio_corrosao,
    $ensaio_dobramento, $qualificacao_de_soldador, $eps, $tratamento_termico, $analise_de_falhas,
    $ensaio_dimensional, $salt_spray, $os, $amostra, $material, $cliente, $responsavel, $prioridade, $mes,
    $data_entrada, $data_prevista, $data_real_de_saida, $status, $nProposta);

// Check the number of placeholders and values

// Adjust the query and bind_param if necessary
$sql = "INSERT INTO amostra (
    analise_metalografica, analise_quimica, versao, ensaio_tracao, dureza_de_superficie, dureza_de_nucleo,
    ensaio_durezaHV, analise_macrografica, impacto_charpy, analise_metalurgica, ensaio_achatamento,
    ensaio_expansao, ensaio_flangamento, profundidade_de_camada_endurecida, ensaio_corrosao,
    ensaio_dobramento, qualificação, especificacao, tratamento_térmico_CPS, analise_falhas,
    ensaio_dimensional, salt_spray, id, amostra, material, cliente, tecnico_responsavel, prioridade, mes,
    data_entrada, data_prevista, data_saida, status, nProposta
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// Agora sim! Aqui está tudo definido corretamente
echo "Number of placeholders: " . substr_count($sql, '?') . "<br>";
echo "Number of values: " . count([/* seus valores aqui */]) . "<br>";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssssssssssssssssssssssssssssssssss", // 34 's'
    $analise_metalografica, $analise_quimica, $versao, $ensaio_tracao, $dureza_de_superficie, $dureza_de_nucleo,
    $ensaio_durezaHV, $analise_macrografica, $impacto_charpy, $analise_metalurgica, $ensaio_achatamento,
    $ensaio_expansao, $ensaio_flangamento, $profundidade_de_camada_endurecida, $ensaio_corrosao,
    $ensaio_dobramento, $qualificacao_de_soldador, $eps, $tratamento_termico, $analise_de_falhas,
    $ensaio_dimensional, $salt_spray, $os, $amostra, $material, $cliente, $responsavel, $prioridade, $mes,
    $data_entrada, $data_prevista, $data_real_de_saida, $status, $nProposta
);

echo "Number of placeholders: " . substr_count($sql, '?') . "<br>";
echo "Number of values: " . count([$analise_metalografica, $analise_quimica, $versao, $ensaio_tracao, $dureza_de_superficie, $dureza_de_nucleo,
    $ensaio_durezaHV, $analise_macrografica, $impacto_charpy, $analise_metalurgica, $ensaio_achatamento,
    $ensaio_expansao, $ensaio_flangamento, $profundidade_de_camada_endurecida, $ensaio_corrosao,
    $ensaio_dobramento, $qualificacao_de_soldador, $eps, $tratamento_termico, $analise_de_falhas,
    $ensaio_dimensional, $salt_spray, $os, $amostra, $material, $cliente, $responsavel, $prioridade, $mes,
    $data_entrada, $data_prevista, $data_real_de_saida, $status, $nProposta]) . "<br>";


if ($stmt->execute()) {
    echo "Registro inserido com sucesso para o cliente: $cliente<br>";
} else {
    echo "Erro ao inserir registro para o cliente: $cliente - " . $stmt->error . "<br>";
}
    }

        echo "<br>Importação concluída com sucesso.";
    } catch (Exception $e) {
        echo "Erro ao processar o arquivo: " . $e->getMessage();
    }
} else {
    echo "Nenhum arquivo foi enviado.";
}

$conn->close();
?>
