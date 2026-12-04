# Дизайн — експорт зі Stitch (2026-12-04)

Оригінальний архів: `stitch_coffee_shop.zip`. Дизайн-система: [DESIGN-SYSTEM.md](DESIGN-SYSTEM.md)
(кольори, типографіка, відступи, радіуси — це джерело для CSS-токенів).

| Екран | HTML | Скриншот |
|---|---|---|
| Головна | `html/01-home.html` | `screens/01-home.png` |
| Каталог | `html/02-catalog.html` | `screens/02-catalog.png` |
| Товар | `html/03-product.html` | `screens/03-product.png` |
| Кошик / порожній | `html/04-cart.html`, `04b-cart-empty.html` | `screens/04*.png` |
| Checkout / помилки | `html/05-checkout.html`, `05b-checkout-errors.html` | `screens/05*.png` |
| Успішне замовлення | `html/06-order-success.html` | `screens/06-order-success.png` |
| Контакти / помилки / успіх | `html/07-contacts.html`, `07b-…`, `07c-…` | `screens/07*.png` |
| Мобільні: головна, меню, каталог, кошик, checkout | `html/08*-mobile.html` | `screens/08*.png` (кадр 390px на полотні 600px) |

## Що треба знати перед версткою

- **Фото зі Stitch не завантажуються**: посилання `lh3.googleusercontent.com` вимагають входу в
  Google-акаунт. На скриншотах замість фото порожні рамки. Для сайту потрібні свої фото
  (Unsplash/Pexels з вільною ліцензією), обрізані 1:1, у `public/assets/img/products/`.
- **HTML від Stitch — референс, а не код.** Він на Tailwind CDN (`cdn.tailwindcss.com`): CDN
  призначений для прототипів, а не для продакшну. Беремо з нього розмітку, кольори й відступи.
- **Нема в макетах:** мобільні версії сторінки товару, контактів і помилок checkout. Їх
  виводимо з десктопних екранів за тими самими мобільними патернами (одна колонка, кнопки на
  всю ширину).
- Текст на кнопках темний (`on-primary: #131313`) на карамельному фоні — так задумано
  в дизайн-системі. Контраст близько 4.5:1, тобто на межі AA. Не міняти на білий:
  білий текст дає близько 4.1:1, а це гірше.
