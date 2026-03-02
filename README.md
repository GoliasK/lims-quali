# 🔬 Quali - Sistema de Gestão de Ensaios Laboratoriais (LIMS)

![Status](https://img.shields.io/badge/Status-Em%20Desenvolvimento-orange)
![PHP](https://img.shields.io/badge/PHP-7.4+-blue)
![MySQL](https://img.shields.io/badge/Database-MySQL-blue)

Uma aplicação web robusta desenvolvida para gerenciar ensaios laboratoriais industriais, controle de clientes, materiais e geração automática de relatórios técnicos.

---

## 🛠️ Principais Funcionalidades

### 📋 Gestão de Cadastros
- **Clientes:** Cadastro completo de empresas e solicitantes.
- **Metais/Materiais:** Banco de dados de ligas metálicas e especificações.
- **Máquinas:** Registro de equipamentos utilizados nos ensaios.

### 🧪 Módulos de Ensaios
O sistema processa e gera relatórios para diversos tipos de análises:
- **Ensaios Mecânicos:** Tração (ASME/IX), Impacto Charpy, Dobramento.
- **Dureza:** Brinell (HB), Rockwell (HRC), Vickers (HV).
- **Metalurgia:** Metalografia, Macrografia.
- **Análises:** Química, Expansão, Achatamento, Flangeamento.

### 📄 Relatórios e Documentação
- Geração automática de relatórios em **PDF**.
- Exportação de dados para **Excel** via PhpSpreadsheet.
- Histórico de revisões e edições de laudos.

---

## 📂 Estrutura do Projeto

- `/actions`: Lógica de backend (PHP) para processamento dos ensaios.
- `/assets`: Recursos estáticos (Imagens, logos).
- `/css`: Estilização da interface.
- `index.php`: Dashboard principal de acesso.
- `config.php`: Arquivo de configuração (Ignorado no repositório por segurança).

---

## 🚀 Como Executar o Projeto

### Pré-requisitos
- Servidor local (XAMPP, WAMP ou Laragon).
- PHP 7.4 ou superior.
- MySQL.
- [Composer](https://getcomposer.org/) instalado.

### Instalação
1. Clone este repositório:
   ```bash
   git clone https://github.com/SEU-USUARIO/NOME-DO-REPOSITORIO.git
   ```
2. Instale as dependências:
   ```bash
   composer install
   ```
3. Importe o banco de dados:
   - O arquivo SQL base (`database_setup.sql`) está na raiz do projeto.
4. Configure o `config.php`:
   - Crie um arquivo `config.php` baseado nas suas credenciais locais de banco de dados.

---

## 👨‍💻 Autor
Desenvolvido por **Marcus** para facilitar a gestão de ensaios e emissão de laudos técnicos com agilidade e precisão.

---
*Este projeto foi estruturado para ser profissional e fácil de apresentar como portfólio no GitHub.*
