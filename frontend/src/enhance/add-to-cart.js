import { submitCartForm } from '../api/cart.js';
import { announce, showError } from '../lib/feedback.js';
import { pluralItems } from '../lib/format.js';

const ADDED_MS = 2000;

/**
 * Острівець add-to-cart. Кнопки «В кошик» рендерить PHP як звичайні форми, тому React тут
 * не потрібен: перехоплюємо submit і шлемо ті самі поля форми через fetch.
 * Делегування на document: одна підписка на всі картки, і нові картки теж спрацюють.
 */
export function initAddToCart() {
  document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.matches('[data-add-to-cart]')) return;

    event.preventDefault();
    if (form.dataset.pending) return; // запит ще йде: подвійний клік не додасть товар двічі

    const button = event.submitter ?? form.querySelector('[type="submit"]');
    form.dataset.pending = 'true';
    button.setAttribute('aria-disabled', 'true');

    try {
      const cart = await submitCartForm(form);
      const name = button.dataset.productName ?? 'Товар';
      announce(`${name} додано в кошик. У кошику ${pluralItems(cart.total_qty)}.`);
      showAdded(button);
    } catch (err) {
      if (err.fallback) {
        // JSON недоступний: відправляємо ту саму форму звичайним способом.
        // submit() не запускає подію submit, тож сюди повторно не потрапимо.
        HTMLFormElement.prototype.submit.call(form);
        return;
      }
      showError(err.message);
    } finally {
      delete form.dataset.pending;
      button.removeAttribute('aria-disabled');
    }
  });
}

/** «Додано ✓» на кнопці на 2 секунди. Ширину фіксуємо, щоб картка не стрибала. */
function showAdded(button) {
  if (button.dataset.added) return;
  const original = button.innerHTML;
  button.dataset.added = 'true';
  button.style.minWidth = `${button.offsetWidth}px`;
  button.innerHTML = '<svg class="icon icon--sm" aria-hidden="true"><use href="#i-check"/></svg> Додано';

  setTimeout(() => {
    button.innerHTML = original;
    button.style.minWidth = '';
    delete button.dataset.added;
  }, ADDED_MS);
}
