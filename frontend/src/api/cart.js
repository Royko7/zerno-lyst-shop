/**
 * Єдина точка звʼязку з api/cart.php (контракт, розділ 4).
 *
 * Кожен успішний запит розсилає подію `cart:updated` з новим зведенням кошика.
 * Острівці не передають стан один одному напряму: кожен слухає цю подію.
 */

const ENDPOINT = 'api/cart.php';
const RETURN_DEFAULT = 'cart.php';

export const CART_EVENT = 'cart:updated';

/**
 * Помилка запиту.
 * `fallback: true` означає, що JSON-шлях недоступний (нема мережі, anti-bot хостингу віддав
 * HTML замість JSON). Тоді варто повторити дію звичайною формою, а не показувати помилку.
 */
export class CartError extends Error {
  constructor(message, { status = 0, fallback = false } = {}) {
    super(message);
    this.name = 'CartError';
    this.status = status;
    this.fallback = fallback;
  }
}

function csrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
}

export function broadcastCart(cart) {
  window.dispatchEvent(new CustomEvent(CART_EVENT, { detail: cart }));
}

async function readJson(response) {
  const type = response.headers.get('Content-Type') ?? '';
  if (!type.includes('application/json')) {
    throw new CartError('Сервер відповів не JSON', { status: response.status, fallback: true });
  }
  try {
    return await response.json();
  } catch {
    throw new CartError('Пошкоджена відповідь сервера', { status: response.status, fallback: true });
  }
}

async function send(init) {
  let response;
  try {
    response = await fetch(ENDPOINT, {
      ...init,
      credentials: 'same-origin',
      headers: { Accept: 'application/json' },
    });
  } catch {
    throw new CartError('Немає звʼязку з сервером', { fallback: true });
  }

  const data = await readJson(response);
  if (data.ok !== true) {
    throw new CartError(data.error ?? 'Не вдалося оновити кошик', { status: response.status });
  }

  broadcastCart(data.cart);
  return data.cart;
}

/** Поточне зведення кошика (лише коли сторінку відновлено з bfcache). */
export function fetchCart() {
  return send({ method: 'GET' });
}

/**
 * Дія з кошиком: add / update / remove / clear.
 * Ціни сервер бере зі свого каталогу, тож шлемо лише `id` і `qty`.
 */
export function cartAction(action, fields = {}) {
  return send({ method: 'POST', body: toBody(action, fields) });
}

/** Те саме, але поля беремо з наявної HTML-форми (картка товару, сторінка товару). */
export function submitCartForm(form) {
  const body = new URLSearchParams(new FormData(form));
  body.set('csrf_token', body.get('csrf_token') || csrfToken());
  return send({ method: 'POST', body });
}

function toBody(action, fields) {
  const body = new URLSearchParams({ action, csrf_token: csrfToken() });
  for (const [name, value] of Object.entries(fields)) {
    body.set(name, String(value));
  }
  return body;
}

/**
 * Запасний шлях: та сама дія звичайним POST з перезавантаженням сторінки.
 * API без `Accept: application/json` відповідає 303 на `return` і кладе flash-повідомлення,
 * тож користувач отримає результат, навіть якщо fetch не спрацював.
 */
export function submitNatively(action, fields = {}, returnTo = RETURN_DEFAULT) {
  const form = document.createElement('form');
  form.method = 'post';
  form.action = ENDPOINT;
  form.hidden = true;

  const body = toBody(action, { return: returnTo, ...fields });
  for (const [name, value] of body) {
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = name;
    input.value = value;
    form.append(input);
  }

  document.body.append(form);
  // submit() не запускає подію submit, тож наш перехоплювач її не зловить повторно
  form.submit();
}
