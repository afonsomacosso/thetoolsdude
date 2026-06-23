# Desking App — Deploy Guide

## Requirements
- PHP 8.2+
- PostgreSQL 16
- Node.js 18+
- Composer 2+
- Web server with mod_rewrite (Apache) or equivalent (Nginx)

## Quick Deploy

### 1. Database Setup (PostgreSQL)
```sql
CREATE USER desking WITH PASSWORD 'desking_secret';
CREATE DATABASE desking OWNER desking;
```

### 2. Install Dependencies
```bash
composer install --no-dev --optimize-autoloader
npm install && npm run build
```

### 3. Configure Environment
```bash
cp .env.example .env
# Edit .env with your DB credentials, mail settings, APP_URL=https://desking.app
php artisan key:generate
```

### 4. Run Migrations & Seed
```bash
php artisan migrate
php artisan db:seed
php artisan storage:link
```

### 5. Admin Login
- URL: https://desking.app/admin
- Email: admin@desking.app
- Password: desking_admin_2024
- **Change this password immediately after first login**

### 6. Optimize for Production
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Nginx Config
```nginx
server {
    listen 80;
    server_name desking.app www.desking.app;
    root /var/www/desking/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## Post-Deploy Checklist
- [ ] Change admin password
- [ ] Add authors (Zari M'Bale and Nathan Cole have been pre-created)
- [ ] Edit draft posts and publish
- [ ] Upload author photos
- [ ] Configure mail settings for newsletter
- [ ] Set up queue worker: `php artisan queue:work`
- [ ] Configure SSL certificate

## Content is Ready
All 184 URLs from your sitemap are created as DRAFT posts.
Simply edit each post, add content, images and publish.
