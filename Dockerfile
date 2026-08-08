FROM php:8.4-fpm

# Installation des dépendances système et des extensions PHP nécessaires
RUN apt-get update && apt-get install -y \
    libpq-dev \
    nginx \
    zip \
    unzip \
    && docker-php-ext-install pdo_pgsql

# Copie du code source
COPY . /var/www/html
WORKDIR /var/www/html

# Installation de Composer et des dépendances PHP
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Installation des dépendances Composer
RUN composer install --no-dev --optimize-autoloader --prefer-dist

# Configuration de Nginx (port 8080 au lieu de 80)
RUN echo "server { listen 8080; root /var/www/html/public; index index.php; location / { try_files \$uri \$uri/ /index.php?\$query_string; } location ~ \.php$ { include fastcgi_params; fastcgi_pass 127.0.0.1:9000; fastcgi_index index.php; fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name; } }" > /etc/nginx/sites-enabled/default

# Exposer le port 8080 (Render utilise ce port)
EXPOSE 8080

# Vérification de la version PHP
RUN php -v

# Démarrer Nginx et PHP-FPM (corrigé avec PHP 8.4)
CMD service php8.4-fpm start && nginx -g "daemon off;"
