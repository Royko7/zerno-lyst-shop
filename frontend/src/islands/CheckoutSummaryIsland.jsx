import { CheckoutSummary } from '../components/organisms/CheckoutSummary.jsx';
import { useCart } from '../lib/useCart.js';

export function CheckoutSummaryIsland({ initialCart }) {
  const cart = useCart(initialCart);
  return <CheckoutSummary cart={cart} />;
}
