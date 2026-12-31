#!/usr/bin/env sh
set -eu
case "${REDIS_PASSWORD:-}" in
    ''|null) redis-cli ping | grep -q PONG ;;
    *) REDISCLI_AUTH="$REDIS_PASSWORD" redis-cli --no-auth-warning ping | grep -q PONG ;;
esac
