# Промпти для Google Stitch — «Зерно & Лист»

Як користуватись:

1. stitch.withgoogle.com → режим **Web** (не App).
2. Промпти вставляй **по одному** в тому ж проєкті. Перший задає дизайн-систему, решта на неї
   посилаються. Якщо вставити все одним повідомленням, Stitch плутає екрани і губить стиль.
3. Після кожного екрана перевір, що шапка і футер такі самі, як на головній. Якщо ні — напиши
   правку: `Use exactly the same header and footer as the Home screen.`
4. Правки роби дрібними повідомленнями, по одній зміні за раз.
5. **Експорт для frontend-сесії:** кожен екран → `Export → Code` і скриншот:
   - `design/screens/<NN>-<name>.png` (desktop) і `<NN>-<name>-mobile.png`;
   - `design/html/<NN>-<name>.html` (HTML від Stitch — лише як референс, не як готовий код).

Промпти англійською, бо Stitch так точніше їх виконує. Текст інтерфейсу — українською.

---

## 01 — Дизайн-система + Головна (desktop)

```text
Design a responsive e-commerce website (desktop, 1440px wide) for a small specialty coffee and tea shop called "Зерно & Лист". All interface text must be in Ukrainian. Prices in UAH, format "320 ₴".

VISUAL STYLE
Warm, modern, minimal, editorial feel, like an independent specialty roastery. Generous whitespace, 12–16px rounded corners, soft subtle shadows, no heavy gradients, no carousels, no complex animations. Layout must be simple flexbox/grid so it can be hand-coded in plain HTML/CSS.
Colors: page background cream #F7F1E8, cards and surfaces white #FFFFFF, main text espresso brown #2B1D14, muted text #7A6A5D, primary accent caramel #B8692E (primary buttons, links, active states), secondary tea green #5C7A4A (tea badges, success messages), error red #C0392B, borders #E6DCCF.
Typography: "Playfair Display" for headings, "Inter" for body and UI (both support Cyrillic).
Photography: realistic product photos — coffee bags, roasted beans, loose-leaf tea, cups — on neutral light backgrounds, consistent lighting.

GLOBAL COMPONENTS (must be identical on every page)
Header (sticky, white): logo "Зерно & Лист" with a small coffee-bean/leaf icon on the left; navigation in the center: Головна, Каталог, Контакти (active item underlined in caramel); on the right a cart icon with a round caramel badge showing item count (e.g. "3").
Footer (dark espresso #2B1D14 background, cream text): logo and one-line description; column "Навігація" (Головна, Каталог, Кошик, Контакти); column "Контакти" (вул. Хрещатик, 1, Київ; +380 67 123 45 67; hello@zerno-lyst.ua); column "Графік" (Пн–Пт 9:00–20:00, Сб–Нд 10:00–18:00); bottom row "© 2026 Зерно & Лист".

PRODUCT CARD (reusable component)
White card, square 1:1 product photo on top, small category badge over the photo ("Кава" in caramel or "Чай" in green), product name, short description limited to 2 lines, weight "250 г" in muted text, price in bold, and two buttons in a row: "Детальніше" (outline) and "В кошик" (filled caramel, with cart icon).

HOME PAGE SECTIONS
1. Hero banner: large heading "Зерно & Лист", subheading "Свіжообсмажена кава та чай з усього світу", primary button "До каталогу", large warm photo of coffee beans and a tea cup on the right.
2. Benefits strip, 4 items with simple line icons: "Обсмажуємо щотижня", "Доставка по Україні 1–3 дні", "Безкоштовно від 1000 ₴", "Чесне походження".
3. "Популярні товари" section: heading, link "Весь каталог →", 4 product cards in one row: Ефіопія Іргачеффе (кава, 320 ₴), Колумбія Супремо (кава, 290 ₴), Сенча Японія (чай, 260 ₴), Ерл Грей (чай, 210 ₴).
4. Two large category tiles side by side: "Кава" and "Чай", each with photo, short text and link "Дивитись".
5. "Про нас" block: photo left, short text about the roastery on the right.
6. Footer.
```

## 02 — Каталог

```text
Using the same design system, header and footer, create the "Каталог" page.
Page title "Каталог", small breadcrumb "Головна / Каталог".
Filter tabs under the title: "Усі", "Кава", "Чай" (pill buttons, active one filled caramel). Product count on the right: "8 товарів".
Grid of 8 product cards, 4 per row, using the exact same product card component as on Home:
1. Ефіопія Іргачеффе — кава, 250 г, 320 ₴ — "Квіткові ноти, бергамот, лимонна цедра."
2. Колумбія Супремо — кава, 250 г, 290 ₴ — "Карамель, горіх, мʼяка кислотність."
3. Бразилія Сантос — кава, 250 г, 260 ₴ — "Шоколад, арахіс, щільне тіло."
4. Еспресо-суміш «Ранок» — кава, 500 г, 450 ₴ — "Для еспресо і капучино, какао і карамель."
5. Сенча Японія — зелений чай, 100 г, 260 ₴ — "Свіжа трава, морська свіжість."
6. Ерл Грей — чорний чай, 100 г, 210 ₴ — "Цейлон з олією бергамоту."
7. Да Хун Пао — улун, 100 г, 380 ₴ — "Печені фрукти, мінеральний післясмак."
8. Масала чай — чорний чай зі спеціями, 100 г, 230 ₴ — "Кардамон, кориця, імбир."
```

## 03 — Сторінка товару (опційна в ТЗ, але варто)

```text
Using the same design system, header and footer, create a product detail page for "Ефіопія Іргачеффе".
Breadcrumb "Головна / Каталог / Ефіопія Іргачеффе".
Two columns: left — large square product photo; right — category badge "Кава", product name, price "320 ₴", weight "250 г", description paragraph, a small characteristics table (Походження: Ефіопія; Обсмаження: світле; Обробка: мита; Смакові ноти: квіти, бергамот, лимон), quantity stepper (− 1 +) and a large primary button "Додати в кошик".
Below: section "Вам також сподобається" with 4 product cards.
```

## 04 — Кошик (заповнений + порожній)

```text
Using the same design system, header and footer, create the "Кошик" page.
Left column (wide): list of 3 cart rows. Each row: small square product photo, name with weight, unit price, quantity stepper (− 2 +), line total in bold, and a trash icon button to remove the item. Rows separated by thin borders.
Below the list: link "← Продовжити покупки".
Right column (narrow sticky card) "Ваше замовлення": "Товарів: 5 шт.", "Сума: 1 450 ₴", "Доставка: безкоштовно" (green), divider, "Разом: 1 450 ₴" large and bold, full-width primary button "Оформити замовлення".
Also create a second variant of the same page: empty cart state — centered illustration of an empty cup, text "Ваш кошик порожній", button "До каталогу".
```

## 05 — Checkout (звичайний стан + стан з помилками)

```text
Using the same design system, header and footer, create the "Оформлення замовлення" page.
Left column: form "Контактні дані та доставка" with labeled fields (labels above inputs, required fields marked with *): "Імʼя та прізвище *", "Телефон *" (placeholder "+380 67 123 45 67"), "Email *" (placeholder "name@example.com"), "Адреса доставки *" (placeholder "Місто, відділення Нової пошти або адреса"), "Коментар до замовлення" (textarea, optional). Note: "Оплата при отриманні". Full-width primary button "Підтвердити замовлення".
Right column: card "Ваше замовлення" with compact list of items (name × qty — price), total quantity and total sum "Разом: 1 450 ₴".
Also create a second variant of the same page showing validation errors: a red alert at the top of the form "Перевірте поля, позначені червоним"; the name field empty with red border and message "Вкажіть імʼя та прізвище"; phone with red border and message "Невірний формат телефону. Приклад: +380 67 123 45 67"; email with red border and message "Невірний формат email"; address field valid with green border.
```

## 06 — Успішне замовлення

```text
Using the same design system, header and footer, create the order confirmation page.
Centered card: large green check icon, heading "Дякуємо за замовлення!", text "Замовлення № 1024 прийнято. Ми зателефонуємо вам протягом 30 хвилин для підтвердження.", short summary list (items, total "1 450 ₴", delivery address), button "Повернутися до каталогу".
```

## 07 — Контакти (форма + стани помилки й успіху)

```text
Using the same design system, header and footer, create the "Контакти" page.
Left column: contact info cards with icons — адреса "вул. Хрещатик, 1, Київ", телефон "+380 67 123 45 67", email "hello@zerno-lyst.ua", графік роботи; below them a simple static map placeholder image.
Right column: card "Напишіть нам" with fields "Імʼя *", "Email *", "Повідомлення *" (textarea) and primary button "Надіслати".
Also create two more variants of the right column: (a) error state — "Email" field with red border and message "Невірний формат email", "Повідомлення" empty with message "Напишіть повідомлення"; (b) success state — green alert "Дякуємо! Ваше повідомлення надіслано. Ми відповімо протягом доби." and the form cleared.
```

## 08 — Мобільні версії

```text
Create mobile versions (390px wide) of the Home, Каталог, Кошик and Оформлення замовлення screens using the same design system.
Header on mobile: logo left, cart icon with badge and a burger menu icon right; also show the opened burger menu as a full-width dropdown with Головна, Каталог, Контакти.
Product grid: 2 cards per row on mobile, buttons stacked vertically inside the card.
Cart: each row stacked (photo + name on top, stepper and line total below), summary card moves below the list, "Оформити замовлення" button sticky at the bottom of the screen.
Checkout: single column, order summary collapsed at the top as "Ваше замовлення · 1 450 ₴ ▾".
Footer columns stacked vertically.
```

---

## Перевірка перед експортом

- [ ] Шапка і футер однакові на всіх екранах (це майбутні `partials/header.php` і `partials/footer.php`).
- [ ] Картка товару однакова на Головній, у Каталозі й у «Вам також сподобається».
- [ ] Є стани: порожній кошик, помилки checkout, успіх замовлення, помилка й успіх контактної форми.
- [ ] Мобільні: Головна, Каталог, Кошик, Checkout, відкрите бургер-меню.
- [ ] Шрифти з кирилицею (Playfair Display, Inter). Якщо Stitch підставив інший шрифт — перевір кирилицю.
- [ ] Фото від Stitch — тимчасові. Для сайту потрібні свої (Unsplash/Pexels з вільною ліцензією), однаково обрізані 1:1.
