/**
 * Правила валідації форм — дзеркало public/lib/validation.php (контракт, розділ 5).
 * Чисті функції без DOM: на вході сирий рядок, на виході текст помилки або null.
 * Збіг із PHP перевіряє frontend/tests/validation.test.js на спільних прикладах
 * tests/validation-cases.json. Правило змінилось — спершу новий кейс у JSON.
 *
 * Дві пастки, які тут враховано:
 *  - пробіли: NBSP (U+00A0), U+202F, BOM (U+FEFF) — той самий клас, що VALIDATION_WS у PHP;
 *  - довжина: рахуємо символи (code points) через [...s], бо .length рахує UTF-16 одиниці,
 *    і емодзі важив би 2, а PHP mb_strlen рахує його за 1.
 */

import { OPERATOR_CODES } from './phone.js';

const WS = '[\\s\\p{Z}\\uFEFF]';
const TRIM = new RegExp(`^${WS}+|${WS}+$`, 'gu');
const SPLIT = new RegExp(`${WS}+`, 'u');
const PHONE_JUNK = new RegExp(`(?:${WS}|[()\\-])+`, 'gu');

// Слово імені: літери, апостроф трьох видів або дефіс лише всередині («Дарʼя», «Анна-Марія»)
const WORD = "\\p{L}+(?:['ʼ’\\-]\\p{L}+)*";
const FULL_NAME = new RegExp(`^${WORD}(?:${WS}+${WORD})+$`, 'u');

// Дозволені символи телефону: ASCII-цифри, «+», дужки, дефіс і пробіли того ж класу.
// [0-9], а не \d: повноширинні «０６７» — не цифри ні тут, ні в PHP.
const PHONE_CHARS = new RegExp(`^(?:[0-9+()\\-]|${WS})*$`, 'u');
// Префікс перед 9 цифрами абонента: «+380» або «380» разом із зайвим «0» після них
// («+380 067…» — звичка дописати нуль), або лише «0». Однозначно, бо жоден код оператора
// не починається з 0.
const PHONE_PREFIX = /^(?:(?:\+380|380)0?|0)/;

// Підмножина FILTER_VALIDATE_EMAIL: лише ASCII, крапки не на краях і не підряд,
// домен з крапкою, мітки без дефіса на краях. Лапки й IP-літерали PHP теж приймає,
// але на сайті кави їх не чекаємо: якщо правила розійдуться, вирішить сервер.
const EMAIL =
  /^(?=[^@]{1,64}@)[A-Za-z0-9!#$%&'*+/=?^_`{|}~-]+(?:\.[A-Za-z0-9!#$%&'*+/=?^_`{|}~-]+)*@(?:[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?\.)+[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?$/;

const length = (value) => [...value].length;
const letters = (value) => value.match(/\p{L}/gu)?.length ?? 0;

/** trim за тими самими правилами, що mb_trim_ws() у PHP. */
export function trimWs(value) {
  return String(value ?? '').replace(TRIM, '');
}

export function validateFullName(name) {
  if (name === '') return 'Вкажіть імʼя та прізвище';
  const error = 'Вкажіть імʼя та прізвище через пробіл';
  if (length(name) > 100 || !FULL_NAME.test(name)) return error;
  // Кожне слово ≥ 2 літер: «Олена К» — не прізвище
  if (name.split(SPLIT).some((part) => letters(part) < 2)) return error;
  return null;
}

/**
 * Порядок — як у контракті й PHP: порожнє → символи → довжина → код оператора.
 * Показується перша помилка.
 */
export function validatePhone(phone) {
  const compact = phone.replace(PHONE_JUNK, '');
  // Лише маска «+380 » без цифр абонента — для людини це порожнє поле
  if (compact === '' || compact === '+380') return 'Вкажіть номер телефону';
  // Символи дозволені, але «+» — лише один і лише на початку, і тільки як «+380»:
  // «++380…» і «+7916…» — помилка формату, а не довжини (так само в phone_check() у PHP)
  const format = 'Невірний формат телефону. Приклад: +380 67 123 45 67';
  if (!PHONE_CHARS.test(phone) || !/^\+?[0-9]+$/.test(compact)) return format;
  if (compact.startsWith('+') && !compact.startsWith('+380')) return format;

  const subscriber = compact.replace(PHONE_PREFIX, '');
  if (!/^[0-9]{9}$/.test(subscriber)) return 'Номер має містити 9 цифр після +380';
  if (!OPERATOR_CODES.includes(subscriber.slice(0, 2))) {
    return 'Невідомий код оператора. Номер має починатися, наприклад, з 67, 50 або 63';
  }
  return null;
}

export function validateEmail(email) {
  if (email === '') return 'Вкажіть email';
  if (!EMAIL.test(email)) return 'Невірний формат email';
  return null;
}

export function validateAddress(address) {
  if (address === '') return 'Вкажіть адресу доставки';
  if (length(address) < 5) return 'Адреса занадто коротка';
  if (letters(address) < 3) return 'Вкажіть місто і відділення або вулицю'; // «!!!!!» чи «12345»
  return null;
}

export function validateComment(comment) {
  return length(comment) > 500 ? 'Коментар — до 500 символів' : null;
}

export function validateContactName(name) {
  const count = length(name);
  if (count < 2 || count > 60) return 'Вкажіть імʼя';
  if (letters(name) < 2) return 'Вкажіть імʼя літерами'; // «!!» чи «12»
  return null;
}

export function validateMessage(message) {
  const count = length(message);
  if (count === 0) return 'Напишіть повідомлення';
  if (count < 10) return 'Повідомлення занадто коротке (мінімум 10 символів)';
  if (count > 1000) return 'Повідомлення — до 1000 символів';
  return null;
}

/** Які правила на якій формі — як validate_checkout() / validate_contact() у PHP. */
export const RULES = {
  checkout: {
    name: validateFullName,
    phone: validatePhone,
    email: validateEmail,
    address: validateAddress,
    comment: validateComment,
  },
  contact: {
    name: validateContactName,
    email: validateEmail,
    message: validateMessage,
  },
};

/** Помилка одного поля за сирим значенням (з trim, як field_value() у PHP). */
export function validateField(form, field, rawValue) {
  const rule = RULES[form]?.[field];
  return rule ? rule(trimWs(rawValue)) : null;
}
