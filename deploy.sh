#!/bin/bash

set -Eeuo pipefail

PROJECT_DIR="/home/ubuntu/crm"
COMPOSE_FILE="docker-compose.preprod.yml"
ENV_FILE=".env.prod.local"
BRANCH="preprod"

cd "$PROJECT_DIR"

COMPOSE=(
    docker compose
    --env-file "$ENV_FILE"
    -f "$COMPOSE_FILE"
)

echo "=== Déploiement CRM2026 ==="

# Vérification des fichiers nécessaires
if [ ! -f "$ENV_FILE" ]; then
    echo "Erreur : fichier $ENV_FILE introuvable."
    exit 1
fi

if [ ! -f "$COMPOSE_FILE" ]; then
    echo "Erreur : fichier $COMPOSE_FILE introuvable."
    exit 1
fi

# Mise à jour du dépôt
echo "=== Mise à jour du dépôt Git ==="

git pull --ff-only origin "$BRANCH"

# Vérification de la configuration Docker
echo "=== Vérification de Docker Compose ==="

"${COMPOSE[@]}" config --quiet

# Construction des images
echo "=== Construction des images PHP et Vite ==="

"${COMPOSE[@]}" build php vite

# Démarrage de PostgreSQL, Redis et PHP
echo "=== Démarrage des services nécessaires ==="

"${COMPOSE[@]}" up -d db redis php

# Installation des dépendances PHP
echo "=== Installation des dépendances PHP ==="

"${COMPOSE[@]}" exec -T php \
    composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction

# Compilation des assets
echo "=== Compilation des assets Vite ==="

"${COMPOSE[@]}" run --rm vite

# Confirmation avant réinitialisation de la base
echo "=== Réinitialisation de la base de préproduction ==="

read -r -p "Attention : toutes les données de préproduction seront supprimées. Continuer ? (oui/non) " CONFIRMATION

if [ "$CONFIRMATION" != "oui" ]; then
    echo "Déploiement interrompu avant la suppression de la base."
    exit 1
fi

"${COMPOSE[@]}" exec -T php \
    php bin/console doctrine:database:drop \
    --force \
    --if-exists \
    --env=prod

"${COMPOSE[@]}" exec -T php \
    php bin/console doctrine:database:create \
    --if-not-exists \
    --env=prod

# Exécution des migrations
echo "=== Exécution des migrations Doctrine ==="

"${COMPOSE[@]}" exec -T php \
    php bin/console doctrine:migrations:migrate \
    --no-interaction \
    --env=prod

# Chargement des fixtures
echo "=== Chargement des fixtures ==="

"${COMPOSE[@]}" exec -T php \
    php bin/console doctrine:fixtures:load \
    --no-interaction \
    --env=prod

# Démarrage de Nginx
echo "=== Démarrage de Nginx ==="

"${COMPOSE[@]}" up -d web

# Nettoyage du cache Symfony
echo "=== Nettoyage du cache Symfony ==="

"${COMPOSE[@]}" exec -T php \
    php bin/console cache:clear \
    --env=prod

echo "=== Déploiement terminé ==="