#!/usr/bin/env sh
set -eu
ROOT=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
cd "$ROOT"
HOOK=$(git rev-parse --git-path hooks/pre-push)
mkdir -p "$(dirname -- "$HOOK")"
if [ -f "$HOOK" ] && ! grep -q 'InsulaCRM repository guardrails' "$HOOK"; then
    if [ -e "$HOOK.before-insulacrm" ]; then
        echo 'An existing hook backup is present; refusing to overwrite it.' >&2
        exit 1
    fi
    mv "$HOOK" "$HOOK.before-insulacrm"
fi
cp scripts/hooks/pre-push "$HOOK"
chmod +x "$HOOK"
echo 'Installed InsulaCRM pre-push checks; previous hook is chained if present.'
