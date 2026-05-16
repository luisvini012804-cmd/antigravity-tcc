# Estágio de construção
FROM php:8.4-apache

# 1. Instalar dependências do sistema e extensões PHP
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    curl \
    libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# 2. Habilitar mod_rewrite do Apache para o Laravel
RUN a2enmod rewrite

# 3. Configurar o DocumentRoot do Apache para a pasta 'public' do Laravel
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# 4. Instalar o Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# 5. Copiar os arquivos do projeto
WORKDIR /var/www/html
COPY . .

# 6. Instalar dependências do Laravel
RUN composer install --no-interaction --optimize-autoloader --no-dev

# 7. Ajustar permissões para o Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# 8. Configurar a porta dinamicamente para o Render
# O Render passa uma variável de ambiente $PORT
RUN sed -i 's/80/${PORT}/g' /etc/apache2/ports.conf /etc/apache2/sites-available/*.conf

# 9. Expor a porta (apenas informativo)
EXPOSE 80

# 10. Comando de inicialização
CMD ["apache2-foreground"]
