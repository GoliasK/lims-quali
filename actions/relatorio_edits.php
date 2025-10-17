<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Relatório do Teste</title>
  <style>
    #header {
      text-align: center;
      margin-bottom: 20px;
    }
    #content {
      margin-left: auto;
      margin-right: auto;
      width: 80%;
    }
  </style>
</head>
<body>

<div id="header">
    <h1>Relatório do Teste</h1>
</div>

<div id="content">
    <?php

     if(isset($_GET['ordem_servico']) && isset($_GET['tipo_teste'])) {
        // Obtém os valores dos parâmetros da URL
        $ordemServico = $_GET['ordem_servico'];
        $tipoTeste = $_GET['tipo_teste'];
        // Verifica o tipo de teste e personaliza o comportamento da página com base nele
        switch ($tipoTeste) {
            case 'analise_falhas':
                echo "<h2>Relatório do Teste de Análise Falhas</h2>";
                header("Location: ../templates/templat(falha).php");
                break;
            case 'analise_macrografica':
                echo "<h2>Relatório do Teste de Análise Macrográfica</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: ../templates/templatedit(macrografia).php");
                break;
            case 'analise_metalografica':
                echo "<h2>Relatório do Teste de Análise Metalográfica</h2>";
                header("Location: ../templates/templatedit(metalografica).php");
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'analise_quimica':
                echo "<h2>Relatório do Teste de Análise Química</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: ../templates/templatedit(quimica).php");
                break;
            case 'camada_endurecida':
                echo "<h2>Relatório do Teste de Camada Endurecida</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'ensaio_achatamento':
                echo "<h2>Relatório do Teste de Ensaio de Achatamento</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: ../templates/templatedit(achatamento).php");
                break;
            case 'ensaio_achatamento_reverso':
                echo "<h2>Relatório do Teste de Ensaio de Achatamento Reverso</h2>";
                header("Location: ../templates/templatedit(achatamento_reverso).php");
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                
                break;
            case 'ensaio_corrosao_G36':
                echo "<h2>Relatório do Teste de Ensaio de Corrosão G36</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'ensaio_corrosão_G48':
                echo "<h2>Relatório do Teste de Ensaio de Corrosão G48</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'ensaio_desgaste':
                echo "<h2>Relatório do Teste de Ensaio de Desgaste</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'ensaio_dobramento_face_raiz_asme':
                echo "<h2>Relatório do Teste de Ensaio de Dobramento Face Raiz ASME</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: ../templates/templatedit(ensaio_dobramento_face_raiz_asme).php");
                break;
            case 'ensaio_dobramento_face_raiz_AWSD1':
                echo "<h2>Relatório do Teste de Ensaio de Dobramento Face Raiz AWS D1</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                
                break;
            case 'ensaio_dobramento_lateral_ASME':
                echo "<h2>Relatório do Teste de Ensaio de Dobramento Lateral ASME</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: ../templates/templatedit(ensaio_dobramento_lateral_ASME).php");
                break;
            case 'ensaio_dobramento_lateral_AWSD1':
                echo "<h2>Relatório do Teste de Ensaio de Dobramento Lateral AWS D1</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'ensaio_durezaHRC':
                echo "<h2>Relatório do Teste de Ensaio de Dureza HRC</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: ../templates/templatedit(dureza(HRC).php");
                break;
            case 'ensaio_durezaHB':
                echo "<h2>Relatório do Teste de Ensaio de Dureza HB</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: ../templates/templatedit(dureza(HB)).php"); 
                break;
            case 'ensaio_durezaHV':
                echo "<h2>Relatório do Teste de Ensaio de Dureza HV</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: ../templates/templatedit(dureza(HV)).php"); 
                break;
            case 'ensaio_dureza_N133_HV':
                echo "<h2>Relatório do Teste de Ensaio de Dureza N133 HV</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'ensaio_expansao':
                echo "<h2>Relatório do Teste de Ensaio de Expansão</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: ../templates/templatedit(expansao).php");
                break;
            case 'ensaio_flangamento':
                echo "<h2>Relatório do Teste de Ensaio de Flangamento</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: ../templates/templatedit(flangeamento).php");
                break;
            case 'ensaio_nick_breack':
                echo "<h2>Relatório do Teste de Ensaio Nick Breack</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'ensaio_tracao':
                echo "<h2>Relatório do Teste de Ensaio de Tração</h2>";
                header("Location: ../templates/templatedit(tracao).php");

                break;
            case 'ensaio_tracao_solda_ASME_IX':
                header("Location: ../templates/templatedit(ensaio_tracao_solda_ASME_IX).php");
                
                echo "<h2>Relatório do Teste de Ensaio de Tração de Solda ASME IX</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'ensaio_tracao_solda_AWSD1':
                echo "<h2>Relatório do Teste de Ensaio de Tração de Solda AWS D1</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'especificacao':
                echo "<h2>Relatório do Teste de Especificação</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'impacto_charpy':
                echo "<h2>Relatório do Teste de Impacto Charpy</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: ../templates/templatedit(impacto_charpy).php");
                break;
            case 'macrografia_ASMED1':
                echo "<h2>Relatório do Teste de Macrografia ASME D1</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'macrografica_ASME_IX':
                echo "<h2>Relatório do Teste de Macrográfica ASME IX</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'medicao_camada_endurecimento':
                echo "<h2>Relatório do Teste de Medição da Camada de Endurecimento</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'qualificação':
                echo "<h2>Relatório do Teste de Qualificação</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'teste_de_fratura_ASME_IX':
                echo "<h2>Relatório do Teste de Fratura ASME IX</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'teste_fratura_AWS1':
                echo "<h2>Relatório do Teste de Fratura AWS 1</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            case 'tratamento_térmico_CPS':
                echo "<h2>Relatório do Teste de Tratamento Térmico CPS</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                break;
            default:
                echo "<h2>Relatório do Teste</h2>";
                echo "<p>Tipo de Teste não reconhecido: $tipoTeste</p>";
                break;
        }
    } else {
    
        // Se os parâmetros não foram passados na URL, exiba uma mensagem de erro
        echo "<h2>Erro: Parâmetros não foram passados na URL.</h2>";
        // Não há necessidade de exibir $ordem_servico e $tipo_teste aqui, pois eles são undefined nesta condição
    
    }
    ?>
</div>

</body>
</html>
