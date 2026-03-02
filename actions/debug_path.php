<?php
echo "<h1>Debug de Caminho do Autoloader</h1>";

// O diretório onde este script (debug_path.php) está localizado.
$currentDir = __DIR__;
echo "<p>Diretório atual do script: <strong>" . htmlspecialchars($currentDir) . "</strong></p>";

// O caminho para o arquivo autoload.php, relativo a este script.
$autoloaderPath = $currentDir . '/../vendor/autoload.php';
echo "<p>Tentando encontrar o autoloader em: <strong>" . htmlspecialchars(realpath($autoloaderPath) ?: $autoloaderPath) . "</strong></p>";

// Verifica se o arquivo existe
if (file_exists($autoloaderPath)) {
    echo "<p style='color:green; font-weight:bold;'>SUCESSO: O arquivo 'autoload.php' foi encontrado!</p>";

    // Verifica se o arquivo pode ser lido
    if (is_readable($autoloaderPath)) {
        echo "<p style='color:green; font-weight:bold;'>SUCESSO: O arquivo 'autoload.php' tem permissão de leitura.</p>";
        echo "<p>A causa do problema provavelmente não é o caminho ou a permissão do autoloader. Pode ser um problema de upload incompleto ou configuração do servidor.</p>";
    } else {
        echo "<p style='color:red; font-weight:bold;'>ERRO: O arquivo 'autoload.php' foi encontrado, mas NÃO PODE ser lido.</p>";
        echo "<p><strong>Ação Sugerida:</strong> Verifique as permissões do arquivo e da pasta 'vendor' no seu servidor. Permissões de pasta devem ser '755' e de arquivo '644'.</p>";
    }
} else {
    echo "<p style='color:red; font-weight:bold;'>ERRO: O arquivo 'autoload.php' NÃO foi encontrado no caminho esperado.</p>";
    echo "<p><strong>Ação Sugerida:</strong> Confirme que você enviou a pasta 'vendor' para o diretório raiz do seu site (public_html), de forma que a estrutura seja '/public_html/vendor/'.</p>";
}
?>
