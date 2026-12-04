import { caretAfterDigit, formatPhone, PHONE_PREFIX, subscriberDigits } from '../lib/phone.js';

/**
 * Маска телефону «+380 67 123 45 67» для полів [data-phone-mask].
 *
 * Не блокуємо «зайві» клавіші на keydown: вставка, автозаповнення і голосовий ввід
 * приходять повз клавіатуру. Натомість на кожен input беремо будь-яке значення,
 * витягаємо цифри абонента і перемальовуємо маску.
 * Без JS поле — звичайний type="tel" зі значенням «+380 », і все перевіряє сервер.
 */
export function initPhoneMask() {
  document.querySelectorAll('input[data-phone-mask]').forEach((input) => {
    // Значення, яке сервер повернув з помилкою (наприклад «abcdefg»), не чіпаємо:
    // інакше маска стерла б саме те, на що вказує текст помилки під полем
    if (!input.classList.contains('input--invalid')) {
      input.value = formatPhone(subscriberDigits(input.value));
    }

    input.addEventListener('input', () => {
      const caret = input.selectionStart ?? input.value.length;
      // Скільки цифр абонента стояло до курсора — туди ж і повертаємо курсор
      const digitsBefore = subscriberDigits(input.value.slice(0, caret)).length;
      const digits = subscriberDigits(input.value);

      input.value = formatPhone(digits);
      const position = caretAfterDigit(Math.min(digitsBefore, digits.length));
      input.setSelectionRange(position, position);
    });

    // Backspace на початку не стирає префікс, Delete всередині префікса теж
    input.addEventListener('keydown', (event) => {
      const { selectionStart: start, selectionEnd: end } = input;
      const collapsed = start === end;
      if (event.key === 'Backspace' && collapsed && start <= PHONE_PREFIX.length) {
        event.preventDefault();
      }
      if (event.key === 'Delete' && collapsed && start < PHONE_PREFIX.length) {
        event.preventDefault();
      }
      if (event.key === 'Home') {
        event.preventDefault();
        input.setSelectionRange(PHONE_PREFIX.length, PHONE_PREFIX.length);
      }
    });

    // Курсор не стає всередину префікса: ні кліком, ні стрілками, ні при фокусі з Tab
    const keepOutOfPrefix = () => {
      const { selectionStart: start, selectionEnd: end } = input;
      if (start === end && start < PHONE_PREFIX.length) {
        input.setSelectionRange(PHONE_PREFIX.length, PHONE_PREFIX.length);
      }
    };
    input.addEventListener('click', keepOutOfPrefix);
    input.addEventListener('keyup', keepOutOfPrefix);
    // Фокус Tab-ом браузер ставить курсор пізніше за подію focus — відкладаємо на кадр
    input.addEventListener('focus', () => requestAnimationFrame(keepOutOfPrefix));
  });
}
