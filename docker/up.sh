#!/bin/sh
set -eu
cd "$(dirname "$0")/.."
if [ ! -e .env.docker ]; then
    umask 077
    key=$(openssl rand -base64 32)
    password=$(openssl rand -hex 24)
    printf 'SNAMI_KEY=base64:%s\nSNAMI_DB_PASSWORD=%s\nSNAMI_PORT=%s\nSNAMI_URL=%s\n' \
        "$key" "$password" "${SNAMI_PORT:-8080}" "${SNAMI_URL:-http://localhost:${SNAMI_PORT:-8080}}" > .env.docker
fi
exec docker compose --env-file .env.docker up -d --build --wait
