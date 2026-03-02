
-- 1. Criação da tabela de usuários
-- Esta tabela irá armazenar as informações de login de todos os usuários,
-- incluindo administradores e usuários comuns.

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Inserção do usuário administrador (exemplo)
-- É fundamental que você já tenha um administrador.
-- Troque 'admin_user' e 'admin_password' pelo seu usuário e senha de administrador.
-- A senha 'admin_password' será criptografada no próximo passo.
-- Se você já tem uma tabela de administradores, pode pular esta parte ou adaptar.

INSERT INTO usuarios (username, password, role) VALUES ('admin', 'admin_password_placeholder', 'admin');

-- 3. Inserção do novo usuário 'Jean'
-- A senha 'J4an@2025' será criptografada pelo script PHP ao cadastrar.
-- Por segurança, é melhor inserir a senha já criptografada.
-- O script PHP para gerar a senha criptografada será fornecido.

-- A instrução abaixo é um exemplo. O ideal é usar um script de registro.
INSERT INTO usuarios (username, password, role) VALUES ('Jean', 'J4an@2025', 'user');

-- 4. Inserção do usuário para o banco de dados de produção
INSERT INTO `u203222316_user`.`usuarios` (`username`, `password`, `role`) VALUES ('Jean', 'senha_criptografada_aqui', 'user');


-- NOTAS IMPORTANTES:
-- a) A senha para 'Jean' está em texto plano aqui. O ideal é usar um
--    formulário de registro que use password_hash() do PHP.
-- b) A senha do administrador também está em texto plano. Você precisará
--    de um script para gerar um hash dessa senha e atualizar o banco de dados.
