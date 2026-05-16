#!/bin/bash

# Gerar APP_KEY se não existir
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# Substituir a porta do Apache pela variável $PORT do Render (padrão: 80)
PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/*.conf

# Garantir permissões corretas
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Limpar e cachear configurações
php artisan config:clear
php artisan route:clear
php artisan config:cache
php artisan route:cache

# Iniciar o Apache
exec apache2-foreground
