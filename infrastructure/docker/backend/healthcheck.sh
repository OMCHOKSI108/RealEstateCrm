#!/usr/bin/env sh
set -eu
# Direct FastCGI requests must mirror Nginx: include local HTTP metadata and do not
# forward stale container env vars (such as an empty APP_KEY before entrypoint keygen).
RESPONSE=$(env -i PATH="$PATH" \
    SCRIPT_FILENAME=/var/www/server/public/index.php \
    SCRIPT_NAME=/index.php REQUEST_METHOD=GET REQUEST_URI=/up QUERY_STRING='' \
    REMOTE_ADDR=127.0.0.1 REMOTE_PORT=0 SERVER_NAME=localhost SERVER_PORT=80 \
    SERVER_PROTOCOL=HTTP/1.1 HTTP_HOST=localhost GATEWAY_INTERFACE=CGI/1.1 \
    DOCUMENT_ROOT=/var/www/server/public \
    cgi-fcgi -bind -connect 127.0.0.1:9000)
# FastCGI omits Status for HTTP 200. Reject explicit redirects/errors before checking the body.
if printf '%s\n' "$RESPONSE" | grep -Eiq '^Status: ' && \
    ! printf '%s\n' "$RESPONSE" | grep -Eiq '^Status: 200([[:space:]]|$)'; then
    echo 'Laravel health endpoint returned a non-200 response.' >&2
    exit 1
fi
printf '%s\n' "$RESPONSE" | grep -q 'Application up'
