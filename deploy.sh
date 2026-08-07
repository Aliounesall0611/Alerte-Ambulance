#!/bin/bash

# Script de déploiement pour AlwaysData
# Usage: ./deploy.sh

echo "🚀 Déploiement sur AlwaysData..."

# Variables à modifier
ALWAYSDATA_USER="votre_identifiant"
ALWAYSDATA_DOMAIN="votre-domaine.alwaysdata.net"
ALWAYSDATA_SSH="${ALWAYSDATA_USER}@ssh.alwaysdata.com"
REMOTE_DIR="www/${ALWAYSDATA_DOMAIN}"

# Couleurs
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Fonctions
log_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

log_error() {
    echo -e "${RED}✗ $1${NC}"
}

log_warning() {
    echo -e "${YELLOW}⚠ $1${NC}"
}

# Étape 1: Préparation locale
echo "📦 Préparation locale..."

# Vérifier si .env.production existe
if [ ! -f .env.production ]; then
    log_error "Fichier .env.production introuvable"
    echo "Créez un fichier .env.production avec la configuration de production"
    exit 1
fi

log_success "Fichier .env.production trouvé"

# Installer les dépendances
echo "📥 Installation des dépendances..."
composer install --optimize-autoloader --no-dev --quiet
if [ $? -eq 0 ]; then
    log_success "Dépendances installées"
else
    log_error "Erreur lors de l'installation des dépendances"
    exit 1
fi

# Optimiser l'application
echo "⚡ Optimisation de l'application..."
php artisan optimize --quiet
if [ $? -eq 0 ]; then
    log_success "Application optimisée"
else
    log_error "Erreur lors de l'optimisation"
    exit 1
fi

# Étape 2: Commit et push
echo "📤 Commit et push du code..."

# Ajouter tous les fichiers
git add .

# Commiter
git commit -m "Deploy: $(date +%Y-%m-%d_%H-%M-%S)"

# Pusher
git push origin main
if [ $? -eq 0 ]; then
    log_success "Code poussé sur AlwaysData"
else
    log_error "Erreur lors du push"
    exit 1
fi

# Étape 3: Déploiement sur le serveur
echo "🌐 Déploiement sur le serveur..."

ssh ${ALWAYSDATA_SSH} << 'ENDSSH'
    cd ${REMOTE_DIR}

    # Puller les derniers changements
    echo "📥 Pull des derniers changements..."
    git pull origin main

    # Installer les dépendances
    echo "📦 Installation des dépendances..."
    composer install --optimize-autoloader --no-dev --quiet

    # Migrer la base de données
    echo "🗄️ Migration de la base de données..."
    php artisan migrate --force --quiet

    # Optimiser l'application
    echo "⚡ Optimisation de l'application..."
    php artisan optimize --quiet

    # Nettoyer les caches
    echo "🧹 Nettoyage des caches..."
    php artisan cache:clear --quiet
    php artisan view:clear --quiet
    php artisan route:clear --quiet
    php artisan config:clear --quiet

    # Configurer les permissions
    echo "🔒 Configuration des permissions..."
    chmod -R 755 storage
    chmod -R 755 bootstrap/cache

    echo "✓ Déploiement terminé"
ENDSSH

if [ $? -eq 0 ]; then
    log_success "Déploiement réussi"
    echo "🎉 Application disponible sur: https://${ALWAYSDATA_DOMAIN}"
else
    log_error "Erreur lors du déploiement"
    exit 1
fi

# Étape 4: Test
echo "🧪 Test de l'application..."
curl -s -o /dev/null -w "%{http_code}" https://${ALWAYSDATA_DOMAIN}

if [ $? -eq 200 ]; then
    log_success "Application accessible"
else
    log_warning "Application peut ne pas être accessible (HTTP $?)"
fi

echo "✨ Déploiement terminé!"
