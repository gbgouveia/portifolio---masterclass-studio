# MasterClass Studio

Plataforma premium de cursos online com sistema de autenticação, dashboard de alunos e painel administrativo.

## Estrutura do Projeto

```
masterclass-studio/
├── frontend/                 # Frontend (HTML, CSS, JavaScript) - GitHub Pages
│   ├── index.html           # Landing page
│   ├── login.html           # Página de login
│   ├── register.html        # Página de registro
│   ├── dashboard.html       # Dashboard do aluno
│   ├── admin.html           # Painel administrativo
│   ├── css/                 # Estilos CSS
│   ├── js/                  # JavaScript
│   └── assets/              # Imagens e vídeos
│
├── backend/                  # Backend (PHP) - Servidor próprio
│   ├── config/              # Configurações
│   ├── api/                 # APIs RESTful
│   ├── includes/            # Classes e funções
│   └── .htaccess            # Configurações Apache
│
├── database/                 # Scripts SQL
│   ├── schema.sql           # Estrutura do banco
│   └── seed.sql             # Dados de exemplo
│
├── docs/                     # Documentação
│   ├── API.md               # Documentação das APIs
│   ├── INSTALACAO.md        # Guia de instalação
│   └── ESTRUTURA.md         # Estrutura do projeto
│
└── .github/                  # Configurações GitHub
    └── workflows/           # GitHub Actions
```

## Tecnologias

- **Frontend**: HTML5, CSS3, JavaScript Vanilla
- **Backend**: PHP 7.4+
- **Banco de Dados**: MySQL 5.7+
- **Hospedagem Frontend**: GitHub Pages
- **Hospedagem Backend**: Servidor PHP (Heroku, Railway, etc)

## Instalação Rápida

### Frontend (GitHub Pages)

1. Faça um fork deste repositório
2. Vá em Settings > Pages
3. Selecione "Deploy from a branch"
4. Escolha a branch `main` e pasta `frontend`
5. Seu site estará disponível em `https://seu-usuario.github.io/masterclass-studio`

### Backend (Servidor PHP Local)

1. Clone o repositório
2. Copie a pasta `backend` para seu servidor PHP
3. Configure o banco de dados em `backend/config/database.php`
4. Importe o script `database/schema.sql` no seu MySQL
5. Acesse as APIs em `http://localhost/backend/api/`

## Configuração do Backend

### 1. Banco de Dados

```bash
mysql -u root -p < database/schema.sql
```

### 2. Arquivo de Configuração

Edite `backend/config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'seu_usuario');
define('DB_PASS', 'sua_senha');
define('DB_NAME', 'masterclass_studio');
```

### 3. Permissões

```bash
chmod -R 755 backend/
chmod -R 777 backend/uploads/  # Se necessário
```

## APIs Disponíveis

### Autenticação

- `POST /backend/api/auth/login.php` - Login
- `POST /backend/api/auth/register.php` - Registro
- `POST /backend/api/auth/logout.php` - Logout
- `GET /backend/api/auth/verify.php` - Verificar autenticação

### Cursos

- `GET /backend/api/courses/list.php` - Listar cursos

### Leads

- `POST /backend/api/leads/capture.php` - Capturar lead

## Desenvolvimento

### Estrutura de Pastas

```
frontend/
├── index.html              # Landing page
├── css/
│   ├── global.css         # Estilos globais
│   ├── landing.css        # Estilos da landing
│   ├── auth.css           # Estilos de autenticação
│   ├── dashboard.css      # Estilos do dashboard
│   └── admin.css          # Estilos do admin
├── js/
│   ├── api.js             # Cliente HTTP
│   ├── auth.js            # Gerenciador de autenticação
│   ├── utils.js           # Funções utilitárias
│   ├── landing.js         # Scripts da landing
│   ├── dashboard.js       # Scripts do dashboard
│   └── admin.js           # Scripts do admin
└── assets/
    ├── images/            # Imagens
    └── videos/            # Vídeos
```

## Hospedagem

### Frontend no GitHub Pages

O frontend é hospedado automaticamente no GitHub Pages quando você faz push para a branch `main`.

### Backend em Servidor PHP

Opções recomendadas:
- **Heroku** (com buildpack PHP)
- **Railway** (suporte nativo a PHP)
- **Render** (hospedagem de aplicações)
- **Servidor próprio** (VPS, Shared Hosting)

## Variáveis de Ambiente

Crie um arquivo `.env` na raiz do `backend`:

```env
DB_HOST=localhost
DB_USER=root
DB_PASS=senha
DB_NAME=masterclass_studio
API_URL=http://localhost/backend/api
FRONTEND_URL=http://localhost:3000
```

## Contribuindo

1. Faça um fork do projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

## Licença

Este projeto está sob a licença MIT.

## Suporte

Para dúvidas ou problemas, abra uma issue no GitHub.
