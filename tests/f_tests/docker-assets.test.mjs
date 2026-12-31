import { test } from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { execFile } from 'node:child_process';
import { promisify } from 'node:util';

const execute = promisify(execFile);

const publisher = path.resolve(import.meta.dirname, '../../infrastructure/docker/frontend/publish-assets.sh');
const environment = {
    ...process.env,
    PUBLISH_UID: String(process.getuid()),
    PUBLISH_GID: String(process.getgid()),
};

test('publishing a rebuilt UI removes stale assets and replaces its manifest', async () => {
    const root = fs.mkdtempSync(path.join(os.tmpdir(), 'insula-assets-'));
    const source = path.join(root, 'image');
    const target = path.join(root, 'published');
    try {
        fs.mkdirSync(source);
        fs.mkdirSync(target);
        fs.writeFileSync(path.join(source, 'manifest.json'), '{"version":1}');
        fs.writeFileSync(path.join(source, 'old.css'), 'old-ui');
        await execute('sh', [publisher, source, target], { env: environment });
        assert.equal(fs.readFileSync(path.join(target, 'old.css'), 'utf8'), 'old-ui');
        fs.rmSync(path.join(source, 'old.css'));
        fs.writeFileSync(path.join(source, 'manifest.json'), '{"version":2}');
        fs.writeFileSync(path.join(source, 'new.css'), 'new-ui');
        await execute('sh', [publisher, source, target], { env: environment });
        assert.equal(fs.existsSync(path.join(target, 'old.css')), false);
        assert.equal(fs.readFileSync(path.join(target, 'new.css'), 'utf8'), 'new-ui');
        assert.deepEqual(JSON.parse(fs.readFileSync(path.join(target, 'manifest.json'))), { version: 2 });
        assert.equal(fs.readFileSync(path.join(source, 'new.css'), 'utf8'), 'new-ui');
    } finally {
        fs.rmSync(root, { recursive: true, force: true });
    }
});

test('publisher rejects an invalid source before touching existing assets', async () => {
    const root = fs.mkdtempSync(path.join(os.tmpdir(), 'insula-assets-invalid-'));
    try {
        const source = path.join(root, 'image');
        const target = path.join(root, 'published');
        fs.mkdirSync(source);
        fs.mkdirSync(target);
        fs.writeFileSync(path.join(target, 'keep.css'), 'keep');
        await assert.rejects(execute('sh', [publisher, source, target], { env: environment }), { code: 1 });
        assert.equal(fs.readFileSync(path.join(target, 'keep.css'), 'utf8'), 'keep');
    } finally {
        fs.rmSync(root, { recursive: true, force: true });
    }
});
