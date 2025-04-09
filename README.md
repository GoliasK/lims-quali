<!-- esse php é voltado para gerar o pdf, de preferencia que ele funcione como uma coisa necessária para o php, pois ele é um php, e não um html.
já que considerando que esse site está funcionando, e ainda recebendo variavel de php mesmo assim  -->

---

# Cadastro

## Visão Geral
**Cadastro** é uma aplicação web desenvolvida para gerenciar registros de usuários, realizar análises de dados e gerar relatórios em diversos formatos. O sistema foi construído com PHP e integra bibliotecas como o PhpSpreadsheet para manipulação de planilhas.

## Funcionalidades
- Cadastro e gerenciamento de usuários;
- Análise e visualização de dados;
- Geração de relatórios em PDF, Excel e HTML;
- Integração com a biblioteca PhpSpreadsheet para operações avançadas com planilhas;
- Templates personalizáveis para relatórios e formulários.

## Estrutura do Projeto
O projeto está organizado da seguinte forma:

- **PHP Scripts**: Lógica principal do backend para tratamento de requisições e dados;
- **Templates HTML**: Estrutura da interface para interação com o usuário;
- **Assets**: Arquivos CSS e JavaScript para estilo e funcionalidades;
- **Integração com PhpSpreadsheet**: Manipulação de arquivos Excel e CSV.

## Requisitos
- PHP 7.4 ou superior;
- Composer (gerenciador de dependências);
- Servidor web (Apache, Nginx ou embutido do PHP);
- Banco de dados MySQL (ou outro compatível).

## Instalação
1. Clone o repositório:
   ```bash
   git clone <repository-url>
   ```

2. Acesse o diretório do projeto:
   ```bash
   cd htdocs
   ```

3. Instale as dependências com o Composer:
   ```bash
   composer install
   ```

4. Configure a conexão com o banco de dados no arquivo `config.php`.

5. Inicie o servidor (modo de desenvolvimento):
   ```bash
   php -S localhost:8000
   ```

## Uso
Abra o navegador e acesse: [http://localhost:8000](http://localhost:8000)

Utilize os formulários da aplicação para:

- Registrar novos usuários;
- Carregar e analisar dados;
- Gerar relatórios personalizados.

## Contribuindo
Contribuições são bem-vindas! Para colaborar:

1. Faça um fork do repositório;
2. Crie uma nova branch para sua funcionalidade ou correção:
   ```bash
   git checkout -b minha-feature
   ```
3. Faça os commits e envie para o seu fork;
4. Envie um pull request com uma descrição clara das mudanças.

## Licença
Este projeto está licenciado sob a Licença MIT. Consulte o arquivo `LICENSE` para mais detalhes.

## Agradecimentos
- [PhpSpreadsheet](https://phpspreadsheet.readthedocs.io/) pela manipulação de planilhas;
- Comunidade open-source por bibliotecas e ferramentas utilizadas.

