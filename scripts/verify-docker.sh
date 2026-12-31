#!/usr/bin/env sh
set -eu
ROOT=$(CDPATH= cd -- "$(dirname -- "$0")/.." && pwd)
cd "$ROOT"
COMPOSE_FILE=infrastructure/docker-compose.yml
docker compose -f "$COMPOSE_FILE" ps
for SERVICE in database redis frontend backend worker scheduler nginx; do
    CONTAINER=$(docker compose -f "$COMPOSE_FILE" ps -q "$SERVICE")
    if [ -z "$CONTAINER" ]; then
        echo "Missing running service: $SERVICE" >&2
        exit 1
    fi
    HEALTH=$(docker inspect --format '{{.State.Health.Status}}' "$CONTAINER")
    if [ "$HEALTH" != healthy ]; then
        echo "$SERVICE is $HEALTH, expected healthy." >&2
        exit 1
    fi
done
PORT=$(docker compose -f "$COMPOSE_FILE" port nginx 80 | head -n 1 | sed 's/.*://')
STATUS=$(curl --max-time 15 -s -o /dev/null -w '%{http_code}' -I "http://localhost:$PORT")
case "$STATUS" in
    200|302) echo "Live application returned HTTP $STATUS." ;;
    *) echo "Unexpected application HTTP status: $STATUS" >&2; exit 1 ;;
esac
ASSET=$(docker compose -f "$COMPOSE_FILE" exec -T backend php -r '$m=json_decode(file_get_contents("public/build/manifest.json"),true);echo $m["resources/css/app.css"]["file"];')
curl --max-time 15 -fsS "http://localhost:$PORT/build/$ASSET" -o /dev/null
echo 'Frontend serves the exact asset referenced by the current backend manifest.'
