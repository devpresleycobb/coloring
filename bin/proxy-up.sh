#!/usr/bin/env sh
set -eu

ROOT_DIR="$(CDPATH='' cd -- "$(dirname "$0")/.." && pwd)"
PROXY_COMPOSE_FILE="$ROOT_DIR/docker/proxy/compose.yml"
DYNAMIC_DIR="${LOCAL_HTTP_PROXY_DYNAMIC_DIR:-${HOME}/.openclaw/local-http-proxy/dynamic}"
COMPAT_FILE="$DYNAMIC_DIR/99-external-compat.yml"
LEGACY_PROXY_FILE="${HOME}/.openclaw/local-http-proxy/dynamic.yml"

mkdir -p "$DYNAMIC_DIR"

# Preserve any legacy file-based routes if the user already has them.
if [ -f "$LEGACY_PROXY_FILE" ]; then
    cp "$LEGACY_PROXY_FILE" "$COMPAT_FILE"
else
    rm -f "$COMPAT_FILE"
fi

if docker container inspect local-http-proxy >/dev/null 2>&1; then
    MANAGED_LABEL="$(docker inspect -f '{{index .Config.Labels "dev.jarvisedowney.proxy.managed"}}' local-http-proxy 2>/dev/null || true)"

    if [ "$MANAGED_LABEL" != "true" ]; then
        echo "Replacing the existing local-http-proxy container with the repo-managed proxy..."
        docker rm -f local-http-proxy >/dev/null
    fi
fi

if ! docker network inspect local-http-proxy >/dev/null 2>&1; then
    docker network create \
        --label "dev.jarvisedowney.proxy.shared=true" \
        local-http-proxy >/dev/null
fi

LOCAL_HTTP_PROXY_DYNAMIC_DIR="$DYNAMIC_DIR" docker compose -p local-http-proxy -f "$PROXY_COMPOSE_FILE" up -d

echo
echo "Proxy is ready."
