<?php
session_start();
require_once '../config.php';

// Apenas administradores podem registrar novos usuários
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.html?message=unauthorized');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if (empty($username) || empty($password)) {
        // Redireciona de volta para a página de registro com uma mensagem de erro
        header('Location: ../registro.html?message=empty_fields');
        exit();
    }

    // Criptografa a senha
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $conn = connectToDatabase('_user');
    
    $sql = "INSERT INTO usuarios (username, password, role) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sss', $username, $hashed_password, $role);

    if ($stmt->execute()) {
        // Redireciona para uma página de sucesso ou para a lista de usuários
        header('Location: ../admin_dashboard.html?message=user_created');
        exit();
    } else {
        // Se houver um erro (ex: usuário duplicado), redireciona com erro
        header('Location: ../registro.html?message=creation_failed');
        exit();
    }

    $stmt->close();
    $conn->close();

} else {
    // Se não for POST, redireciona para a página de registro
    header('Location: ../registro.html');
    exit();
}
?>
