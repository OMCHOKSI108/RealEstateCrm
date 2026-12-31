#!/usr/bin/env sh
set -eu
case "${REDIS_PASSWORD:-}" in
    ''|null) exec /usr/local/bin/docker-entrypoint.sh "$@" ;;
    *) exec /usr/local/bin/docker-entrypoint.sh "$@" --requirepass "$REDIS_PASSWORD" ;;
esac
