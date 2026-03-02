<?php
require_once 'actions/auth_user.php';
// session_start() is already called in auth_user.php
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Usuário</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Painel do Usuário</h1>
        <nav>
            <a href="actions/logout.php">Sair</a>
        </nav>
    </header>
    <main class="apresentacao">
        <div class="apresentacao__conteudo">
            <h2 class="apresentacao__conteudo__titulo">Bem-vindo, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Usuário'); ?>!</h2>
            <p class="apresentacao__conteudo__texto">Use o link abaixo para acessar a página principal e realizar os cadastros.</p>
            <div class="apresentacao__links">
                <a href="index.html" class="apresentacao__links__link">Ir para a Página Principal</a>
            </div>
        </div>
    </main>
</body>
</html>