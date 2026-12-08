#!/usr/bin/env bash
set -e

cd "$(dirname "$0")"

if [ ! -f .env ]; then
  cp .env.example .env
  echo "Foi criado um ficheiro .env a partir de .env.example."
  echo "Altere ADMIN_PASSWORD e as palavras-passe da base antes de continuar."
fi

set -a
source .env
set +a

if ! docker info >/dev/null 2>&1; then
  echo "Não foi possível contactar o Docker. Inicie o Docker Desktop e tente novamente."
  exit 1
fi

docker compose up -d --build

docker compose exec -T database sh -c 'mariadb -uroot -p"$MARIADB_ROOT_PASSWORD" "$MARIADB_DATABASE"' < database/migrations/2026-12-08-operational-hardening.sql

docker compose exec -T web php database/create-admin.php

echo "Portal: http://localhost:8000/public/index.php"
echo "Admin: http://localhost:8000/admin/login.php"
