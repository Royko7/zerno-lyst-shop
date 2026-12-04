// Кнопка з тими самими BEM-класами, що в atoms.css. `href` перетворює її на посилання.
export function Button({ variant = 'primary', size, block = false, href, className = '', children, ...rest }) {
  const classes = [
    'button',
    variant && `button--${variant}`,
    size && `button--${size}`,
    block && 'button--block',
    className,
  ]
    .filter(Boolean)
    .join(' ');

  if (href) {
    return (
      <a className={classes} href={href} {...rest}>
        {children}
      </a>
    );
  }

  return (
    <button className={classes} type="button" {...rest}>
      {children}
    </button>
  );
}
