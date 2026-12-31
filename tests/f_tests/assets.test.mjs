import { describe, it } from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';

const rootDir = path.resolve(import.meta.dirname, '../..');

describe('Frontend Build & Static Assets', () => {
    it('has valid Vite config referencing app.css and app.js', () => {
        const viteConfig = fs.readFileSync(path.join(rootDir, 'client/vite.config.js'), 'utf8');
        assert.match(viteConfig, /resources\/css\/app\.css/);
        assert.match(viteConfig, /resources\/js\/app\.js/);
    });

    it('produces public/build/manifest.json with compiled CSS and JS bundles', () => {
        const manifestPath = path.join(rootDir, 'server/public/build/manifest.json');
        assert.ok(fs.existsSync(manifestPath), 'Expected public/build/manifest.json to exist after npm run build');

        const manifest = JSON.parse(fs.readFileSync(manifestPath, 'utf8'));
        assert.ok(manifest['resources/css/app.css'], 'Missing resources/css/app.css entry in manifest');
        assert.ok(manifest['resources/js/app.js'], 'Missing resources/js/app.js entry in manifest');

        for (const key of ['resources/css/app.css', 'resources/js/app.js']) {
            const bundlePath = path.join(rootDir, 'server/public/build', manifest[key].file);
            assert.ok(fs.existsSync(bundlePath), `Missing built bundle: ${bundlePath}`);
            assert.ok(fs.statSync(bundlePath).size > 0, `Built bundle is empty: ${bundlePath}`);
        }
    });

    it('includes required CRM static CSS and JS assets', () => {
        const requiredAssets = [
            'server/public/css/crm-theme.css',
            'server/public/css/editorial.css',
            'server/public/css/buyer-portal.css',
            'server/public/css/mobile.css',
            'server/public/js/timezone-picker.js',
        ];

        for (const relPath of requiredAssets) {
            const fullPath = path.join(rootDir, relPath);
            assert.ok(fs.existsSync(fullPath), `Missing static asset: ${relPath}`);
            assert.ok(fs.statSync(fullPath).size > 0, `Static asset is empty: ${relPath}`);
        }
    });
});
