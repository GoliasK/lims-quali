
<!-- esse php é voltado para gerar o pdf, de preferencia que ele funcione como uma coisa necessária para o php, pois ele é um php, e não um html.
já que considerando que esse site está funcionando, e ainda recebendo variavel de php mesmo assim  
Em analize: 0 
--><?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once '../config.php';
$conn = connectToDatabase('cliente');

use PhpOffice\PhpSpreadsheet\IOFactory;

try {
    $arquivo_excel = $_FILES["arquivo_excel"]["tmp_name"];
    $spreadsheet = IOFactory::load($arquivo_excel);
    $planilha_ativa = $spreadsheet->getActiveSheet();

    // Obtem o maior COD_CLIENTE atual
    $sql_max = "SELECT MAX(COD_CLIENTE) AS max_cod FROM clientes";
    $result = $conn->query($sql_max);
    $row = $result->fetch_assoc();
    $next_cod_cliente = $row['max_cod'] + 1;

    // Prepara o insert
    $insert_sql = "INSERT INTO clientes (COD_CLIENTE, Endereco, COD, TELEFONE_1, TELEFONE_2, TELEFONE_3, TELEFONE_4, CNPJ, IE, EMAIL, END_EMPRESA, END_CORRESPONDENCIA)
                   VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_sql);

    // Percorre as linhas da planilha (a partir da 2)
    foreach ($planilha_ativa->getRowIterator(2) as $linha) {
        $celulas = $linha->getCellIterator();
        $celulas->setIterateOnlyExistingCells(false);

        $dados = [];
        foreach ($celulas as $celula) {
            $dados[] = $celula->getValue();
        }

        // Preenche valores nulos se faltarem colunas
        while (count($dados) < 11) {
            $dados[] = null;
        }

        // Faz o bind dos dados e executa
        $stmt->bind_param(
            "isssssssssss",
            $next_cod_cliente,
            $dados[0], $dados[1], $dados[2], $dados[3], $dados[4],
            $dados[5], $dados[6], $dados[7], $dados[8], $dados[9], $dados[10]
        );

        if ($stmt->execute()) {
            echo "Registro $next_cod_cliente inserido com sucesso.<br>";
        } else {
            echo "Erro ao inserir registro $next_cod_cliente: " . $stmt->error . "<br>";
        }

        $next_cod_cliente++;
    }

    $stmt->close();
    echo "Importação concluída com sucesso.";

} catch (Exception $e) {
    echo 'Ocorreu um erro: ' . $e->getMessage();
}

$conn->close();
?>
