import { useEffect, useRef, useState } from 'react';
import { cartAction, submitNatively } from '../api/cart.js';
import { Button } from '../components/atoms/Button.jsx';
import { Icon } from '../components/atoms/Icon.jsx';
import { CartList } from '../components/organisms/CartList.jsx';
import { CartSummary } from '../components/organisms/CartSummary.jsx';
import { EmptyCart } from '../components/organisms/EmptyCart.jsx';
import { announce } from '../lib/feedback.js';
import { formatPrice } from '../lib/format.js';
import { useCart } from '../lib/useCart.js';

/**
 * Сторінка кошика: ±, видалення, суми без перезавантаження.
 * Стан кошика тут не змінюється напряму: після відповіді API приходить cart:updated,
 * і useCart оновлює всі острівці однаково (бейдж у шапці теж).
 */
export function CartPageIsland({ initialCart }) {
  const cart = useCart(initialCart);
  const [pending, setPending] = useState(false);
  const [error, setError] = useState('');

  // useState оновиться лише після рендера, а подвійний клік встигає раніше.
  // ref змінюється синхронно, тому саме він не пускає другий запит.
  const pendingRef = useRef(false);
  const titleRef = useRef(null);
  const emptyTitleRef = useRef(null);
  const focusAfterRemove = useRef(false);

  // Після видалення кнопка з фокусом зникає разом з рядком: переносимо фокус на заголовок
  useEffect(() => {
    if (!focusAfterRemove.current) return;
    focusAfterRemove.current = false;
    (emptyTitleRef.current ?? titleRef.current)?.focus();
  }, [cart]);

  async function run(action, fields, describe) {
    if (pendingRef.current) return false;
    pendingRef.current = true;
    setPending(true);
    setError('');

    try {
      const next = await cartAction(action, fields);
      announce(describe(next));
      return true;
    } catch (err) {
      if (err.fallback) {
        // JSON недоступний: та сама дія звичайною формою, сторінка перезавантажиться
        submitNatively(action, fields, 'cart.php');
      } else {
        setError(err.message);
      }
      return false;
    } finally {
      pendingRef.current = false;
      setPending(false);
    }
  }

  function totalText(next) {
    return next.items.length === 0 ? 'Кошик порожній.' : `Разом ${formatPrice(next.total)}.`;
  }

  async function handleRemove(item) {
    // Прапорець ставимо ДО запиту: cart:updated приходить ще всередині cartAction,
    // і рендер з новим кошиком може статися раніше, ніж повернеться await
    focusAfterRemove.current = true;
    const ok = await run('remove', { id: item.id }, (next) => `${item.name} видалено з кошика. ${totalText(next)}`);
    if (!ok) focusAfterRemove.current = false;
  }

  function handleQtyChange(item, qty) {
    if (qty < 1) {
      handleRemove(item);
      return;
    }
    run('update', { id: item.id, qty }, (next) => `${item.name}: ${qty} шт. ${totalText(next)}`);
  }

  if (cart.items.length === 0) {
    return <EmptyCart headingRef={emptyTitleRef} />;
  }

  return (
    <>
      <h1 className="text-headline page__title" tabIndex={-1} ref={titleRef}>
        Кошик
      </h1>

      {error && (
        <div className="alert alert--error page__alert" role="alert">
          <Icon name="alert" />
          <span>{error}</span>
        </div>
      )}

      <div className="cart-layout">
        <div className="cart-layout__main">
          <CartList items={cart.items} disabled={pending} onQtyChange={handleQtyChange} onRemove={handleRemove} />
          <a className="link-arrow cart-layout__back" href="catalog.php">
            <Icon name="arrow-left" size="sm" /> Продовжити покупки
          </a>
        </div>
        <CartSummary cart={cart} />
      </div>

      {/* На мобільному головна дія завжди під пальцем, як на екрані 08d */}
      <div className="sticky-bar">
        <Button size="lg" block href="checkout.php">
          Оформити замовлення
        </Button>
      </div>
    </>
  );
}
