/* Run with Node: node --test tests/js/obe-math.test.cjs
 * Prerequisite: mathjs@13.2.0 available in Node's module resolution path.
 * No application build or database is required.
 */
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const math = require('mathjs');

function loadHelper(library) {
    const window = { math: library };
    const code = fs.readFileSync(path.join(__dirname, '../../public/js/obe-math.js'), 'utf8');
    vm.runInNewContext(code, { window });
    return window.OBEduMath;
}

const helper = loadHelper(math);
const cases = [
    ['2/4', '1/2', true], ['0.5', '1/2', true], ['0,5', '1/2', true],
    ['-4/6', '-2/3', true], ['4/-6', '-2/3', true], ['-4/-6', '2/3', true],
    ['6/3', '2', true], ['0', '0', true], ['0.333333', '1/3', true],
    ['0.333', '1/3', false], ['3/4', '1/2', false], ['1/0', '1', false],
    ['abc', '2', false], ['', '0', false], ['  ', '0', false],
    ['1e-6', '0', false], ['0.0000009', '0', true],
    ['0.0000011', '0', false], ['-0', '0', true], [' 2 / 4 ', '0.5', true],
    ['Infinity', 'Infinity', false], ['NaN', '0', false],
    ['1+1', '2', false], ['1.5/3', '0.5', false],
    ['+2', '2', true], ['1e-3', '0.001', true],
    ['0x10', '16', true]
];

test('Math.js version and availability', () => {
    assert.equal(math.version, '13.2.0');
    assert.equal(helper.siap(), true);
});

for (const [input, key, expected] of cases) {
    test(JSON.stringify([input, key, expected]), () => {
        assert.equal(helper.cocokAngka(input, key), expected);
    });
}

test('missing library is not treated as an incorrect answer', () => {
    const unavailable = loadHelper(undefined);
    assert.equal(unavailable.siap(), false);
    assert.throws(() => unavailable.cocokAngka('1', '1'), /Math.js belum tersedia/);
});
