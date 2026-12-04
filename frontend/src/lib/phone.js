/**
 * Телефон України: спільне для маски поля (enhance/phone-mask.js) і для правила
 * валідації (lib/validation.js). Контракт, розділ 5, блок «Телефон — деталі».
 * Чисті функції без DOM, тож їх перевіряє node --test.
 */

/** Незмінна частина поля. Користувач вводить лише 9 цифр після неї. */
export const PHONE_PREFIX = '+380 ';

/**
 * Коди мобільних операторів (дві цифри після +380). Одна константа на весь фронтенд,
 * дзеркало списку в PHP. Міські коди (44 тощо) навмисно не приймаємо.
 * Список затвердив користувач (контракт, розділ 5): 39 — історичний код Київстару, 89 не приймаємо.
 */
export const OPERATOR_CODES = [
  '67', '68', '77', '96', '97', '98', '39', // Київстар
  '50', '66', '75', '95', '99', //             Vodafone
  '63', '73', '93', //                         lifecell
  '91', //                                     ТриМоб / U Mobile
  '94', //                                     Інтертелеком
  '92', //                                     PEOPLEnet
];

const SUBSCRIBER_LENGTH = 9;
// Після якої цифри стоїть пробіл: 67 123 45 67
const GROUP_ENDS = [2, 5, 7];

/**
 * Цифри абонента (до 9) з будь-якого вводу: набраного в маску, вставленого, автозаповненого.
 *
 * Спершу відрізаємо нашу маску «+380», і лише потім розбираємо решту як окремий ввід.
 * Інакше вставка «380 67 123 45 67» у поле з префіксом дала б «+380 380 67…», і одне
 * «прибрати 380» зʼїло б префікс маски, а не вставлений код країни.
 * Тільки ASCII-цифри: повноширинні «０６７» відкидаються, як і в правилі валідації.
 */
export function subscriberDigits(raw) {
  let value = String(raw ?? '');
  if (value.startsWith('+380')) value = value.slice(4);

  let digits = value.replace(/[^0-9]/g, '');
  if (digits.startsWith('380')) digits = digits.slice(3); // вставили з кодом країни
  if (digits.startsWith('0')) digits = digits.slice(1); //   звичка «067…»
  return digits.slice(0, SUBSCRIBER_LENGTH);
}

/** «671234567» → «+380 67 123 45 67»; неповний номер групується так само: «+380 67 1». */
export function formatPhone(digits) {
  let grouped = '';
  [...digits].forEach((digit, index) => {
    if (GROUP_ENDS.includes(index)) grouped += ' ';
    grouped += digit;
  });
  return PHONE_PREFIX + grouped;
}

/** Позиція курсора в рядку маски одразу після n-ї цифри абонента. */
export function caretAfterDigit(n) {
  const spaces = GROUP_ENDS.filter((end) => end < n).length;
  return PHONE_PREFIX.length + n + spaces;
}
