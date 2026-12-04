import { CartRow } from '../molecules/CartRow.jsx';

export function CartList({ items, disabled, onQtyChange, onRemove }) {
  return (
    <ul className="cart-list" role="list" aria-busy={disabled || undefined}>
      {items.map((item) => (
        <CartRow key={item.id} item={item} disabled={disabled} onQtyChange={onQtyChange} onRemove={onRemove} />
      ))}
    </ul>
  );
}
