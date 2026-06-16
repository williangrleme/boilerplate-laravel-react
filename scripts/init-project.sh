#!/usr/bin/env bash
#
# Inicializa um novo projeto a partir deste boilerplate: define nome/slug no .env,
# gera as chaves (app, JWT, CipherSweet) e prepara o banco. Requer os containers
# de pe (docker compose up -d).
#
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

read -rp "Nome do app (APP_NAME): " APP_NAME
read -rp "Slug do app (APP_SLUG, ex.: meu-app): " APP_SLUG

[[ -f .env ]] || cp .env.example .env

sed -i.bak "s/^APP_NAME=.*/APP_NAME=\"${APP_NAME}\"/" .env
sed -i.bak "s/^APP_SLUG=.*/APP_SLUG=${APP_SLUG}/" .env
rm -f .env.bak

if ! docker compose ps --status running --quiet app >/dev/null 2>&1; then
    echo "Containers nao estao de pe. Rode 'docker compose up -d' e execute novamente."
    exit 1
fi

echo "Gerando chaves..."
docker compose exec -T app php artisan key:generate
docker compose exec -T app php artisan jwt:secret --force
docker compose exec -T app php artisan ciphersweet:generate-key

echo "Preparando banco..."
docker compose exec -T app php artisan migrate:fresh --seed --force

echo
echo "Projeto '${APP_NAME}' pronto. Acesse o app e ajuste DESIGN.md/tokens para a sua marca."
