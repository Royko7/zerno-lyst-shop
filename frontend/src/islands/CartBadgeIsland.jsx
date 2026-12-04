import { CartBadge } from '../components/organisms/CartBadge.jsx';
import { useCart } from '../lib/useCart.js';

export function CartBadgeIsland({ initialCart }) {
  const cart = useCart(initialCart);
  return <CartBadge count={cart.total_qty} />;
}
