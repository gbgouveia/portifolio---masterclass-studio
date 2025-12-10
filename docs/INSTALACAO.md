# Guia de Instalação - MasterClass Studio

## Pré-requisitos

- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Git
- Navegador moderno

## Instalação Local

### 1. Clonar o Repositório

```bash
git clone https://github.com/seu-usuario/masterclass-studio.git
cd masterclass-studio
```

### 2. Configurar o Banco de Dados

#### Opção A: Linha de Comando

```bash
mysql -u root -p < database/schema.sql
```

#### Opção B: phpMyAdmin

1. Acesse `http://localhost/phpmyadmin/`
2. Crie um novo banco de dados chamado `masterclass_studio`
3. Importe o arquivo `database/schema.sql`

### 3. Configurar o Backend

1. Edite `backend/config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'seu_usuario');
define('DB_PASS', 'sua_senha');
define('DB_NAME', 'masterclass_studio');
```

2. Copie a pasta `backend` para seu servidor PHP:

```bash
cp -r backend /var/www/html/masterclass-studio/backend
```

### 4. Configurar o Frontend

O frontend é estático e pode ser servido por qualquer servidor web:

```bash
cp -r frontend /var/www/html/masterclass-studio/frontend
```

### 5. Acessar a Aplicação

- Frontend: `http://localhost/masterclass-studio/frontend/`
- APIs Backend: `http://localhost/masterclass-studio/backend/api/`

## Hospedagem no GitHub Pages

### 1. Criar um Repositório no GitHub

```bash
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/seu-usuario/masterclass-studio.git
git push -u origin main
```

### 2. Configurar GitHub Pages

1. Vá para Settings do seu repositório
2. Selecione "Pages" no menu lateral
3. Em "Build and deployment":
   - Source: Deploy from a branch
   - Branch: main
   - Folder: /frontend
4. Clique em Save

Seu site estará disponível em: `https://seu-usuario.github.io/masterclass-studio/`

## Hospedagem do Backend

### Opção 1: Railway

1. Crie uma conta em [railway.app](https://railway.app)
2. Conecte seu repositório GitHub
3. Configure as variáveis de ambiente
4. Deploy automático

### Opção 2: Heroku

```bash
heroku create seu-app-name
heroku addons:create cleardb:ignite
git push heroku main
```

### Opção 3: Servidor Próprio

1. Acesse seu servidor via SSH
2. Clone o repositório
3. Configure o banco de dados
4. Configure o Apache/Nginx
5. Aponte o domínio para seu servidor

## Variáveis de Ambiente

Crie um arquivo `.env` na raiz do `backend`:

```env
DB_HOST=localhost
DB_USER=root
DB_PASS=sua_senha
DB_NAME=masterclass_studio
API_URL=http://seu-dominio.com/backend/api
FRONTEND_URL=http://seu-dominio.com
```

## Credenciais Padrão

**Admin:**
- Email: `admin@masterclass.com`
- Senha: (alterar após primeiro acesso)

## Troubleshooting

### Erro: "Nenhuma conexão pôde ser feita"

- Verifique se MySQL está rodando
- Verifique as credenciais em `database.php`
- Verifique se o banco de dados foi criado

### Erro: "Arquivo não encontrado"

- Verifique os caminhos dos arquivos
- Certifique-se que o `.htaccess` está no lugar correto
- Ative o módulo `mod_rewrite` do Apache

### Erro: "CORS"

- Verifique se o arquivo `backend/config/cors.php` está correto
- Certifique-se que o frontend está acessando a URL correta da API

## Suporte

Para dúvidas ou problemas, abra uma issue no GitHub.
