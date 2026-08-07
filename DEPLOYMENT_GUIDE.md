# Guide de déploiement sur AlwaysData avec MySQL

## Prérequis

- Compte AlwaysData avec accès SSH
- Base de données MySQL activée sur AlwaysData
- Domaine configuré sur AlwaysData
- Git installé sur votre machine locale
- Composer installé sur votre machine locale

## Étape 1: Préparation de l'application locale

### 1.1 Mettre à jour la configuration de la base de données

Ouvrez votre fichier `.env` et modifiez la configuration de la base de données pour MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ambulance_local
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe_mysql_local
```

### 1.2 Migrer la base de données SQLite vers MySQL (optionnel)

Si vous avez des données dans SQLite que vous voulez conserver:

```bash
# Exporter les données de SQLite
php artisan tinker
>>> DB::connection('sqlite')->table('users')->get()->each(function($user) {
>>>     DB::connection('mysql')->table('users')->insert((array)$user);
>>> });
```

### 1.3 Tester l'application avec MySQL localement

```bash
# Créer la base de données MySQL
mysql -u root -p
CREATE DATABASE ambulance_local CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# Migrer les tables
php artisan migrate

# Tester l'application
php artisan serve
```

## Étape 2: Configuration pour la production

### 2.1 Modifier le fichier .env pour la production

Créez un fichier `.env.production` (ne le committez pas!):

```env
APP_NAME="Gestion Urgences Ambulances"
APP_ENV=production
APP_KEY=base64:GENERATE_NEW_KEY
APP_DEBUG=false
APP_URL=https://votre-domaine.alwaysdata.net

APP_LOCALE=fr
APP_FALLBACK_LOCALE=fr

LOG_CHANNEL=stack
LOG_LEVEL=warning

# Configuration MySQL AlwaysData
DB_CONNECTION=mysql
DB_HOST=sqlXX.alwaysdata.com
DB_PORT=3306
DB_DATABASE=votre_base_de_donnees
DB_USERNAME=votre_utilisateur_alwaysdata
DB_PASSWORD=votre_mot_de_passe_alwaysdata

SESSION_DRIVER=database
SESSION_LIFETIME=120

CACHE_STORE=database
QUEUE_CONNECTION=database

FILESYSTEM_DISK=local

MAIL_MAILER=smtp
MAIL_HOST=smtp.alwaysdata.com
MAIL_PORT=25
MAIL_USERNAME=votre_email@alwaysdata.net
MAIL_PASSWORD=votre_mot_de_passe
MAIL_FROM_ADDRESS="noreply@votre-domaine.alwaysdata.net"
MAIL_FROM_NAME="${APP_NAME}"
```

### 2.2 Générer une nouvelle APP_KEY

```bash
php artisan key:generate --env=production
```

### 2.3 Optimiser l'application

```bash
# Installer les dépendances de production
composer install --optimize-autoloader --no-dev

# Optimiser les fichiers
php artisan optimize

# Optimiser les vues
php artisan view:cache

# Optimiser les routes
php artisan route:cache

# Optimiser la configuration
php artisan config:cache
```

## Étape 3: Préparation du dépôt Git

### 3.1 Initialiser Git (si pas déjà fait)

```bash
cd C:\Users\ThinkPad T14\Herd\ambulance
git init
```

### 3.2 Créer un fichier .gitignore

```gitignore
/node_modules
/public/hot
/public/storage
/storage/*.key
/vendor
.env
.env.backup
.env.production
.phpunit.result.cache
Homestead.json
Homestead.yaml
npm-debug.log
yarn-error.log
```

### 3.3 Commiter les fichiers

```bash
git add .
git commit -m "Initial commit - Application de gestion des urgences"
```

### 3.4 Créer un dépôt sur AlwaysData

1. Connectez-vous à votre panel AlwaysData
2. Allez dans "Sites" > "Dépôts Git"
3. Créez un nouveau dépôt Git
4. Notez l'URL du dépôt (ex: git@alwaysdata.net:votre-identifiant/ambulance.git)

### 3.4 Pousser le code

```bash
git remote add origin git@alwaysdata.net:votre-identifiant/ambulance.git
git branch -M main
git push -u origin main
```

## Étape 4: Configuration sur AlwaysData

### 4.1 Activer SSH sur AlwaysData

1. Connectez-vous au panel AlwaysData
2. Allez dans "Compte" > "SSH"
3. Ajoutez votre clé SSH publique

### 4.2 Se connecter via SSH

```bash
ssh votre-identifiant@ssh.alwaysdata.com
```

### 4.3 Naviguer vers votre répertoire web

```bash
cd www/votre-domaine
```

### 4.4 Cloner le dépôt (ou utiliser le dépôt existant)

```bash
git clone git@alwaysdata.net:votre-identifiant/ambulance.git .
```

### 4.5 Créer le fichier .env sur le serveur

```bash
nano .env
```

Collez le contenu de votre `.env.production` avec les vraies valeurs AlwaysData.

### 4.6 Installer les dépendances

```bash
composer install --optimize-autoloader --no-dev
```

### 4.7 Créer la base de données sur AlwaysData

1. Connectez-vous au panel AlwaysData
2. Allez dans "Bases de données" > "MySQL"
3. Créez une nouvelle base de données
4. Notez les informations de connexion:
   - Hôte: sqlXX.alwaysdata.com
   - Base: votre_identifiant_votre_base
   - Utilisateur: votre_identifiant
   - Mot de passe: celui défini lors de la création

### 4.8 Migrer la base de données

```bash
php artisan migrate --force
```

### 4.9 Configurer les permissions

```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### 4.10 Configurer le document root

1. Dans le panel AlwaysData
2. Allez dans "Sites" > "Sites web"
3. Sélectionnez votre site
4. Configurez le document root vers: `/www/votre-domaine/public`

## Étape 5: Configuration du serveur web

### 5.1 Configurer Apache (.htaccess)

Le fichier `.htaccess` dans le dossier `public` devrait déjà être configuré. Vérifiez qu'il contient:

```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^ index.php [L]
</IfModule>
```

### 5.2 Configurer PHP

1. Dans le panel AlwaysData
2. Allez dans "Configuration" > "PHP"
3. Sélectionnez la version PHP 8.2 ou supérieure
4. Activez les extensions nécessaires:
   - PDO
   - PDO_MySQL
   - MBString
   - OpenSSL
   - Tokenizer
   - XML
   - Ctype
   - JSON
   - BCMath

## Étape 6: Sécurité

### 6.1 Activer HTTPS

1. Dans le panel AlwaysData
2. Allez dans "Sites" > "Sites web"
3. Sélectionnez votre site
4. Activez "HTTPS" avec Let's Encrypt (gratuit)

### 6.2 Configurer le firewall

AlwaysData gère le firewall automatiquement, mais vérifiez que:
- Le port 80 (HTTP) est ouvert
- Le port 443 (HTTPS) est ouvert
- Le port 22 (SSH) est ouvert (si nécessaire)

### 6.3 Configurer les CORS

Si nécessaire, ajoutez la configuration CORS dans `config/cors.php`:

```php
'paths' => ['api/*', 'sanctum/csrf-cookie'],
'allowed_methods' => ['*'],
'allowed_origins' => ['https://votre-domaine.alwaysdata.net'],
'allowed_origins_patterns' => [],
'allowed_headers' => ['*'],
'exposed_headers' => [],
'max_age' => 0,
'supports_credentials' => true,
```

## Étape 7: Tests

### 7.1 Tester l'application

```bash
# Testez manuellement l'application
curl https://votre-domaine.alwaysdata.net
```

### 7.2 Vérifier les logs

```bash
tail -f storage/logs/laravel.log
```

### 7.3 Tester la base de données

```bash
php artisan tinker
>>> DB::connection()->getPdo();
```

## Étape 8: Maintenance

### 8.1 Mises à jour

Pour mettre à jour l'application:

```bash
git pull origin main
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan optimize
php artisan view:cache
php artisan route:cache
php artisan config:cache
```

### 8.2 Backup de la base de données

```bash
mysqldump -h sqlXX.alwaysdata.com -u votre_identifiant -p votre_base > backup.sql
```

### 8.3 Nettoyage des caches

```bash
php artisan cache:clear
php artisan view:clear
php artisan route:clear
php artisan config:clear
```

## Dépannage

### Erreur: "SQLSTATE[HY000] [2002] Connection refused"

- Vérifiez les informations de connexion dans `.env`
- Vérifiez que la base de données existe sur AlwaysData
- Vérifiez que l'hôte MySQL est correct (sqlXX.alwaysdata.com)

### Erreur: "Class not found"

- Exécutez `composer install --optimize-autoloader --no-dev`
- Nettoyez les caches avec `php artisan optimize:clear`

### Erreur: "Permission denied"

- Vérifiez les permissions des dossiers storage et bootstrap/cache
- Exécutez `chmod -R 755 storage bootstrap/cache`

### Erreur: "500 Internal Server Error"

- Vérifiez les logs: `tail -f storage/logs/laravel.log`
- Vérifiez que `APP_DEBUG=false` en production
- Vérifiez que le document root pointe vers `/public`

## Ressources utiles

- Documentation Laravel: https://laravel.com/docs/deployment
- Documentation AlwaysData: https://help.alwaysdata.com/
- Guide AlwaysData PHP: https://help.alwaysdata.com/Language:PHP
