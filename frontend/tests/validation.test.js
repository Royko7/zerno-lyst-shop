/**
 * JS-правила проти спільних прикладів tests/validation-cases.json (власник — backend).
 * Ті самі приклади проганяє PHP: php tests/validation-test.php.
 * Якщо тут падає кейс — правила PHP і JS розійшлись: правимо JS, а не JSON.
 *
 *   cd frontend && npm test
 */
import { readFileSync } from 'node:fs';
import assert from 'node:assert/strict';
import { test } from 'node:test';
import { validateField } from '../src/lib/validation.js';

const cases = JSON.parse(readFileSync(new URL('../../tests/validation-cases.json', import.meta.url), 'utf8'));

test('файл прикладів не порожній', () => {
  assert.ok(cases.length > 0);
});

cases.forEach((c, i) => {
  const shown = JSON.stringify(c.value).slice(0, 40);
  test(`#${i + 1} ${c.form}.${c.field} ${shown}${c.note ? ` — ${c.note}` : ''}`, () => {
    assert.equal(validateField(c.form, c.field, c.value), c.error);
  });
});
