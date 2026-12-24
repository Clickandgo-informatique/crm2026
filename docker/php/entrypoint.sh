#!/bin/sh
set -e

APP_DIR="/var/www/html"

echo "=== Démarrage PHP ==="

# Préparation des répertoires
mkdir -p "$APP_DIR/var" "$APP_DIR/public/uploads"

# Gestion des permissions
chown -R www-data:www-data "$APP_DIR/var"
chown -R www-data:www-data "$APP_DIR/public/uploads"

chmod -R 775 "$APP_DIR/var"
chmod -R 775 "$APP_DIR/public/uploads"

echo "=== Permissions vérifiées ==="

# Démarrage du processus principal
exec "$@"
