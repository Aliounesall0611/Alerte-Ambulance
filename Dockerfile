FROM php:8.4-fpm

# Installation des dépendances système
RUN apt-get update && apt-get install -y \
    libpq-dev \
    nginx \
    zip \
    unzip \
    && docker-php-ext-install pdo_pgsql

# Copie du code source
COPY . /var/www/html
WORKDIR /var/www/html

# Installation de Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Installation des dépendances (SANS les commandes Artisan)
RUN composer install --no-dev --optimize-autoloader --prefer-dist

# Droits d'écriture pour sessions/cache/logs
RUN mkdir -p /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/cache \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R ug+rwx /var/www/html/storage /var/www/html/bootstrap/cache

# Configuration de Nginx (port 8080) + transmission des en-têtes proxy
RUN echo "server { \
    listen 8080; \
    root /var/www/html/public; \
    index index.php; \
    location / { \
        try_files \$uri \$uri/ /index.php?\$query_string; \
    } \
    location ~ \.php$ { \
        include fastcgi_params; \
        fastcgi_pass 127.0.0.1:9000; \
        fastcgi_index index.php; \
        fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name; \
        fastcgi_param HTTPS on; \
        fastcgi_param HTTP_X_FORWARDED_PROTO \$http_x_forwarded_proto; \
    } \
}" > /etc/nginx/sites-enabled/default

# Exposer le port 8080
EXPOSE 8080

# Script de démarrage :
# - NE PAS régénérer APP_KEY à chaque restart (casse les sessions/cookies)
# - migrer avant de cacher la config
RUN printf '%s\n' \
    '#!/bin/bash' \
    'set -e' \
    'echo "Waiting for environment variables to be available..."' \
    'php artisan optimize:clear || true' \
    'if [ -z "$APP_KEY" ]; then' \
    '  echo "APP_KEY manquant — génération ponctuelle (définissez APP_KEY sur Render)."' \
    'fi' \
    'php artisan migrate --force' \
    'php artisan config:cache' \
    'php artisan route:cache' \
    'php artisan view:cache' \
    'echo "Starting PHP-FPM..."' \
    'php-fpm -D' \
    'echo "Starting Nginx..."' \
    'nginx -g "daemon off;"' \
    > /start.sh && chmod +x /start.sh

CMD ["/start.sh"]
