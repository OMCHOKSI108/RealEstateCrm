#!/usr/bin/env sh
set -eu
export POSTGRES_DB="${DB_DATABASE:-${POSTGRES_DB:-rrrgroupcrm}}"
export POSTGRES_USER="${DB_USERNAME:-${POSTGRES_USER:-postgres}}"
export POSTGRES_PASSWORD="${DB_PASSWORD:-${POSTGRES_PASSWORD:-postgres}}"
exec /usr/local/bin/docker-entrypoint.sh "$@"
