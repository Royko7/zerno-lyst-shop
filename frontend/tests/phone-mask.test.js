/**
 * Маска телефону: нормалізація будь-якого вводу в «+380 XX XXX XX XX» і позиція курсора.
 * Чисті функції з src/lib/phone.js; поведінку в полі (Backspace, курсор) перевіряємо в браузері.
 */
import assert from 'node:assert/strict';
import { test } from 'node:test';
import { caretAfterDigit, formatPhone, subscriberDigits } from '../src/lib/phone.js';

const mask = (raw) => formatPhone(subscriberDigits(raw));

test('вставка в різних форматах дає ту саму маску', () => {
  for (const raw of [
    '0671234567',
    '+380671234567',
    '380 67 123 45 67',
    '+38 (067) 123-45-67',
    '+380 671234567',
    '+380 380 67 123 45 67', // вставили з кодом країни в поле, де вже є маска
    '+380 0671234567', //       вставили з нулем у поле з маскою
    '+380 67 123 45 67',
  ]) {
    assert.equal(mask(raw), '+380 67 123 45 67', raw);
  }
});

test('звичка набирати «0» першим не ламає номер', () => {
  assert.equal(mask('+380 0'), '+380 ');
  assert.equal(mask('+380 06'), '+380 6');
});

test('неповний номер групується поступово', () => {
  assert.equal(mask('+380 '), '+380 ');
  assert.equal(mask('+380 6'), '+380 6');
  assert.equal(mask('+380 671'), '+380 67 1');
  assert.equal(mask('+380 6712345'), '+380 67 123 45');
});

test('зайве відкидається: букви, 10-та цифра, повноширинні цифри', () => {
  assert.equal(mask('+380 67a12b3'), '+380 67 123');
  assert.equal(mask('+380 6712345678'), '+380 67 123 45 67');
  assert.equal(mask('０６７'), '+380 ');
});

test('без маски в полі (виділили все і стерли) префікс повертається', () => {
  assert.equal(mask(''), '+380 ');
  assert.equal(mask('7'), '+380 7');
});

test('курсор стає одразу після n-ї цифри, з урахуванням пробілів', () => {
  //                 +380 67 123 45 67
  assert.equal(caretAfterDigit(0), 5); //  +380 |
  assert.equal(caretAfterDigit(2), 7); //  +380 67|
  assert.equal(caretAfterDigit(3), 9); //  +380 67 1|
  assert.equal(caretAfterDigit(9), 17); // кінець
});
