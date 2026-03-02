<?php
// config.php

// --- Detecção de Ambiente ---
// Verifica se o script está rodando em um servidor local (localhost)
$is_local_environment = in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1']);


if ($is_local_environment) {
    // ***************************************************
    // --- AMBIENTE DE DESENVOLVIMENTO (LOCAL / XAMPP) ---
    // ***************************************************

    // Exibe todos os erros no ambiente local para facilitar a depuração
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // --- Configurações do Banco de Dados Local ---
    define('DB_HOST', 'localhost');
    define('DB_USER', 'root');      // Usuário padrão do XAMPP
    define('DB_PASSWORD', '');      // Senha padrão do XAMPP é vazia

    /**
     * Conecta ao banco de dados no ambiente local.
     * O nome do banco de dados é passado diretamente.
     */
    function connectToDatabase($database_name) {
        // Cria uma nova conexão MySQL
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, $database_name);
        
        // Verifica se houve um erro na conexão
        if ($conn->connect_error) {
            // Encerra o script e exibe uma mensagem de erro clara
            die("Erro de Conexão (Local): Não foi possível conectar ao banco de dados '<strong>" . htmlspecialchars($database_name) . "</strong>'.<br>Erro: " . $conn->connect_error);
        }
        
        // Define o charset para UTF-8 para evitar problemas com acentuação
        $conn->set_charset("utf8");
        
        // Retorna o objeto de conexão bem-sucedida
        return $conn;
    }

} else {
    // ******************************************
    // --- AMBIENTE DE PRODUÇÃO (HOSTINGER) ---
    // ******************************************

    // Em produção, idealmente, os erros seriam logados em vez de exibidos.
    // Mantido para depuração temporária, conforme original.
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // --- Configurações do Banco de Dados de Produção ---
    define('DB_HOST', 'localhost'); // Geralmente 'localhost' na Hostinger também
    define('DB_PASSWORD', 'Arrroz123'); // Sua senha de produção

    // Mapeamento de nomes de banco de dados para nomes de usuário em produção
        $db_users = [
            'u203222316_u123_cadastro' => 'u203222316_u123_cad_user',
            'u203222316_u123_cliente' => 'u203222316_u123_cli_user',
            'u203222316_u123_maquinas' => 'u203222316_u123_maq_user',
            'u203222316_u123_material' => 'u203222316_u123_mat_user',
            'u203222316_u123_relatorio' => 'u203222316_u123_rel_user', 
            'u203222316_user' => 'u203222316_user_user',
        ];
    /**
     * Conecta ao banco de dados no ambiente de produção.
     * Usa um nome de banco de dados simples (ex: 'cadastro') e o encontra na lista
     * de bancos de dados com prefixo da Hostinger.
     */
    function connectToDatabase($database_name) {
        global $db_users;

        $fullDbName = null;
        $username = null;

        // Procura pelo nome completo do banco que termina com o nome simples fornecido
        foreach ($db_users as $prefixed_db => $user) {
            if (str_ends_with($prefixed_db, $database_name)) {
                $fullDbName = $prefixed_db;
                $username = $user;
                break;
            }
        }
        
        // Se não encontrar, verifica se o nome completo já foi passado
        if (!$fullDbName && isset($db_users[$database_name])) {
            $fullDbName = $database_name;
            $username = $db_users[$database_name];
        }
        
        // Se nenhum usuário/banco for encontrado, encerra com erro
        if (!$fullDbName || !$username) {
            // Retorna null para ser tratado pelo script que o chamou
            return null;
        }

        // Tenta a conexão dentro de um bloco try-catch para capturar todos os erros
        try {
            // Desativa o relatório de erros interno do mysqli para controlar manualmente
            @mysqli_report(MYSQLI_REPORT_OFF);
            
            // Cria a conexão
            $conn = new mysqli(DB_HOST, $username, DB_PASSWORD, $fullDbName);
            
            // Lança uma exceção se houver um erro de conexão
            if ($conn->connect_error) {
                throw new Exception($conn->connect_error);
            }

        } catch (Exception $e) {
            // Se a conexão falhar, retorna null
            return null;
        }
        
        // Define o charset
        $conn->set_charset("utf8");
        
        // Retorna a conexão
        return $conn;
    }
}
?>