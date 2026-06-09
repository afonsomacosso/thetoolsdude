# ENAGOL — Website Corporativo

## Estrutura do Projecto

```
/
├── index.php              # Landing page principal
├── .htaccess              # Configurações Apache
├── config/
│   └── database.php       # Configuração da BD e ligação PDO
├── includes/
│   └── functions.php      # Funções auxiliares PHP
├── assets/
│   ├── css/style.css      # Folha de estilos principal
│   ├── js/main.js         # JavaScript do frontend
│   └── images/            # Imagens do site
│       ├── logo.png        # Logo (fundo claro)
│       ├── logo-white.png  # Logo (fundo escuro/branco)
│       ├── favicon.png     # Favicon
│       └── about.jpg       # Imagem da secção "Sobre Nós" (opcional)
├── api/
│   └── contact.php        # Endpoint do formulário de contacto
├── admin/
│   ├── index.php          # Login do admin
│   ├── dashboard.php      # Painel principal
│   └── logout.php         # Logout
└── install/
    ├── index.php           # Wizard de instalação
    └── schema.sql          # SQL da base de dados
```

## Instalação

### 1. Upload para cPanel
- Faça upload de todos os ficheiros para `public_html/`
- Aceda a `https://seudominio.co.ao/install/`

### 2. Wizard de Instalação
O wizard configura automaticamente:
- Base de dados MySQL (cria todas as tabelas)
- Utilizador administrador
- Ficheiro `config/database.php` com as credenciais

### 3. Adicionar as Imagens do Logo
Copie os ficheiros para `assets/images/`:
- `logo.png` — logo para fundos claros
- `logo-white.png` — logo para fundos escuros (hero, header, footer)
- `favicon.png` — ícone do browser

### 4. Segurança pós-instalação
- Remova ou renomeie o directório `/install/`
- Active HTTPS e descomente a regra no `.htaccess`
- Altere as credenciais padrão no admin

## Acesso ao Admin
- URL: `/admin/`
- Utilizador padrão: `admin`
- Password padrão: `Enagol@2025`
- **Altere a password imediatamente após o primeiro login**

## Funcionalidades

### Frontend
- Landing page completa com 8 secções
- Design responsivo mobile-first
- Animações de scroll reveal e contadores
- Formulário de contacto com validação e CSRF
- Banner de cookies RGPD
- Header sticky com efeito de scroll

### Backend / Admin
- Gestão de mensagens de contacto (leitura e eliminação)
- Gestão de serviços (adicionar/editar/eliminar)
- Configurações gerais do site
- Log de acessos ao admin
- Protecção rate limiting no login

## Stack
- PHP 7.4+ / 8.x
- MySQL 5.7+ / MariaDB 10.x
- HTML5, CSS3, JavaScript (Vanilla)
- Google Fonts (Montserrat)
- Sem dependências npm ou composer
