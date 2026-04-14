#!/usr/bin/env bash
set -euo pipefail

usage() {
    cat <<'EOF'
Bootstrap a fresh app from this local Laravel starter kit without inheriting git history
while using the starter's shared-proxy-safe local startup flow.

Usage:
  bootstrap_starter_app.sh --project-name <name> [options]

Options:
  --project-name <name>   Required. Project name or slug for the new app.
  --source-dir <path>     Starter repo path. Defaults to this repo root.
  --target-root <path>    Parent directory for the new app. Defaults to $HOME/projects
  --start <mode>          Startup mode: up or none. Defaults to up.
  --no-seed               Skip database seeding.
  --readme-file <path>    Copy this file to README.md and commit it after bootstrap.
  -h, --help              Show this help.
EOF
}

die() {
    printf 'Error: %s\n' "$1" >&2
    exit 1
}

require_command() {
    command -v "$1" >/dev/null 2>&1 || die "Missing required command: $1"
}

slugify() {
    printf '%s' "$1" \
        | tr '[:upper:]' '[:lower:]' \
        | sed 's/[^a-z0-9]/-/g; s/-\{2,\}/-/g; s/^-//; s/-$//'
}

upsert_env_file() {
    local file="$1"
    local key="$2"
    local value="$3"
    local tmp_file

    tmp_file="$(mktemp)"

    awk -v key="$key" -v value="$value" '
        BEGIN {
            found = 0
        }

        $0 ~ "^" key "=" {
            print key "=" value
            found = 1
            next
        }

        {
            print
        }

        END {
            if (! found) {
                print key "=" value
            }
        }
    ' "$file" >"$tmp_file"

    mv "$tmp_file" "$file"
}

read_env_file() {
    local file="$1"
    local key="$2"
    local value

    value="$(sed -n "s/^${key}=//p" "$file" | tail -n 1)"
    value="${value#\"}"
    value="${value%\"}"

    printf '%s' "$value"
}

SCRIPT_DIR="$(CDPATH='' cd -- "$(dirname "$0")" && pwd -P)"
SOURCE_DIR="$(git -C "$SCRIPT_DIR" rev-parse --show-toplevel 2>/dev/null || true)"
TARGET_ROOT="${HOME}/projects"
PROJECT_NAME=""
START_MODE="up"
SEED_DATABASE="yes"
README_FILE=""

[ -n "$SOURCE_DIR" ] || die "Could not determine the starter repo root from $SCRIPT_DIR"

while [ "$#" -gt 0 ]; do
    case "$1" in
        --project-name)
            [ "$#" -ge 2 ] || die "--project-name requires a value"
            PROJECT_NAME="$2"
            shift 2
            ;;
        --source-dir)
            [ "$#" -ge 2 ] || die "--source-dir requires a value"
            SOURCE_DIR="$2"
            shift 2
            ;;
        --target-root)
            [ "$#" -ge 2 ] || die "--target-root requires a value"
            TARGET_ROOT="$2"
            shift 2
            ;;
        --start)
            [ "$#" -ge 2 ] || die "--start requires a value"
            START_MODE="$2"
            shift 2
            ;;
        --no-seed)
            SEED_DATABASE="no"
            shift
            ;;
        --readme-file)
            [ "$#" -ge 2 ] || die "--readme-file requires a value"
            README_FILE="$2"
            shift 2
            ;;
        -h|--help)
            usage
            exit 0
            ;;
        *)
            die "Unknown argument: $1"
            ;;
    esac
done

[ -n "$PROJECT_NAME" ] || die "--project-name is required"
[ -d "$SOURCE_DIR" ] || die "Starter repo not found at $SOURCE_DIR"
[ "$START_MODE" = "up" ] || [ "$START_MODE" = "none" ] || die "--start must be one of: up, none"
[ -z "$README_FILE" ] || [ -f "$README_FILE" ] || die "README file not found at $README_FILE"

require_command git
require_command tar
require_command awk
require_command sed
require_command composer
require_command docker
require_command cp

PROJECT_SLUG="$(slugify "$PROJECT_NAME")"
[ -n "$PROJECT_SLUG" ] || die "Project name must contain at least one letter or number"

TARGET_DIR="$TARGET_ROOT/$PROJECT_SLUG"
[ ! -e "$TARGET_DIR" ] || die "Target already exists: $TARGET_DIR"

SOURCE_STATUS="$(git -C "$SOURCE_DIR" status --porcelain --untracked-files=all)"
[ -z "$SOURCE_STATUS" ] || die "Starter repo is dirty. Commit or stash changes in $SOURCE_DIR first."

SOURCE_COMMIT="$(git -C "$SOURCE_DIR" rev-parse HEAD)"

mkdir -p "$TARGET_DIR"
git -C "$SOURCE_DIR" archive --format=tar "$SOURCE_COMMIT" | tar -xf - -C "$TARGET_DIR"

cd "$TARGET_DIR"

if git init -b main >/dev/null 2>&1; then
    :
else
    git init >/dev/null
fi

git add .
git commit -m "Initial commit from starter kit" >/dev/null

cp .env.example .env

upsert_env_file .env APP_NAME "$PROJECT_SLUG"
upsert_env_file .env APP_URL "http://${PROJECT_SLUG}.localhost"
upsert_env_file .env APP_PROXY_SLUG "$PROJECT_SLUG"
upsert_env_file .env APP_PROXY_HOST "${PROJECT_SLUG}.localhost"
upsert_env_file .env MAILPIT_PROXY_HOST "${PROJECT_SLUG}.mail.localhost"
upsert_env_file .env REDIS_COMMANDER_PROXY_HOST "${PROJECT_SLUG}.redis.localhost"
upsert_env_file .env DB_ADMIN_PROXY_HOST "${PROJECT_SLUG}.sql.localhost"

composer install >/dev/null

if [ "$START_MODE" = "up" ]; then
    ./bin/local-up.sh >/dev/null
    ./vendor/bin/sail artisan key:generate --ansi >/dev/null
    ./vendor/bin/sail artisan migrate --force --ansi >/dev/null

    if [ "$SEED_DATABASE" = "yes" ]; then
        ./vendor/bin/sail artisan db:seed --force >/dev/null
    fi

    ./vendor/bin/sail npm ci >/dev/null
    ./vendor/bin/sail npm run build >/dev/null
fi

README_COMMIT_CREATED="no"

if [ -n "$README_FILE" ]; then
    cp "$README_FILE" README.md

    if [ -n "$(git status --short -- README.md)" ]; then
        git add README.md
        git commit -m "Add project README" >/dev/null
        README_COMMIT_CREATED="yes"
    fi
fi

TRACKED_CHANGES="$(git status --short --untracked-files=no)"
[ -z "$TRACKED_CHANGES" ] || die "Bootstrap dirtied tracked files:\n$TRACKED_CHANGES"

APP_URL="$(read_env_file .env APP_URL)"
VITE_PORT="$(read_env_file .env VITE_PORT)"
REDIS_PORT="$(read_env_file .env FORWARD_REDIS_PORT)"
REDIS_COMMANDER_PORT="$(read_env_file .env FORWARD_REDIS_COMMANDER_PORT)"
MAILPIT_SMTP_PORT="$(read_env_file .env FORWARD_MAILPIT_PORT)"
MAILPIT_DASHBOARD_PORT="$(read_env_file .env FORWARD_MAILPIT_DASHBOARD_PORT)"
DB_PORT="$(read_env_file .env FORWARD_DB_PORT)"
DB_ADMIN_PORT="$(read_env_file .env FORWARD_DB_ADMIN_PORT)"
MAILPIT_PROXY_HOST="$(read_env_file .env MAILPIT_PROXY_HOST)"
REDIS_COMMANDER_PROXY_HOST="$(read_env_file .env REDIS_COMMANDER_PROXY_HOST)"
DB_ADMIN_PROXY_HOST="$(read_env_file .env DB_ADMIN_PROXY_HOST)"

printf 'Project directory: %s\n' "$TARGET_DIR"
printf 'Source commit: %s\n' "$SOURCE_COMMIT"
printf 'Git history: detached from starter repo with a fresh local root commit\n'
printf 'README commit created: %s\n' "$README_COMMIT_CREATED"
printf 'App URL: %s\n' "$APP_URL"

if [ "$START_MODE" = "up" ]; then
    printf 'Mailpit URL: http://%s\n' "$MAILPIT_PROXY_HOST"
    printf 'Redis Commander URL: http://%s\n' "$REDIS_COMMANDER_PROXY_HOST"
    printf 'Adminer URL: http://%s\n' "$DB_ADMIN_PROXY_HOST"
    printf 'Vite URL: http://127.0.0.1:%s\n' "$VITE_PORT"
    printf 'Direct app URL: http://127.0.0.1:%s\n' "$(read_env_file .env APP_PORT)"
    printf 'Direct Mailpit UI: http://127.0.0.1:%s\n' "$MAILPIT_DASHBOARD_PORT"
    printf 'Direct Redis Commander URL: http://127.0.0.1:%s\n' "$REDIS_COMMANDER_PORT"
    printf 'Direct Adminer URL: http://127.0.0.1:%s\n' "$DB_ADMIN_PORT"
    printf 'Direct Redis port: 127.0.0.1:%s\n' "$REDIS_PORT"
    printf 'Direct Mailpit SMTP port: 127.0.0.1:%s\n' "$MAILPIT_SMTP_PORT"
    printf 'Direct Postgres port: 127.0.0.1:%s\n' "$DB_PORT"
    printf 'Seeded login: test@example.com / password\n'
fi
