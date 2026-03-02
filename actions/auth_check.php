<?php
session_start();

// Verifica se o usuário está logado E se tem a permissão de admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    // Store the requested URL in the session
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];

    // Determine the correct path to login.html
    // If the current script is in a subdirectory, we might need to go up one level.
    $path_to_login = (basename(dirname($_SERVER['PHP_SELF'])) === 'actions') ? '../login.html' : 'login.html';
    header('Location: ' . $path_to_login . '?message=unauthorized');
    exit();
}
?>
