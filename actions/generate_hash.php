<?php
// actions/generate_hash.php

if (isset($_GET['password'])) {
    $password = $_GET['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    echo "<h1>Gerador de Hash de Senha</h1>";
    echo "<p><strong>Senha Original:</strong> " . htmlspecialchars($password) . "</p>";
    echo "<p><strong>Senha Criptografada (Hash):</strong></p>";
    echo "<textarea rows='3' cols='80' readonly>" . htmlspecialchars($hashed_password) . "</textarea>";
    echo "<p>Copie este hash e cole no campo 'password' da sua tabela 'usuarios' no phpMyAdmin.</p>";
} else {
    echo "<h1>Gerador de Hash de Senha</h1>";
    echo "<p>Por favor, forneça uma senha na URL. Exemplo:</p>";
    echo "<p><code>generate_hash.php?password=sua_senha_aqui</code></p>";
}
?>