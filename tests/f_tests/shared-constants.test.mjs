import { test } from 'node:test';
import assert from 'node:assert/strict';
import { Constants, get } from '../../shared-constants/index.js';

test('domain access preserves externally used status and role codes', () => {
    assert.equal(get('ENUM_ADMIN'), 'admin');
    assert.equal(get('ENUM_CLOSED_WON'), 'closed_won');
    assert.equal(get('ENUM_REALESTATE'), 'realestate');
    assert.equal(Constants.HTTP_AJAX_HEADER, 'X-Requested-With');
});

test('nested domain data is immutable', () => {
    assert.ok(Object.isFrozen(Constants));
    assert.ok(Object.isFrozen(Constants.DEAL_STAGES));
    assert.throws(() => { Constants.DEAL_STAGES.invalid = 'invalid'; }, TypeError);
});

test('unknown and primitive paths fail explicitly', () => {
    assert.throws(() => get('UNKNOWN_CONSTANT'), /Unknown shared constant/);
    assert.throws(() => get('ENUM_ADMIN.missing'), /Unknown shared constant/);
});
