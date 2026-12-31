#!/usr/bin/env sh
set -eu
pg_isready -h 127.0.0.1 -U "${DB_USERNAME:-${POSTGRES_USER:-postgres}}" -d "${DB_DATABASE:-${POSTGRES_DB:-rrrgroupcrm}}"
