#!/usr/bin/env sh
set -eu

ROOT_DIR="$(CDPATH='' cd -- "$(dirname "$0")/.." && pwd)"
ENV_FILE="$ROOT_DIR/.env"
RESERVED_PORTS=""

require_command() {
    command -v "$1" >/dev/null 2>&1 || {
        echo "Missing required command: $1" >&2
        exit 1
    }
}

ensure_env_file() {
    if [ -f "$ENV_FILE" ]; then
        return
    fi

    cp "$ROOT_DIR/.env.example" "$ENV_FILE"
}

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

upsert_env_value() {
    key="$1"
    value="$2"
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
    ' "$ENV_FILE" >"$tmp_file"

    mv "$tmp_file" "$ENV_FILE"
}

slugify_value() {
    value="$1"

    value="$(printf '%s' "$value" | tr '[:upper:]' '[:lower:]')"
    value="$(printf '%s' "$value" | sed 's/[^a-z0-9]/-/g; s/-\{2,\}/-/g; s/^-//; s/-$//')"

    printf '%s' "$value"
}

port_reserved_in_script() {
    case " $RESERVED_PORTS " in
        *" $1 "*) return 0 ;;
        *) return 1 ;;
    esac
}

project_service_container() {
    (
        cd "$ROOT_DIR"
        docker compose ps -q "$1" 2>/dev/null || true
    ) | tr -d '\n'
}

project_service_owns_port() {
    service="$1"
    container_port="$2"
    host_port="$3"

    container_id="$(project_service_container "$service")"

    if [ -z "$container_id" ]; then
        return 1
    fi

    current_host_port="$(docker port "$container_id" "$container_port/tcp" 2>/dev/null | awk -F: 'NR == 1 { print $NF }')"

    [ "$current_host_port" = "$host_port" ]
}

port_is_available() {
    candidate="$1"
    service="$2"
    container_port="$3"

    if port_reserved_in_script "$candidate"; then
        return 1
    fi

    if project_service_owns_port "$service" "$container_port" "$candidate"; then
        return 0
    fi

    ! lsof -nP -iTCP:"$candidate" -sTCP:LISTEN >/dev/null 2>&1
}

assign_port() {
    variable_name="$1"
    key="$2"
    default_port="$3"
    service="$4"
    container_port_mode="$5"
    port="$(read_env_value "$key" || true)"

    case "$port" in
        ''|*[!0-9]*)
            port="$default_port"
            ;;
    esac

    while ! port_is_available \
        "$port" \
        "$service" \
        "$([ "$container_port_mode" = "candidate" ] && printf '%s' "$port" || printf '%s' "$container_port_mode")"; do
        port=$((port + 1))
    done

    RESERVED_PORTS="$RESERVED_PORTS $port"

    eval "$variable_name=\$port"
}

require_command awk
require_command docker
require_command lsof
require_command mktemp
require_command sed
ensure_env_file

if [ ! -x "$ROOT_DIR/vendor/bin/sail" ]; then
    echo "Install Composer dependencies first so vendor/bin/sail is available." >&2
    exit 1
fi

PROJECT_SLUG="$(slugify_value "$(basename "$ROOT_DIR")")"
APP_NAME_VALUE="$(read_env_value APP_NAME || true)"
APP_PROXY_SLUG="$(read_env_value APP_PROXY_SLUG || true)"
APP_PROXY_HOST="$(read_env_value APP_PROXY_HOST || true)"
MAILPIT_PROXY_HOST="$(read_env_value MAILPIT_PROXY_HOST || true)"
REDIS_COMMANDER_PROXY_HOST="$(read_env_value REDIS_COMMANDER_PROXY_HOST || true)"
DB_ADMIN_PROXY_HOST="$(read_env_value DB_ADMIN_PROXY_HOST || true)"

: "${PROJECT_SLUG:=app}"

if [ -z "$APP_PROXY_SLUG" ]; then
    APP_PROXY_SLUG="$PROJECT_SLUG"

    if [ "$PROJECT_SLUG" = "laravel-starter-kit" ] && [ -n "$APP_NAME_VALUE" ]; then
        APP_PROXY_SLUG="$(slugify_value "$APP_NAME_VALUE")"
    fi
fi

APP_PROXY_SLUG="$(slugify_value "$APP_PROXY_SLUG")"
: "${APP_PROXY_SLUG:=$PROJECT_SLUG}"

if [ "$APP_PROXY_SLUG" != "laravel" ]; then
    [ "$APP_PROXY_HOST" = "laravel.localhost" ] && APP_PROXY_HOST=''
    [ "$MAILPIT_PROXY_HOST" = "laravel.mail.localhost" ] && MAILPIT_PROXY_HOST=''
    [ "$REDIS_COMMANDER_PROXY_HOST" = "laravel.redis.localhost" ] && REDIS_COMMANDER_PROXY_HOST=''
    [ "$DB_ADMIN_PROXY_HOST" = "laravel.sql.localhost" ] && DB_ADMIN_PROXY_HOST=''
fi

: "${APP_PROXY_HOST:=${APP_PROXY_SLUG}.localhost}"
: "${MAILPIT_PROXY_HOST:=${APP_PROXY_SLUG}.mail.localhost}"
: "${REDIS_COMMANDER_PROXY_HOST:=${APP_PROXY_SLUG}.redis.localhost}"
: "${DB_ADMIN_PROXY_HOST:=${APP_PROXY_SLUG}.sql.localhost}"

APP_URL="http://${APP_PROXY_HOST}"
assign_port APP_PORT APP_PORT 8080 laravel.test 80
assign_port VITE_PORT VITE_PORT 5173 laravel.test candidate
assign_port FORWARD_REDIS_PORT FORWARD_REDIS_PORT 6379 redis 6379
assign_port FORWARD_REDIS_COMMANDER_PORT FORWARD_REDIS_COMMANDER_PORT 8081 redis-commander 8081
assign_port FORWARD_MAILPIT_PORT FORWARD_MAILPIT_PORT 1025 mailpit 1025
assign_port FORWARD_MAILPIT_DASHBOARD_PORT FORWARD_MAILPIT_DASHBOARD_PORT 8025 mailpit 8025
assign_port FORWARD_DB_PORT FORWARD_DB_PORT 5432 pgsql 5432
assign_port FORWARD_DB_ADMIN_PORT FORWARD_DB_ADMIN_PORT 8082 adminer 8080

upsert_env_value APP_URL "$APP_URL"
upsert_env_value APP_PORT "$APP_PORT"
upsert_env_value VITE_PORT "$VITE_PORT"
upsert_env_value APP_PROXY_SLUG "$APP_PROXY_SLUG"
upsert_env_value APP_PROXY_HOST "$APP_PROXY_HOST"
upsert_env_value MAILPIT_PROXY_HOST "$MAILPIT_PROXY_HOST"
upsert_env_value REDIS_COMMANDER_PROXY_HOST "$REDIS_COMMANDER_PROXY_HOST"
upsert_env_value DB_ADMIN_PROXY_HOST "$DB_ADMIN_PROXY_HOST"
upsert_env_value FORWARD_REDIS_PORT "$FORWARD_REDIS_PORT"
upsert_env_value FORWARD_REDIS_COMMANDER_PORT "$FORWARD_REDIS_COMMANDER_PORT"
upsert_env_value FORWARD_MAILPIT_PORT "$FORWARD_MAILPIT_PORT"
upsert_env_value FORWARD_MAILPIT_DASHBOARD_PORT "$FORWARD_MAILPIT_DASHBOARD_PORT"
upsert_env_value FORWARD_DB_PORT "$FORWARD_DB_PORT"
upsert_env_value FORWARD_DB_ADMIN_PORT "$FORWARD_DB_ADMIN_PORT"

sh "$ROOT_DIR/bin/proxy-up.sh"

cd "$ROOT_DIR"
./vendor/bin/sail up -d
sh "$ROOT_DIR/bin/pgsql-prepare.sh"

echo
echo "Local URLs:"
echo "  App:   http://$APP_PROXY_HOST"
echo "  Mail:  http://$MAILPIT_PROXY_HOST"
echo "  Redis: http://$REDIS_COMMANDER_PROXY_HOST"
echo "  SQL:   http://$DB_ADMIN_PROXY_HOST"
echo
echo "Direct ports:"
echo "  App:             http://127.0.0.1:$APP_PORT"
echo "  Vite:            http://127.0.0.1:$VITE_PORT"
echo "  Redis:           127.0.0.1:$FORWARD_REDIS_PORT"
echo "  Redis Commander: http://127.0.0.1:$FORWARD_REDIS_COMMANDER_PORT"
echo "  Mailpit SMTP:    127.0.0.1:$FORWARD_MAILPIT_PORT"
echo "  Mailpit UI:      http://127.0.0.1:$FORWARD_MAILPIT_DASHBOARD_PORT"
echo "  Postgres:        127.0.0.1:$FORWARD_DB_PORT"
echo "  Adminer:         http://127.0.0.1:$FORWARD_DB_ADMIN_PORT"
