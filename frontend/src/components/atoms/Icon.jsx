// Іконка з SVG-спрайту, який PHP уже вставив у сторінку (partials/icons.php).
// Окремого набору іконок у бандлі нема: одне джерело для PHP і React.
export function Icon({ name, size, className = '' }) {
  const classes = ['icon', size && `icon--${size}`, className].filter(Boolean).join(' ');
  return (
    <svg className={classes} aria-hidden="true">
      <use href={`#i-${name}`} />
    </svg>
  );
}
