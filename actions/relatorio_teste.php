<?php
session_start();

if(isset($_GET['ordem_servico']) && isset($_GET['tipo_teste'])) {
    // Obtém os valores dos parâmetros da URL
    $ordemServico = $_GET['ordem_servico'];
    $tipoTeste = $_GET['tipo_teste'];

    // Salva na sessão para que o template possa usar
    $_SESSION['ordem_servico'] = $ordemServico;

    // Verifica o tipo de teste e redireciona para o template apropriado
    switch ($tipoTeste) {
        case 'analise_falhas':
            // header("Location: ../templates/templat(falha).php");
            echo "<h2>Relatório do Teste de Análise Falhas</h2>";
            break;
        case 'analise_macrografica':
            header("Location: ../templates/templat(macrografia).php");
            exit();
        case 'analise_metalografica':
            header("Location: ../templates/templat(metalografica).php");
            exit();
        case 'analise_quimica':
            header("Location: ../templates/templat(quimica).php");
            exit();
        case 'camada_endurecida':
            echo "<h2>Relatório do Teste de Camada Endurecida</h2>";
            break;
        case 'ensaio_achatamento':
            header("Location: ../templates/templat(achatamento).php");
            exit();
        case 'ensaio_achatamento_reverso':
            header("Location: ../templates/templat(achatamento_reverso).php");
            exit();
        case 'ensaio_corrosao_G36':
            echo "<h2>Relatório do Teste de Ensaio de Corrosão G36</h2>";
            break;
        case 'ensaio_corrosão_G48':
            echo "<h2>Relatório do Teste de Ensaio de Corrosão G48</h2>";
            break;
        case 'ensaio_desgaste':
            echo "<h2>Relatório do Teste de Ensaio de Desgaste</h2>";
            break;
        case 'ensaio_dobramento_face_raiz_ASME':
            echo "<h2>Relatório do Teste de Ensaio de Dobramento Face Raiz ASME</h2>";
            break;
        case 'ensaio_dobramento_face_raiz_asme':
            header("Location: ../templates/templat(ensaio_dobramento_face_raiz_asme).php");
            exit();
        case 'ensaio_dobramento_lateral_ASME':
            header("Location: ../templates/templat(ensaio_dobramento_lateral_ASME).php");
            exit();
        case 'ensaio_dobramento_lateral_AWSD1':
            echo "<h2>Relatório do Teste de Ensaio de Dobramento Lateral AWS D1</h2>";
            break;
        case 'ensaio_durezaHRC':
            header("Location: ../templates/templat(dureza(HRC).php");
            exit();
        case 'ensaio_durezaHB':
            header("Location: ../templates/templat(dureza(HB)).php");
            exit();
        case 'ensaio_durezaHV':
            header("Location: ../templates/templat(dureza(HV)).php");
            exit();
        case 'ensaio_dureza_N133_HV':
            echo "<h2>Relatório do Teste de Ensaio de Dureza N133 HV</h2>";
            break;
        case 'ensaio_expansao':
            header("Location: ../templates/templat(expansao).php");
            exit();
        case 'ensaio_flangamento':
            header("Location: ../templates/templat(flangeamento).php");
            exit();
        case 'ensaio_nick_breack':
            echo "<h2>Relatório do Teste de Ensaio Nick Breack</h2>";
            break;
        case 'ensaio_tracao':
            header("Location: ../templates/templat(tracao).php");
            exit();
        case 'ensaio_tracao_solda_ASME_IX':
            header("Location: ../templates/templat(ensaio_tracao_solda_ASME_IX).php");
            exit();
        case 'ensaio_tracao_solda_AWSD1':
            echo "<h2>Relatório do Teste de Ensaio de Tração de Solda AWS D1</h2>";
            break;
        case 'especificacao':
            echo "<h2>Relatório do Teste de Especificação</h2>";
            break;
        case 'impacto_charpy':
            header("Location: ../templates/templat(impacto_charpy).php");
            exit();
        case 'macrografia_ASMED1':
            echo "<h2>Relatório do Teste de Macrografia ASME D1</h2>";
            break;
        case 'macrografica_ASME_IX':
            echo "<h2>Relatório do Teste de Macrográfica ASME IX</h2>";
            break;
        case 'medicao_camada_endurecimento':
            echo "<h2>Relatório do Teste de Medição da Camada de Endurecimento</h2>";
            break;
        case 'qualificação':
            echo "<h2>Relatório do Teste de Qualificação</h2>";
            break;
        case 'teste_de_fratura_ASME_IX':
            echo "<h2>Relatório do Teste de Fratura ASME IX</h2>";
            break;
        case 'teste_fratura_AWS1':
            echo "<h2>Relatório do Teste de Fratura AWS 1</h2>";
            break;
        case 'tratamento_térmico_CPS':
            echo "<h2>Relatório do Teste de Tratamento Térmico CPS</h2>";
            break;
        default:
            echo "<h2>Relatório do Teste</h2>";
            echo "<p>Tipo de Teste não reconhecido: $tipoTeste</p>";
            break;
    }
} else {
    // Se os parâmetros não foram passados na URL, exiba uma mensagem de erro
    echo "<h2>Erro: Parâmetros não foram passados na URL.</h2>";
}
?>
