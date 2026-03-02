<?php
// actions/setup_admin.php
// ATENÇÃO: Execute este script uma vez e depois o apague do servidor!

require_once '../config.php';

// --- Configurações ---
$admin_username = 'admin';
$admin_password = 'password123'; // Troque esta senha após o primeiro login!
// -------------------

// Conecta ao banco de dados de cadastro
$conn = connectToDatabase('_cadastro');

// 1. Cria a tabela 'usuarios' se ela não existir
$create_table_sql = "
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

if ($conn->query($create_table_sql) === TRUE) {
    echo "Tabela 'usuarios' verificada/criada com sucesso.<br>";
} else {
    die("Erro ao criar a tabela 'usuarios': " . $conn->error . "<br>");
}

// 2. Verifica se o usuário 'admin' já existe
$check_user_sql = "SELECT id FROM `usuarios` WHERE `username` = ?";
$stmt = $conn->prepare($check_user_sql);
$stmt->bind_param('s', $admin_username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "O usuário '$admin_username' já existe. Nenhum novo usuário foi criado.<br>";
} else {
    // 3. Insere o novo usuário admin com senha hasheada
    $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

    $insert_sql = "INSERT INTO `usuarios` (username, password) VALUES (?, ?)";
    $stmt_insert = $conn->prepare($insert_sql);
    $stmt_insert->bind_param('ss', $admin_username, $hashed_password);

    if ($stmt_insert->execute()) {
        echo "Usuário '$admin_username' criado com sucesso!<br>";
        echo "<strong>Senha temporária:</strong> " . htmlspecialchars($admin_password) . "<br>";
        echo "<strong>AVISO:</strong> Apague este arquivo (setup_admin.php) imediatamente!<br>";
    } else {
        echo "Erro ao criar o usuário admin: " . $stmt_insert->error . "<br>";
    }
    $stmt_insert->close();
}

$stmt->close();
$conn->close();

echo "Processo de configuração finalizado.";
?>
