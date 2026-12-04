/**
 * Мобільне меню. Без JS навігація показана рядком під шапкою (клас no-js),
 * з JS — панель за кнопкою-бургером.
 */
export function initMenu() {
  const toggle = document.querySelector('.nav-toggle');
  const header = document.querySelector('.site-header');
  if (!toggle || !header) return;

  const setMenu = (open) => {
    header.classList.toggle('site-header--menu-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Закрити меню' : 'Відкрити меню');
  };

  toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));

  // Esc закриває меню і повертає фокус на кнопку, щоб клавіатура не загубилась
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
      setMenu(false);
      toggle.focus();
    }
  });
}
