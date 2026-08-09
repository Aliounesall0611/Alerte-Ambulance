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

# Configuration de Nginx (port 8080)
RUN echo "server { listen 8080; root /var/www/html/public; index index.php; location / { try_files \$uri \$uri/ /index.php?\$query_string; } location ~ \.php$ { include fastcgi_params; fastcgi_pass 127.0.0.1:9000; fastcgi_index index.php; fastcgi_param SCRIPT_FILENAME \$document_root\$fastcgi_script_name; } }" > /etc/nginx/sites-enabled/default

# Exposer le port 8080
EXPOSE 8080

# Script de démarrage avec nettoyage complet
RUN echo '#!/bin/bash\n\
echo "🧹 Nettoyage des caches..."\n\
php artisan optimize:clear\n\
echo "🚀 Régénération des caches..."\n\
php artisan config:cache\n\
php artisan route:cache\n\
php artisan view:cache\n\
echo "🔑 Génération de la clé d\'application..."\n\
php artisan key:generate --force\n\
echo "🗄️ Exécution des migrations..."\n\
php artisan migrate --force\n\
echo "🐘 Démarrage de PHP-FPM..."\n\
php-fpm -D\n\
echo "🌐 Démarrage de Nginx..."\n\
nginx -g "daemon off;"' > /start.sh && chmod +x /start.shstart.sh && chmod +x /start.sh

CMD ["/start.sh"]
