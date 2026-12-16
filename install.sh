#!/usr/bin/env bash
set -e
cd "$(dirname "$0")"
PROJECT=lab8-api

echo "=============================================="
echo "  LAB 8 - Installation de l'API Laravel"
echo "=============================================="

command -v php >/dev/null      || { echo "[ERREUR] PHP introuvable";      exit 1; }
command -v composer >/dev/null || { echo "[ERREUR] Composer introuvable"; exit 1; }

read -r -p "Utilisateur MySQL [root] : " DBUSER
DBUSER=${DBUSER:-root}
read -r -s -p "Mot de passe MySQL [vide si aucun] : " DBPASS
echo

if [ ! -f "$PROJECT/artisan" ]; then
  echo "[1/5] Création du projet Laravel..."
  composer create-project --prefer-dist laravel/laravel "$PROJECT"
fi

echo "[2/5] Copie des fichiers du LAB 8..."
cp -R overlay/. "$PROJECT"/

echo "[3/5] Configuration de .env et création de la base MySQL..."
php setup.php "$PROJECT" "$DBUSER" "$DBPASS" lab8

cd "$PROJECT"
echo "[4/5] Activation du routage API..."
php artisan install:api --without-migration-prompt --no-interaction

echo "[5/5] Migrations et données de test..."
php artisan config:clear
php artisan migrate --seed --force

echo
echo "Installation terminée !"
echo "  cd $PROJECT && php artisan serve"
echo "  Test : http://127.0.0.1:8000/api/products"
