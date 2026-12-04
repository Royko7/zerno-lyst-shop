import { Button } from '../atoms/Button.jsx';
import { Icon } from '../atoms/Icon.jsx';
import { Price } from '../atoms/Price.jsx';
import { QtyStepper } from '../atoms/QtyStepper.jsx';
import { formatPrice } from '../../lib/format.js';

export function CartRow({ item, disabled, onQtyChange, onRemove }) {
  return (
    <li className="cart-row">
      <img className="cart-row__image" src={item.image} alt="" width="80" height="80" loading="lazy" decoding="async" />
      <div className="cart-row__info">
        <h2 className="cart-row__name">
          <a href={`product.php?id=${item.id}`}>{item.name}</a>
        </h2>
        <p className="cart-row__meta text-body-sm text-muted tabular">
          {item.weight_g}&nbsp;г · {formatPrice(item.price)} / шт.
        </p>
      </div>

      <QtyStepper
        className="cart-row__stepper"
        value={item.qty}
        label={item.name}
        disabled={disabled}
        onChange={(qty) => onQtyChange(item, qty)}
      />

      <Price as="p" className="cart-row__total" value={item.line_total} />

      <div className="cart-row__remove">
        <Button
          variant="ghost"
          className="button--square"
          aria-label={`Видалити ${item.name} з кошика`}
          aria-disabled={disabled || undefined}
          onClick={() => !disabled && onRemove(item)}
        >
          <Icon name="trash" />
        </Button>
      </div>
    </li>
  );
}
