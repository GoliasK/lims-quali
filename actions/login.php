<?php
session_start();
require_once '../config.php';

// Se o usuário já está logado, redireciona para a página inicial
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.html');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        header('Location: ../login.html?message=invalid_credentials');
        exit();
    }

    $conn = connectToDatabase('_user');
    
    // Adicionado 'id' e 'role' na consulta SQL
    $sql = "SELECT id, password, role FROM usuarios WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        


        // Verifica a senha
        if (password_verify($password, $user['password'])) {
            // Credenciais corretas, regenera a sessão e define as variáveis
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $user['role']; // Armazena a role do usuário

            // Define a variável de sessão específica para admin
            if ($user['role'] === 'admin') {
                $_SESSION['admin_logged_in'] = true;
            }

            // Redireciona com base na role
            if (isset($_SESSION['redirect_url'])) {
                $redirect_url = $_SESSION['redirect_url'];
                unset($_SESSION['redirect_url']);
                header('Location: ' . $redirect_url);
            } else {
                if ($user['role'] === 'admin') {
                    header('Location: ../index.html');
                } else {
                    header('Location: ../user_dashboard.php');
                }
            }
            exit();
        }
    }

    // Credenciais inválidas ou usuário não encontrado
    header('Location: ../login.html?message=invalid_credentials');
    exit();

} else {
    // Se não for uma requisição POST, redireciona para a página de login
    header('Location: ../login.html');
    exit();
}
?>