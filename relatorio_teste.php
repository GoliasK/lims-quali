<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Nova Página</title>
</head>
<body>

<h1>Conteúdo da Nova Página</h1>

<?php
// Verifica se os parâmetros da URL foram passados
if(isset($_GET['ordem_servico']) && isset($_GET['tipo_teste'])) {
    // Obtém os valores dos parâmetros da URL
    $ordemServico = $_GET['ordem_servico'];
    $tipoTeste = $_GET['tipo_teste'];
    
    // Exibe os valores dos parâmetros
    echo "<p>Ordem de Serviço: $ordemServico</p>";
    echo "<p>Tipo de Teste: $tipoTeste</p>";
} else {
    echo "<p>Parâmetros não foram passados na URL.</p>";
}
?>

</body>
</html>
