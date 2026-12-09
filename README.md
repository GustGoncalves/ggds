```markdown
# Sistema GGDS 📦

Aplicação web simplória desenvolvida para a disciplina de Tópicos Especiais, aplicando uma arquitetura em duas camadas (Banco de Dados e Aplicação). O sistema conta com autenticação de usuários e um módulo CRUD básico de produtos.

## 🚀 Funcionalidades

- **Autenticação de Usuário:** Login e Logout com controle de sessão.
- **Cadastro de Usuários:** Criação de conta com criptografia de senha utilizando **SHA-512**.
- **Módulo de Produtos:**
  - Cadastro de novos produtos (Nome, Preço, Quantidade, Descrição).
  - Listagem de produtos com tabela interativa e responsiva (DataTables).
  - Exclusão de produtos diretamente pela listagem.
- **Segurança:** Uso de PDO com *Prepared Statements* para prevenir SQL Injection.

## 🛠️ Tecnologias Utilizadas

- **Back-end:** PHP (com PDO)
- **Banco de Dados:** MySQL (Arquitetura com dois bancos: `ggds_sistema` e `ggds_aplicacao`)
- **Front-end:** HTML5, CSS3, JavaScript (jQuery + DataTables)
- **Servidor Web:** Apache (XAMPP/WAMP/Laragon) ou PHP Built-in Server

## 📂 Estrutura do Projeto

```text
ggds.com/
├── index.php              # Front Controller (roteia as requisições e gerencia sessões)
├── banco/
│   ├── conexao.php        # Conexão PDO (Padrão Singleton para os dois bancos)
│   └── schema.sql         # Script SQL para criação dos bancos e tabelas
├── controller/
│   ├── usuario.php        # Regras de negócio de Usuários (Insert, Select, Hash)
│   └── produto.php        # Regras de negócio de Produtos (Insert, Select, Delete)
└── view/
    ├── login.php          # Tela de Login
    ├── home.php           # Painel principal (Home)
    ├── cadastro_usuario.php
    ├── cadastro_produto.php
    ├── listar_usuario.php
    └── listar_produto.php
```

## ⚙️ Como Executar o Projeto

### 1. Pré-requisitos
Você precisará de um servidor web local com suporte a PHP e MySQL. Recomenda-se o uso do **XAMPP**, **WAMP** ou **Laragon**.

### 2. Clonar o repositório
Coloque a pasta do projeto dentro do diretório público do seu servidor:
- **XAMPP:** `C:\xampp\htdocs\ggds.com`
- **WAMP:** `C:\wamp64\www\ggds.com`
- **Linux:** `/var/www/html/ggds.com`

### 3. Configurar o Banco de Dados
1. Inicie o Apache e o MySQL no seu servidor local.
2. Acesse o phpMyAdmin (`http://localhost/phpmyadmin`).
3. Vá na aba **SQL**, copie e cole todo o conteúdo do arquivo `banco/schema.sql` e clique em **Executar**.
   *(Isso criará os bancos `ggds_sistema`, `ggds_aplicacao` e as tabelas `usuarios` e `produtos`).*

### 4. Configurar a Conexão
Abra o arquivo `banco/conexao.php` e verifique as credenciais do banco de dados de acordo com o seu ambiente:
```php
// Padrão XAMPP/WAMP (root sem senha)
$host = 'localhost';
$user = 'root';
$pass = ''; 
```
*(Se você configurou uma senha para o root no seu MySQL, insira-a na variável `$pass`).*

### 5. Rodar a Aplicação
Se estiver usando o XAMPP/WAMP, basta acessar no navegador:
`http://localhost/ggds.com/`

Se estiver usando o servidor embutido do PHP, rode no terminal:
```bash
cd /caminho/para/ggds.com
php -S 127.0.0.1:8000
```
E acesse `http://127.0.0.1:8000/`.

## 🧑‍💻 Como Usar a Aplicação

1. Na tela de login, clique em **"Criar conta"**.
2. Preencha seu nome, e-mail e senha.
3. Volte para a tela de login e autentique-se.
4. Na Home, você terá acesso aos botões do módulo de produtos:
   - **Cadastrar Produto:** Formulário para inserir novos itens.
   - **Listar Produtos:** Tabela com todos os produtos e botão para excluí-los.
