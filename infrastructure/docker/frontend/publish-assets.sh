#!/usr/bin/env sh
set -eu
SOURCE=${1:-/opt/insulacrm-assets}
TARGET=${2:-/usr/share/nginx/html/build}
if [ ! -f "$SOURCE/manifest.json" ] || [ -z "$TARGET" ] || [ "$TARGET" = / ]; then
    echo 'Refusing to publish without a built manifest and a safe target.' >&2
    exit 1
fi
SOURCE=$(CDPATH= cd -- "$SOURCE" && pwd -P)
mkdir -p "$TARGET"
TARGET=$(CDPATH= cd -- "$TARGET" && pwd -P)
case "$SOURCE/" in
    "$TARGET/"*) echo 'Source must not be inside the publication target.' >&2; exit 1 ;;
esac
# The image source is outside the mounted destination. Replace stale bundles before health readiness.
find "$TARGET" -mindepth 1 -maxdepth 1 -exec rm -rf {} +
cp -a "$SOURCE/." "$TARGET/"
# Keep the published directory writable by PHP and the default local developer.
chown -R "${PUBLISH_UID:-1000}:${PUBLISH_GID:-1000}" "$TARGET"
echo 'Published current image assets; stale bundles removed.'
