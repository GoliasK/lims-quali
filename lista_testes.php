<?php

$ordem_servico = $_POST['ordem_servico'];


// Estabelecer a conexão com o banco de dados 'cadastro'
$servername = "localhost";
$username = "root";
$password = "";
$database = "cadastro";

// Crie a conexão com o banco de dados 'cadastro'
$conn = new mysqli($servername, $username, $password, $database);

// Verifica se a conexão foi estabelecida com sucesso
if ($conn->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conn->connect_error);
}

// Estabelecer a conexão com o banco de dados 'relatorios'
$database = "relatorios";
$ronn = new mysqli($servername, $username, $password, $database);

// Verifica se a conexão foi estabelecida com sucesso
if ($ronn->connect_error) {
    die("Falha na conexão com o banco de dados: " . $ronn->connect_error);
}

$sql3 = "SELECT versao FROM amostra WHERE id = '$ordem_servico' ORDER BY versao DESC LIMIT 1";
$result3 = $conn->query($sql3);
$row3 = $result3->fetch_assoc();
$versao = $row3["versao"];
echo $versao;
echo "<br>";
// Definir os tipos de teste em um array
$tiposTeste = [
    'analise_falhas',
    'analise_macrografica',
    'macrografia_ASMED1',
    'macrografica_ASME_IX',
    'analise_metalografica',
    'analise_quimica',
    'camada_endurecida',
    'impacto_charpy',
    'ensaio_achatamento',
    'ensaio_achatamento_reverso',
    'ensaio_corrosao_G36',
    'ensaio_corrosão_G48',
    'ensaio_desgaste',
    'ensaio_dobramento_face_raiz_AWSD1',
    'ensaio_dobramento_face_raiz_ASME',
    'ensaio_dobramento_lateral_ASME',
    'ensaio_dobramento_lateral_AWSD1',
    'ensaio_durezaHRC',
    'ensaio_durezaHB',
    'ensaio_durezaHV',
    'ensaio_dureza_N133_HV',
    'ensaio_expansao',
    'ensaio_flangamento',
    'ensaio_nick_breack',
    'ensaio_tracao',
    'ensaio_tracao_solda_AWSD1',
    'ensaio_tracao_solda_ASME_IX',
    'teste_de_fratura_ASME_IX',
    'teste_fratura_AWS1',
    'tratamento_térmico_CPS',
    'medicao_camada_endurecimento',
    'qualificação',
    'especificacao',

];

// Inicializar o array de dados

$data = array_fill_keys($tiposTeste, null);

// Definir explicitamente a chave 'versao'
$data['versao'] = $versao;

// Loop para obter os valores de cada teste
foreach ($tiposTeste as $tipoTeste) {
    // Executa a consulta SQL para obter o valor do teste atual
    $sql = "SELECT {$tipoTeste} FROM {$tipoTeste} WHERE id = '{$ordem_servico}' ORDER BY versao DESC LIMIT 1";
    $result = $ronn->query($sql);

    // Verifica se a consulta foi bem-sucedida
    if ($result) {
        $row = $result->fetch_assoc();
        // Verifica se a coluna está presente no resultado da consulta antes de atribuir o valor
        if (isset($row[$tipoTeste])) {
            $data[$tipoTeste] = $row[$tipoTeste];
        } 
    }
}

if (array_key_exists('versao', $data)) {
    $versao = $data['versao'];
} 

// Função para exibir o estado do teste
function exibirTeste($tipoTeste, $ordem_servico, $data, $ronn) {
    // Obter o valor do teste
    $valorTeste = $data[$tipoTeste];

    // Verificar se o teste foi realizado
    if ($valorTeste !== null) {
        // Obter o estado do teste
        $sql = "SELECT estadoSql FROM {$tipoTeste} WHERE id = $ordem_servico ORDER BY versao DESC LIMIT 1";
        $result = $ronn->query($sql);
        
        // Verifica se a consulta foi bem-sucedida
        if ($result) {
            $rowEstado = $result->fetch_assoc();
            $estado = $rowEstado['estadoSql'];
            
            // Define a classe com base no estado
            switch ($estado) {
                case 0:
                    $class = "recem-gerado";
                    break;
                case 1:
                    $class = "estado-pendente";
                    break;
                case 2:
                    $class = "estado-finalizada";
                    break;
                default:
                    $class = "";
                    break;
            }
            // Exibir o teste com o estado e a classe correspondente
            echo "<a href='relatorio_teste.php?ordem_servico={$ordem_servico}&tipo_teste={$tipoTeste}'>{$tipoTeste} ({$estado})</a><br>";
        } 
    } 
}


// Uso da função
$tipoTeste = 'analise_falhas';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

$tipoTeste = 'analise_macrografica';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);
// Uso da função para 'macrografia_ASMED1'
$tipoTeste = 'macrografia_ASMED1';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'macrografica_ASME_IX'
$tipoTeste = 'macrografica_ASME_IX';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'analise_metalografica'
$tipoTeste = 'analise_metalografica';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'analise_quimica'
$tipoTeste = 'analise_quimica';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'camada_endurecida'
$tipoTeste = 'camada_endurecida';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'impacto_charpy'
$tipoTeste = 'impacto_charpy';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_achatamento'
$tipoTeste = 'ensaio_achatamento';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);
// Uso da função para 'ensaio_achatamento_reverso'
$tipoTeste = 'ensaio_achatamento_reverso';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_corrosao_G36'
$tipoTeste = 'ensaio_corrosao_G36';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_corrosão_G48'
$tipoTeste = 'ensaio_corrosão_G48';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_desgaste'
$tipoTeste = 'ensaio_desgaste';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_dobramento_face_raiz_AWSD1'
$tipoTeste = 'ensaio_dobramento_face_raiz_AWSD1';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_dobramento_face_raiz_ASME'
$tipoTeste = 'ensaio_dobramento_face_raiz_ASME';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_dobramento_lateral_ASME'
$tipoTeste = 'ensaio_dobramento_lateral_ASME';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_dobramento_lateral_AWSD1'
$tipoTeste = 'ensaio_dobramento_lateral_AWSD1';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);
// Uso da função para 'ensaio_durezaHRC'
$tipoTeste = 'ensaio_durezaHRC';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_durezaHB'
$tipoTeste = 'ensaio_durezaHB';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_durezaHV'
$tipoTeste = 'ensaio_durezaHV';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_dureza_N133_HV'
$tipoTeste = 'ensaio_dureza_N133_HV';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_expansao'
$tipoTeste = 'ensaio_expansao';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_flangamento'
$tipoTeste = 'ensaio_flangamento';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_nick_breack'
$tipoTeste = 'ensaio_nick_breack';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);
// Uso da função para 'ensaio_tracao'
$tipoTeste = 'ensaio_tracao';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_tracao_solda_AWSD1'
$tipoTeste = 'ensaio_tracao_solda_AWSD1';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'ensaio_tracao_solda_ASME_IX'
$tipoTeste = 'ensaio_tracao_solda_ASME_IX';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'teste_de_fratura_ASME_IX'
$tipoTeste = 'teste_de_fratura_ASME_IX';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'teste_fratura_AWS1'
$tipoTeste = 'teste_fratura_AWS1';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'tratamento_térmico_CPS'
$tipoTeste = 'tratamento_térmico_CPS';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'medicao_camada_endurecimento'
$tipoTeste = 'medicao_camada_endurecimento';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'qualificação'
$tipoTeste = 'qualificação';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);

// Uso da função para 'especificacao'
$tipoTeste = 'especificacao';
exibirTeste($tipoTeste, $ordem_servico, $data, $ronn);













//         $sql = "SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'amostra' AND COLUMN_NAME NOT IN ('id', 'Versão', 'cliente', 'Amostra', 'material', 'prioridade', 'COD_CLIENTE', 'Técnico Responsável','tecnico_responsavel','data_saida', 'MES', 'Data de Entrada', 'Data prevista', 'Data real de saida', 'data_entrada', 'data_prevista')";
//         $result = $conn->query($sql);

//         if ($result->num_rows > 0) {
//             while($row = $result->fetch_assoc()) {
//                 $tipoTeste = $row['COLUMN_NAME'];

//                 $estadoSql = "SELECT estadoSql FROM $tipoTeste WHERE versao = '$versao' ORDER BY versao DESC LIMIT 1";
                

//                 $estadoResult = $ronn->query($estadoSql);

//                 if ($estadoResult === false) {
//                     echo "Erro na consulta: " . $ronn->error . "<br>";
//                 }

//                 if ($estadoResult->num_rows > 0) {
//                     $rowEstado = $estadoResult->fetch_assoc();
//                     $estado = $rowEstado['estadoSql'];
//                     echo "Estado: " . $estado . "<br>";

//                     switch ($estado) {
//                         case 0:
//                             $class = "estado-inalterada";
//                             break;
//                         case 1:
//                             $class = "estado-pendente";
//                             break;
//                         case 2:
//                             $class = "estado-finalizada";
//                             break;
//                         default:
//                             $class = "";
//                             break;
//                     }

//                     echo "<a class='tipo-teste $class' href='relatorio_teste.php?ordem_servico=$ordem_servico&tipo_teste=$tipoTeste'>$tipoTeste ($estado)</a><br>";
//                 } else {
//                     // echo "Nenhum resultado encontrado para $tipoTeste<br>";
//                 }
//             }
//         } else {
//             echo "Nenhum tipo de teste encontrado<br>";
//         }
//     } else {
//         echo "Nenhuma OS encontrada para o ID fornecido<br>";
//     }

//     // Fecha a conexão com o banco de dados
//     $conn->close();
//     $ronn->close();
// } else {
//     echo "Nenhuma ordem de serviço fornecida via URL";
// }
// ?>
