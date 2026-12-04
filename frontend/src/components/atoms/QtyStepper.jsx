import { Icon } from './Icon.jsx';

/**
 * Кількість у рядку кошика. Межі 1–20 з контракту (розділ 3).
 * На мінімумі «−» не блокуємо, а кажемо onChange(0): API трактує qty = 0 як видалення,
 * так само поводиться і форма без JS.
 *
 * Блокуємо через aria-disabled, а не disabled: кнопка з атрибутом disabled втрачає фокус,
 * і клавіатурний користувач після кожного натискання опинявся б на <body>.
 */
export function QtyStepper({ value, max = 20, label, disabled = false, onChange, className = '' }) {
  const atMax = value >= max;

  const step = (delta, blocked) => () => {
    if (!blocked) onChange(value + delta);
  };

  return (
    <div className={['stepper', className].filter(Boolean).join(' ')}>
      <button
        className="stepper__button"
        type="button"
        aria-label={`Зменшити кількість: ${label}`}
        aria-disabled={disabled || undefined}
        onClick={step(-1, disabled)}
      >
        <Icon name="minus" size="sm" />
      </button>
      <span className="stepper__value tabular" aria-label={`Кількість: ${value}`}>
        {value}
      </span>
      <button
        className="stepper__button"
        type="button"
        aria-label={`Збільшити кількість: ${label}`}
        aria-disabled={disabled || atMax || undefined}
        onClick={step(1, disabled || atMax)}
      >
        <Icon name="plus" size="sm" />
      </button>
    </div>
  );
}
