import { subscriberDigits } from '../lib/phone.js';
import { RULES, trimWs, validateField } from '../lib/validation.js';

const FORM_ERROR = 'Перевірте поля, позначені червоним';

/**
 * JS-валідація форм checkout і контактів (контракт, розділ 5). Без React: форми рендерить PHP
 * (partials/form-field.php), а тут ми лише керуємо тими самими класами й aria-атрибутами.
 * Сервер однаково перевіряє все сам: це миттєва підказка, а не захист.
 *
 * Коли показуємо помилку:
 *  - blur: лише якщо в полі вже щось вводили. Пройти Tab-ом порожню форму і отримати
 *    5 червоних полів, ще нічого не написавши, — це покарання, а не підказка;
 *  - input: лише в полі, яке вже червоне. Людина бачить, що виправлення зараховано,
 *    але її не сварять на першій літері email;
 *  - submit: перевіряємо все. Є помилки — форма не йде, алерт зверху, фокус на першому полі.
 */
export function initFormValidation() {
  // Після PRG сторінка відкривається згори, а повідомлення про успіх може бути нижче екрана
  // (на мобільному форма контактів стоїть під мапою). Фокус прокручує до нього і дає
  // скрінрідеру прочитати текст.
  // Прокрутку робимо після load: під час ініціалізації браузер ще дорендерює сторінку
  // і повертає її нагору (перевірено в preview: focus() одразу не прокручував).
  const autofocus = document.querySelector('[data-autofocus]');
  if (autofocus) {
    autofocus.focus({ preventScroll: true });
    // instant: плавна прокрутка (scroll-behavior: smooth у base.css) на старті сторінки
    // скасовується браузером, і scrollY лишався 0 — перевірено в preview
    const reveal = () => autofocus.scrollIntoView({ block: 'center', behavior: 'instant' });
    if (document.readyState === 'complete') reveal();
    else window.addEventListener('load', reveal, { once: true });
  }

  document.querySelectorAll('form[data-validate]').forEach((form) => {
    const formName = form.dataset.validate;
    const rules = RULES[formName];
    if (!rules) return;

    const fields = Object.keys(rules)
      .map((name) => form.elements.namedItem(name))
      .filter((field) => field instanceof HTMLInputElement || field instanceof HTMLTextAreaElement);

    // Значення, які повернув сервер після помилки (old), уже «торкані».
    // Телефон із самою маскою «+380 » — ще ні: інакше Tab крізь нього показав би помилку
    const touched = new Set(fields.filter((field) => !isBlank(field)));

    const check = (field) => {
      const error = validateField(formName, field.name, field.value);
      setFieldState(field, error);
      return error;
    };

    form.addEventListener('input', (event) => {
      const field = event.target;
      if (!fields.includes(field)) return;
      touched.add(field);
      if (field.classList.contains('input--invalid')) {
        check(field);
        syncAlert(form, fields);
      } else {
        // Зелена галочка лише для перевіреного значення; поки друкує — нейтрально
        field.classList.remove('input--valid');
      }
    });

    form.addEventListener('focusout', (event) => {
      const field = event.target;
      if (!fields.includes(field) || !touched.has(field)) return;
      check(field);
      syncAlert(form, fields);
    });

    form.addEventListener('submit', (event) => {
      // Друга відправка, поки йде перша: інакше другий POST прийде вже з порожнім кошиком
      if (form.dataset.submitting) {
        event.preventDefault();
        return;
      }

      const invalid = fields.filter((field) => check(field) !== null);
      fields.forEach((field) => touched.add(field));

      if (invalid.length > 0) {
        event.preventDefault();
        showAlert(form, FORM_ERROR);
        invalid[0].focus();
        return;
      }

      form.dataset.submitting = 'true';
      form.querySelector('[type="submit"]')?.setAttribute('aria-disabled', 'true');
    });

    // Повернення кнопкою «Назад» з bfcache: форма знову має відправлятись
    window.addEventListener('pageshow', () => {
      delete form.dataset.submitting;
      form.querySelector('[type="submit"]')?.removeAttribute('aria-disabled');
    });
  });
}

function isBlank(field) {
  if (field.matches('[data-phone-mask]')) return subscriberDigits(field.value) === '';
  return trimWs(field.value) === '';
}

/** Червона рамка + текст під полем або зелена рамка — ті самі класи, що ставить PHP. */
function setFieldState(field, error) {
  const errorId = `${field.id}-error`;
  let message = document.getElementById(errorId);

  if (error) {
    if (!message) {
      message = document.createElement('p');
      message.className = 'field__error';
      message.id = errorId;
      field.closest('.field')?.append(message);
    }
    message.textContent = error;
    field.classList.add('input--invalid');
    field.classList.remove('input--valid');
    field.setAttribute('aria-invalid', 'true');
    setDescribedBy(field, errorId, true);
    return;
  }

  message?.remove();
  field.classList.remove('input--invalid');
  field.removeAttribute('aria-invalid');
  setDescribedBy(field, errorId, false);
  // Як у PHP: зелене лише непорожнє поле (необовʼязковий коментар без тексту — нейтральний)
  field.classList.toggle('input--valid', !isBlank(field));
}

/** aria-describedby може містити й підказку (-hint), тож додаємо/прибираємо лише свій id. */
function setDescribedBy(field, id, on) {
  const ids = new Set((field.getAttribute('aria-describedby') ?? '').split(' ').filter(Boolean));
  if (on) ids.add(id);
  else ids.delete(id);
  if (ids.size > 0) field.setAttribute('aria-describedby', [...ids].join(' '));
  else field.removeAttribute('aria-describedby');
}

function showAlert(form, text) {
  const alert = form.querySelector('[data-form-alert]');
  if (!alert) return;
  const span = alert.querySelector('[data-form-alert-text]');
  // Спершу ховаємо і чистимо: однаковий текст при повторній відправці теж буде прочитано
  alert.hidden = true;
  span.textContent = '';
  requestAnimationFrame(() => {
    span.textContent = text;
    alert.hidden = false;
  });
}

/** Усі червоні поля виправлено — загальний алерт більше не потрібен. */
function syncAlert(form, fields) {
  const alert = form.querySelector('[data-form-alert]');
  if (alert && !alert.hidden && !fields.some((field) => field.classList.contains('input--invalid'))) {
    alert.hidden = true;
  }
}
