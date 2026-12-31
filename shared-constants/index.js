import values from './constants.json' with { type: 'json' };

function freeze(value) {
    if (value && typeof value === 'object') {
        Object.values(value).forEach(freeze);
        Object.freeze(value);
    }
    return value;
}

export const Constants = freeze(values);
export function get(key) {
    return key.split('.').reduce((value, part) => {
        if (value === null || typeof value !== 'object' || !Object.hasOwn(value, part)) throw new Error(`Unknown shared constant: ${key}`);
        return value[part];
    }, Constants);
}
export default Constants;
