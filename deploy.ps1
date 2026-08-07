# Script de déploiement PowerShell pour AlwaysData
# Usage: .\deploy.ps1

Write-Host "🚀 Déploiement sur AlwaysData..." -ForegroundColor Green

# Variables à modifier
$ALWAYSDATA_USER = "votre_identifiant"
$ALWAYSDATA_DOMAIN = "votre-domaine.alwaysdata.net"
$ALWAYSDATA_SSH = "${ALWAYSDATA_USER}@ssh.alwaysdata.com"
$REMOTE_DIR = "www/${ALWAYSDATA_DOMAIN}"

# Étape 1: Préparation locale
Write-Host "📦 Préparation locale..." -ForegroundColor Yellow

# Vérifier si .env.production existe
if (-not (Test-Path ".env.production")) {
    Write-Host "✗ Fichier .env.production introuvable" -ForegroundColor Red
    Write-Host "Créez un fichier .env.production avec la configuration de production" -ForegroundColor Yellow
    exit 1
}

Write-Host "✓ Fichier .env.production trouvé" -ForegroundColor Green

# Installer les dépendances
Write-Host "📥 Installation des dépendances..." -ForegroundColor Yellow
composer install --optimize-autoloader --no-dev --quiet
if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Dépendances installées" -ForegroundColor Green
} else {
    Write-Host "✗ Erreur lors de l'installation des dépendances" -ForegroundColor Red
    exit 1
}

# Optimiser l'application
Write-Host "⚡ Optimisation de l'application..." -ForegroundColor Yellow
php artisan optimize --quiet
if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Application optimisée" -ForegroundColor Green
} else {
    Write-Host "✗ Erreur lors de l'optimisation" -ForegroundColor Red
    exit 1
}

# Étape 2: Commit et push
Write-Host "📤 Commit et push du code..." -ForegroundColor Yellow

# Ajouter tous les fichiers
git add .

# Commiter
git commit -m "Deploy: $(Get-Date -Format 'yyyy-MM-dd_HH-mm-ss')"

# Pusher
git push origin main
if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Code poussé sur AlwaysData" -ForegroundColor Green
} else {
    Write-Host "✗ Erreur lors du push" -ForegroundColor Red
    exit 1
}

# Étape 3: Déploiement sur le serveur
Write-Host "🌐 Déploiement sur le serveur..." -ForegroundColor Yellow

$sshCommand = @"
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
"@

ssh ${ALWAYSDATA_SSH} $sshCommand

if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Déploiement réussi" -ForegroundColor Green
    Write-Host "🎉 Application disponible sur: https://${ALWAYSDATA_DOMAIN}" -ForegroundColor Cyan
} else {
    Write-Host "✗ Erreur lors du déploiement" -ForegroundColor Red
    exit 1
}

# Étape 4: Test
Write-Host "🧪 Test de l'application..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "https://${ALWAYSDATA_DOMAIN}" -UseBasicParsing
    if ($response.StatusCode -eq 200) {
        Write-Host "✓ Application accessible" -ForegroundColor Green
    } else {
        Write-Host "⚠ Application peut ne pas être accessible (HTTP $($response.StatusCode))" -ForegroundColor Yellow
    }
} catch {
    Write-Host "⚠ Impossible de tester l'application" -ForegroundColor Yellow
}

Write-Host "✨ Déploiement terminé!" -ForegroundColor Green
