FROM php:8.2-fpm

# Installation des dépendances système et des extensions PHP nécessaires
RUN apt-get update && apt-get install -y \
    libpq-dev \
    nginx \
    && docker-php-ext-install pdo_pgsql

# Copie du code source
COPY . /var/www/html
WORKDIR /var/www/html

# Installation de Composer et des dépendances PHP
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install --no-dev --optimize-autoloader

# Configuration de Nginx et PHP-FPM
RUN echo "server { listen 80; root /var/www/html/public; index index.php; location / { try_files \$uri \$uri/ /index.php?\$query_string; } location ~ \.php$ { include fastcgi_params; fastcgi_pass 127.0.0.1:9000; fastcgi_index index.php; fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name; } }" > /etc/nginx/sites-enabled/default

# Exposer le port 80
EXPOSE 80

# Démarrer Nginx et PHP-FPM
CMD service php8.2-fpm start && nginx -g "daemon off;"
