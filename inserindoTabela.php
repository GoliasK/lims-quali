<?php
require_once 'C:\xampp\htdocs\vendor\autoload.php';

// Inclui o arquivo de conexão com o banco de dados
require_once 'conector.php';

try {
    // Caminho para o arquivo Excel enviado pelo usuário
    $arquivo_excel = $_FILES["arquivo_excel"]["tmp_name"];

    // Carrega o arquivo Excel
    $objPHPExcel = \PhpOffice\PhpSpreadsheet\IOFactory::load($arquivo_excel);

    // Obtém a primeira planilha ativa
    $planilha_ativa = $objPHPExcel->getActiveSheet();

    // Prepara a consulta SQL
    $sql = "INSERT INTO clientes (COD_CLIENTE, cliente, Endereco, TELEFONE_1, TELEFONE_2, TELEFONE_3, TELEFONE_4, CNPJ, IE, EMAIL, END_EMPRESA, END_CORRESPONDENCIA) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    // Itera sobre as linhas da planilha (começando da linha 2, assumindo que a linha 1 são os cabeçalhos)
    foreach ($planilha_ativa->getRowIterator(2) as $linha) {
        $celulas = $linha->getCellIterator();

        // Extrai os dados de cada célula da linha
        $dados = [];
        foreach ($celulas as $celula) {
            $dados[] = $celula->getValue();
        }

        // Insere os dados no banco de dados
        $stmt->bind_param("ssssssssssss", $dados[0], $dados[1], $dados[2], $dados[3], $dados[4], $dados[5], $dados[6], $dados[7], $dados[8], $dados[9], $dados[10], $dados[11]);
        $stmt->execute();
    }

    // Fecha a consulta preparada
    $stmt->close();

} catch (Exception $e) {
    // Em caso de erro, exibir mensagem de erro
    echo 'Ocorreu um erro: ' . $e->getMessage();
}

// Fecha a conexão com o banco de dados
$conn->close();
?>
