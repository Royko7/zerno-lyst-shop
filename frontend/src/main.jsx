import { StrictMode } from 'react';
import { createRoot } from 'react-dom/client';
import { fetchCart } from './api/cart.js';
import { initAddToCart } from './enhance/add-to-cart.js';
import { initFormValidation } from './enhance/form-validation.js';
import { initMenu } from './enhance/menu.js';
import { initPhoneMask } from './enhance/phone-mask.js';
import { initSteppers } from './enhance/stepper.js';
import { CartBadgeIsland } from './islands/CartBadgeIsland.jsx';
import { CartPageIsland } from './islands/CartPageIsland.jsx';
import { CheckoutSummaryIsland } from './islands/CheckoutSummaryIsland.jsx';

/**
 * Точка входу. PHP рендерить усю сторінку і позначає живі місця атрибутом data-island,
 * а в data-props кладе початковий стан. Тут ми знаходимо їх і монтуємо компоненти.
 *
 * createRoot, а не hydrateRoot: гідратація вимагає, щоб HTML від PHP збігався з React до
 * вузла, а SSR на Node тут нема. React просто перемальовує вміст тими самими CSS-класами.
 */
const islands = {
  'cart-badge': CartBadgeIsland,
  'cart-page': CartPageIsland,
  'checkout-summary': CheckoutSummaryIsland,
};

function readProps(element) {
  try {
    return JSON.parse(element.dataset.props ?? 'null');
  } catch {
    return null;
  }
}

document.querySelectorAll('[data-island]').forEach((element) => {
  const Island = islands[element.dataset.island];
  const initialCart = readProps(element);
  // Без коректних props лишаємо серверну розмітку: вона вже робоча
  if (!Island || !initialCart) return;

  createRoot(element).render(
    <StrictMode>
      <Island initialCart={initialCart} />
    </StrictMode>,
  );
});

initAddToCart();
// Маска перед валідацією: валідатор бачить уже нормалізоване значення поля
initPhoneMask();
initFormValidation();
initMenu();
initSteppers();

// Кнопка «Назад» може відновити сторінку з bfcache разом зі старим станом React.
// Лише в цьому випадку один раз питаємо в сервера актуальний кошик.
window.addEventListener('pageshow', (event) => {
  if (event.persisted) fetchCart().catch(() => {});
});
