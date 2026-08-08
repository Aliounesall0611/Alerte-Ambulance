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

# Installation des dépendances
RUN composer install --no-dev --optimize-autoloader --prefer-dist

# >>> AJOUTEZ CES COMMANDES ICI <<<
RUN php artisan config:clear \
    && php artisan cache:clear \
    && php artisan view:clear \
    && php artisan route:clear

# Configuration de Nginx (port 8080)
RUN echo "server { listen 8080; root /var/www/html/public; index index.php; location / { try_files \$uri \$uri/ /index.php?\$query_string; } location ~ \.php$ { include fastcgi_params; fastcgi_pass 127.0.0.1:9000; fastcgi_index index.php; fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name; } }" > /etc/nginx/sites-enabled/default

# Exposer le port 8080
EXPOSE 8080

# Créer un script de démarrage personnalisé
RUN echo '#!/bin/bash\n\
php-fpm -D\n\
nginx -g "daemon off;"' > /start.sh && chmod +x /start.sh

# Utiliser le script comme point d'entrée
CMD ["/start.sh"]
