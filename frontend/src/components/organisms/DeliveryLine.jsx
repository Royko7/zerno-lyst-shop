import { formatPrice } from '../../lib/format.js';
import { SummaryLine } from '../molecules/SummaryLine.jsx';

// Доставка: «безкоштовно» або сума. Спільне для кошика і checkout.
export function DeliveryLine({ delivery }) {
  return delivery === 0 ? (
    <SummaryLine label="Доставка:" valueClassName="summary__free">
      безкоштовно
    </SummaryLine>
  ) : (
    <SummaryLine label="Доставка:">{formatPrice(delivery)}</SummaryLine>
  );
}
