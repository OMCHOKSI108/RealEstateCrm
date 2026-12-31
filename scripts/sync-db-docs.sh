#!/usr/bin/env sh
set -eu
ROOT=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
cd "$ROOT"
if [ "${1:-}" = "--check" ]; then
    OUTPUT=$(mktemp)
    trap 'rm -f "$OUTPUT"' EXIT HUP INT TERM
    php scripts/db/generate-schema.php "$OUTPUT"
    if ! cmp -s docs/database.md "$OUTPUT"; then
        diff -u docs/database.md "$OUTPUT" || true
        echo 'Database documentation is stale. Run ./scripts/sync-db-docs.sh.' >&2
        exit 1
    fi
    echo 'Database documentation is current.'
else
    php scripts/db/generate-schema.php docs/database.md
fi
