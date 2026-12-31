import { test } from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { execFile } from 'node:child_process';
import { promisify } from 'node:util';

const execute = promisify(execFile);
const probe = path.resolve(import.meta.dirname, '../../infrastructure/docker/backend/healthcheck.sh');

async function runProbe(upstream, extraEnv = {}) {
    const directory = fs.mkdtempSync(path.join(os.tmpdir(), 'insula-health-'));
    try {
        fs.writeFileSync(path.join(directory, 'cgi-fcgi'), `#!/bin/sh\n${upstream}\n`, { mode: 0o755 });
        const env = { ...process.env, ...extraEnv, PATH: `${directory}:${process.env.PATH}` };
        for (const key of ['REMOTE_ADDR', 'SERVER_NAME', 'SERVER_PORT', 'SERVER_PROTOCOL', 'HTTP_HOST']) {
            delete env[key];
        }
        return await execute('sh', [probe], { env });
    } finally {
        fs.rmSync(directory, { recursive: true, force: true });
    }
}

test('FastCGI health probe supplies a complete local HTTP request', async () => {
    await runProbe(`
[ "$REMOTE_ADDR" = 127.0.0.1 ] || { echo 'Missing loopback client address' >&2; exit 1; }
[ "$SERVER_NAME" = localhost ] && [ "$HTTP_HOST" = localhost ] || exit 1
[ "$SERVER_PORT" = 80 ] && [ "$SERVER_PROTOCOL" = HTTP/1.1 ] || exit 1
[ "$REQUEST_METHOD" = GET ] && [ "$REQUEST_URI" = /up ] || exit 1
[ "$SCRIPT_FILENAME" = /var/www/server/public/index.php ] || exit 1
[ "$1" = -bind ] && [ "$2" = -connect ] && [ "$3" = 127.0.0.1:9000 ] || exit 1
printf 'Content-Type: text/html\r\n\r\nApplication up\n'
`);
});

test('probe rejects an unavailable FastCGI backend', async () => {
    await assert.rejects(runProbe('exit 1'), { code: 1 });
});

test('probe rejects HTTP failure even when its body contains the health text', async () => {
    await assert.rejects(runProbe("printf 'Status: 500 Internal Server Error\\r\\n\\r\\nApplication up\\n'"), { code: 1 });
});

test('probe does not leak container APP_KEY into FastCGI request parameters', async () => {
    await runProbe(`
[ -z "\${APP_KEY+x}" ] || { echo 'Leaked APP_KEY into FastCGI params' >&2; exit 1; }
printf 'Content-Type: text/html\\r\\n\\r\\nApplication up\\n'
`, { APP_KEY: '' });
});
