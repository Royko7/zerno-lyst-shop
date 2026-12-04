import { Price } from '../atoms/Price.jsx';
import { SummaryLine } from '../molecules/SummaryLine.jsx';
import { DeliveryLine } from './DeliveryLine.jsx';

// Вміст <aside> на checkout: сам aside рендерить PHP, React малює лише його нутрощі.
export function CheckoutSummary({ cart }) {
  return (
    <>
      <h2 className="text-headline-md summary__title" id="summary-title">
        Ваше замовлення
      </h2>
      {cart.items.length === 0 ? (
        <p className="text-muted">
          Кошик порожній. <a className="link" href="cart.php">Повернутися до кошика</a>
        </p>
      ) : (
        <>
          <ul className="summary__items" role="list">
            {cart.items.map((item) => (
              <li className="summary__item" key={item.id}>
                <span>
                  {item.name} × {item.qty}
                </span>
                <Price value={item.line_total} />
              </li>
            ))}
          </ul>
          <dl className="summary__lines summary__lines--muted">
            <SummaryLine label="Товарів:">{cart.total_qty}&nbsp;шт.</SummaryLine>
            <DeliveryLine delivery={cart.delivery} />
          </dl>
          <p className="summary__total">
            <span>Разом:</span> <Price as="strong" className="summary__amount" value={cart.total} />
          </p>
        </>
      )}
    </>
  );
}
