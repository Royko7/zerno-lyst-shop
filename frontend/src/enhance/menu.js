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

  toggle.addEventListener('click', (event) => {
    const open = toggle.getAttribute('aria-expanded') !== 'true';
    setMenu(open);
    // На мобільному панель стоїть під кнопкою лише візуально (CSS order: 3), а в HTML <nav>
    // іде раніше за кнопку, тож Tab з кнопки перестрибнув би посилання меню.
    // Тому з клавіатури (Enter/Space дають click з detail 0) фокус іде на перший пункт.
    // Після миші чи дотику не переносимо: Chrome тоді малює кільце фокуса, і це шум.
    if (open && event.detail === 0) header.querySelector('.nav__link')?.focus();
  });

  // Esc закриває меню і повертає фокус на кнопку, щоб клавіатура не загубилась
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
      setMenu(false);
      toggle.focus();
    }
  });
}
