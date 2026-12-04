// Та сама логіка, що format_price() у PHP (includes/helpers.php):
// тисячі й знак гривні відокремлює вузький нерозривний пробіл U+202F.
// Інакше після першого ± React показав би ціну не так, як її намалював PHP.
const NNBSP = ' ';

export function formatPrice(uah) {
  const digits = String(Math.trunc(uah)).replace(/\B(?=(\d{3})+(?!\d))/g, NNBSP);
  return `${digits}${NNBSP}₴`;
}

/** «1 товар», «3 товари», «5 товарів» — для повідомлень скрінрідеру. */
export function pluralItems(count) {
  const mod10 = count % 10;
  const mod100 = count % 100;
  if (mod10 === 1 && mod100 !== 11) return `${count} товар`;
  if (mod10 >= 2 && mod10 <= 4 && (mod100 < 12 || mod100 > 14)) return `${count} товари`;
  return `${count} товарів`;
}
