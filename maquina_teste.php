<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Maquinas</title>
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

     if(isset($_GET['tipo_teste'])) {

        $tipoTeste = $_GET['tipo_teste'];
        // Verifica o tipo de teste e personaliza o comportamento da página com base nele
        switch ($tipoTeste) {
            
            case 'analise_macrografica':
                echo "<h2>Maquinas de Macrográfica</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templatmaki(macrografia).php");
                break;
            case 'analise_metalografica':
                echo "<h2>Maquina de Metalográfica</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templatmaki(metalografica).php"); 
                break;
            case 'analise_quimica':
                echo "<h2>Maquina de Química</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templatmaki(analise_quimica).php"); 
            break;
            case 'ensaio_achatamento':
                echo "<h2>Maquina de Achatamento</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templatmaki(ensaio_achatamento).php"); 
            break;
            case 'ensaio_achatamento_reverso':
                echo "<h2>Maquina de Achatamento Reverso</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templat(ensaio_achatamento_reverso).php"); 
            break;
            case 'ensaio_dobramento_face_raiz_asme':
                echo "<h2>Maquina de Dobramento Face Raiz ASME</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templat(ensaio_dobramento_face_raiz_asme).php"); 
            break;
            case 'ensaio_dobramento_lateral_asme':
                echo "<h2>Maquina de Dobramento Lateral ASME</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templat(ensaio_dobramento_lateral_asme).php"); 
            break;
            case 'ensaio_durezahb':
                echo "<h2>Maquina de Dureza HB</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templat(Dobramento Lateral ASME).php"); 
            break;
            case 'ensaio_durezahrc':
                echo "<h2>Maquina de Dureza HRC</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templat(ensaio_durezahrc).php"); 
            break;
            case 'ensaio_durezahv':
                echo "<h2>Maquina de Dureza HV</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templat(ensaio_durezahv).php"); 
            break;
            case 'ensaio_expansao':
                echo "<h2>Maquina de Expansão</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templat(ensaio_expansao).php"); 
            break;
            case 'ensaio_flangamento':
                echo "<h2>Maquina de Flagamento</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templat(ensaio_flangamento).php"); 
            break;
            case 'ensaio_tracao':
                echo "<h2>Maquina de Tração</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templat(ensaio_tracao).php"); 
            break;
            case 'ensaio_tracao_solda_asme_ix':
                echo "<h2>Maquina de Tração de Solda ASME IX</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templat(ensaio_tracao_solda_asme_ix).php"); 
            break;
            case 'impacto_charpy':
                echo "<h2>Maquina de Impacto Charpy</h2>";
                // Adicione aqui os formulários ou campos de entrada específicos para este tipo de teste
                header("Location: templat(impacto_charpy).php"); 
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
