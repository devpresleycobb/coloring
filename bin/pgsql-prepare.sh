#!/usr/bin/env sh
set -eu

ROOT_DIR="$(CDPATH='' cd -- "$(dirname "$0")/.." && pwd)"
ENV_FILE="$ROOT_DIR/.env"

read_env_value() {
    key="$1"

    if [ ! -f "$ENV_FILE" ]; then
        return 1
    fi

    value="$(sed -n "s/^${key}=//p" "$ENV_FILE" | tail -n 1)"

    if [ -z "$value" ]; then
        return 1
    fi

    value="${value#\"}"
    value="${value%\"}"

    printf '%s' "$value"
}

DB_USERNAME="$(read_env_value DB_USERNAME || true)"
DB_DATABASE="$(read_env_value DB_DATABASE || true)"

: "${DB_USERNAME:=sail}"
: "${DB_DATABASE:=laravel}"

cd "$ROOT_DIR"

ATTEMPTS=0

while ! ./vendor/bin/sail exec -T pgsql pg_isready -U "$DB_USERNAME" -d postgres >/dev/null 2>&1; do
    ATTEMPTS=$((ATTEMPTS + 1))

    if [ "$ATTEMPTS" -ge 30 ]; then
        echo "Postgres did not become ready in time." >&2
        exit 1
    fi

    sleep 1
done

TESTING_EXISTS="$(
    ./vendor/bin/sail exec -T pgsql psql -U "$DB_USERNAME" -d postgres -tAc "SELECT 1 FROM pg_database WHERE datname = 'testing';" 2>/dev/null || true
)"

if [ "$TESTING_EXISTS" != "1" ]; then
    ./vendor/bin/sail exec -T pgsql psql -U "$DB_USERNAME" -d postgres -c "CREATE DATABASE testing;" >/dev/null
fi

./vendor/bin/sail exec -T pgsql psql -U "$DB_USERNAME" -d "$DB_DATABASE" -c "CREATE EXTENSION IF NOT EXISTS vector;" >/dev/null
./vendor/bin/sail exec -T pgsql psql -U "$DB_USERNAME" -d testing -c "CREATE EXTENSION IF NOT EXISTS vector;" >/dev/null

echo "Postgres vector extension is ready."
