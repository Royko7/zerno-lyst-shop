/**
 * Зворотний звʼязок поза React-деревом: голос для скрінрідера і тост з помилкою.
 * Обидва потрібні і острівцям, і перехоплювачу форм «В кошик», тому це звичайні функції.
 */

/**
 * Повідомлення в aria-live="polite" (#cart-status у header.php).
 * Спершу очищаємо, а текст ставимо в наступному кадрі: інакше однакове повідомлення
 * двічі поспіль («Товар додано») скрінрідер не прочитає вдруге.
 */
export function announce(message) {
  const region = document.getElementById('cart-status');
  if (!region) return;
  region.textContent = '';
  requestAnimationFrame(() => {
    region.textContent = message;
  });
}

let toastTimer;

/**
 * Помилка внизу екрана. Флеш-зона сторінки зверху, а користувач може бути посередині
 * каталогу, тому помилку показуємо там, де її видно. role="alert" — скрінрідер прочитає одразу.
 */
export function showError(message) {
  let toast = document.getElementById('toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'toast';
    toast.className = 'toast alert alert--error';
    toast.setAttribute('role', 'alert');
    document.body.append(toast);
  }

  toast.innerHTML =
    '<svg class="icon" aria-hidden="true"><use href="#i-alert"/></svg><span></span>';
  toast.querySelector('span').textContent = message;
  toast.hidden = false;

  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => {
    toast.hidden = true;
  }, 6000);
}
