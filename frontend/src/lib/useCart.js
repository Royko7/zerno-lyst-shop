import { useEffect, useState } from 'react';
import { CART_EVENT } from '../api/cart.js';

/**
 * Стан кошика для острівця.
 * Початкове значення — з data-props, яке відрендерив PHP, тож при завантаженні запиту нема.
 * Далі стан оновлюється лише з події cart:updated: хто б не змінив кошик (картка товару,
 * сторінка кошика), усі острівці на сторінці отримують те саме зведення.
 */
export function useCart(initialCart) {
  const [cart, setCart] = useState(initialCart);

  useEffect(() => {
    const onUpdate = (event) => setCart(event.detail);
    window.addEventListener(CART_EVENT, onUpdate);
    return () => window.removeEventListener(CART_EVENT, onUpdate);
  }, []);

  return cart;
}
