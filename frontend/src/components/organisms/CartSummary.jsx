import { Button } from '../atoms/Button.jsx';
import { Price } from '../atoms/Price.jsx';
import { SummaryLine } from '../molecules/SummaryLine.jsx';
import { formatPrice } from '../../lib/format.js';
import { DeliveryLine } from './DeliveryLine.jsx';

export function CartSummary({ cart }) {
  const untilFree = cart.free_delivery_from - cart.subtotal;

  return (
    <aside className="summary" aria-labelledby="summary-title">
      <h2 className="text-headline-md summary__title" id="summary-title">
        Ваше замовлення
      </h2>
      <dl className="summary__lines">
        <SummaryLine label="Товарів:">{cart.total_qty}&nbsp;шт.</SummaryLine>
        <SummaryLine label="Сума:">{formatPrice(cart.subtotal)}</SummaryLine>
        <DeliveryLine delivery={cart.delivery} />
      </dl>
      {cart.delivery > 0 && (
        <p className="summary__hint text-body-sm text-muted">До безкоштовної доставки ще {formatPrice(untilFree)}</p>
      )}
      <p className="summary__total">
        <span>Разом:</span> <Price as="strong" className="summary__amount" value={cart.total} />
      </p>
      <Button size="lg" block className="summary__cta" href="checkout.php">
        Оформити замовлення
      </Button>
    </aside>
  );
}
