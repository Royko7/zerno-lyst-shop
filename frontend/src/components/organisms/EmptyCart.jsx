import { Button } from '../atoms/Button.jsx';

// Той самий порожній стан, що рендерить cart.php. Заголовок отримує фокус після
// видалення останнього товару: кнопка, на якій був фокус, зникла разом з рядком.
// У React 19 ref — звичайний проп, forwardRef не потрібен.
export function EmptyCart({ headingRef }) {
  return (
    <section className="empty-state" aria-labelledby="empty-title">
      <span className="empty-state__art">
        <svg aria-hidden="true">
          <use href="#i-cup" />
        </svg>
      </span>
      <h1 className="text-headline-md" id="empty-title" tabIndex={-1} ref={headingRef}>
        Ваш кошик порожній
      </h1>
      <p className="text-muted">Оберіть свіжообсмажену каву або відбірний чай у нашому каталозі.</p>
      <Button size="lg" href="catalog.php">
        До каталогу
      </Button>
    </section>
  );
}
