import { Icon } from '../atoms/Icon.jsx';

// Кнопка кошика в шапці. aria-label несе число для скрінрідера, бо сам бейдж aria-hidden.
export function CartBadge({ count }) {
  return (
    <a className="button button--icon" href="cart.php" aria-label={`Кошик, товарів: ${count}`}>
      <Icon name="bag" size="lg" />
      <span className="badge badge--count" aria-hidden="true" hidden={count === 0}>
        {count}
      </span>
    </a>
  );
}
