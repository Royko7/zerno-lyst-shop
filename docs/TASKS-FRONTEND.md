# Задачі frontend

Роль: `.claude/context/roles/frontend.md`. Контракт: [CONTRACT.md](CONTRACT.md). Вимоги: [../BRIEF.md](../BRIEF.md).
Дизайн: [../design/README.md](../design/README.md), токени — [../design/DESIGN-SYSTEM.md](../design/DESIGN-SYSTEM.md).
Процес кожної фази — скіл `explore-plan-code-commit`: план → «так» користувача → код → перевірка.

Перевірка UI — тільки в preview (`php-store` з `.claude/launch.json`), а не на око:
ширини 390, 768, 1440 (`resize_window`), порівняння зі скриншотом з `design/screens/`.
Після кожної фази — запис у `docs/AI-LOG.md` і `ctx.py log`.

## Рішення, вже прийняті

- **CSS — чистий CSS3 з BEM і CSS custom properties**, без Tailwind. Причини: ТЗ каже «CSS3»;
  HTML від Stitch на Tailwind CDN, який не для продакшну; токени з `DESIGN-SYSTEM.md`
  переносяться в `:root` один в один. HTML Stitch — референс розмітки, а не код для копіювання.
- **Іконки — inline SVG** (кошик, бургер, смітник, ±, переваги), а не шрифт Material Symbols
  (≈ 300 КБ заради 10 іконок).
- **Шрифти** — Google Fonts (Playfair Display 600/700, Inter 400/500/600) з `display=swap`.
- React лише в острівцях (розділ 6 контракту). Сторінки повністю працюють без JS.

## F0 — Фундамент *(можна починати одразу)*

- [x] `public/assets/css/`: `tokens.css` (кольори, типографіка, відступи, радіуси, тіні з
      `DESIGN-SYSTEM.md`), `base.css` (reset, типографіка, `.container` 1280px), далі
      компоненти за Atomic Design: `atoms/`, `molecules/`, `organisms/` — або один `main.css`
      з такими розділами. Підключення в одному місці (`head_assets.php`).
- [x] Брейкпоінти: mobile-first, `768px` і `1024px`.
- [x] `prefers-reduced-motion`, видимий `:focus-visible` на всіх інтерактивних елементах.

## F1 — Partials і сторінки *(після B0)*

- [x] `partials/head_assets.php`, `header.php` (лого, навігація, бейдж кошика з `cart_count()`),
      `navigation.php` (desktop + мобільне бургер-меню, активний пункт за поточною сторінкою),
      `footer.php`, `product-card.php`, `form-field.php` (label, input, текст помилки,
      `aria-invalid`, `aria-describedby`), `breadcrumbs.php`, `flash.php`.
- [x] Сторінки з розділу 1 контракту; верх кожної — `bootstrap.php`.
      Замінити тимчасову заглушку `public/index.php`. *(крім `order-success.php` — у F4, йому потрібна `order_last()` з B2)*
- [x] Каталог: фільтр «Усі / Кава / Чай» — посилання `catalog.php?category=tea`, працює без JS.
- [x] Порожній кошик і `order-success.php` — за екранами `04b` і `06`. *(success зроблено у F4)*
- [x] `404.php` в стилі сайту.
- [x] Жодного дублювання шапки, футера і картки: кожна є в одному файлі.

**Готово, коли** всі сторінки з таблиці BRIEF відкриваються без JS і без PHP-warning,
шапка/футер однакові, вигляд відповідає `design/screens/` на 1440 і 390.

## F2 — Фото *(паралельно з F1)*

- [x] Підібрати фото з вільною ліцензією (Unsplash/Pexels): 8 товарів, hero, 2 плитки
      категорій, «Про нас». Одна стилістика: світлий нейтральний фон, теплий тон.
- [x] **Перед завантаженням** показати користувачу список посилань і отримати «так».
- [x] Обробка: товари 800×800 (1:1), інші за макетом; JPG або WebP до ~150 КБ;
      `public/assets/img/…`, імена = `slug` товару.
- [x] `docs/CREDITS.md`: автор і посилання на кожне фото.
- [x] `alt` — змістовний опис українською; `loading="lazy"` для всього нижче першого екрана;
      `width`/`height` в `<img>`, щоб не стрибав layout.

## F3 — React-острівці *(після B1)*

- [x] `frontend/`: Vite + React, `build.outDir = ../public/assets/js`, фіксоване імʼя `app.js`
      (кеш скидає `asset()` через `?v=filemtime`), `emptyOutDir` лише для цієї теки.
- [x] Atomic Design у `frontend/src/components/`: `atoms/` (Button, Price, QtyStepper, Icon),
      `molecules/` (CartRow, SummaryLine), `organisms/` (CartList, CartSummary, CartBadge).
- [x] `src/api/cart.js`: одна функція-запит з `Accept: application/json`, `csrf_token`,
      обробкою `ok: false` і мережевих помилок; після успіху — подія `cart:updated`.
- [x] Острівці: `cart-badge`, `cart-page`, `checkout-summary`, `add-to-cart`.
      Початковий стан — з `data-props`, без зайвого запиту при завантаженні.
- [x] Поки запит виконується — кнопки `disabled`, без подвійних кліків; помилка API — видиме
      повідомлення, стан не ламається.
- [x] Оновлення кошика оголошується скрінрідеру (`aria-live="polite"`).
- [x] `npm run build` збирає без warning; зібраний `app.js` лежить у `public/assets/js/`.

**Готово, коли** додавання з каталогу оновлює бейдж без перезавантаження, на сторінці кошика
±, видалення і суми працюють без reload і переживають F5, а з вимкненим JS усе те саме
працює через звичайні форми.

## F4 — Стани форм *(після B2)*

- [x] Checkout і контакти: помилки під полями, загальний алерт, валідне поле з зеленою рамкою —
      як `05b`, `07b`; успіх — як `06`, `07c`. Введені значення не губляться після помилки (`old`).
- [x] ~~Необовʼязково~~ Обовʼязково (контракт §5, рішення оркестратора): JS-валідація на
      `blur`/`input`/`submit` з тими самими правилами й текстами з розділу 5 контракту.
      Звірка з `tests/validation-cases.json`: `cd frontend && npm test`.

## F5 — Фінальна перевірка

- [x] Усі екрани на 390 / 768 / 1440: нічого не вилазить, нема горизонтального скролу.
  Перевірено також 360 і стани після дій: помилки форм, успіх контактів і замовлення, порожній кошик.
- [x] Клавіатура: усе досяжне Tab, бургер-меню закривається Esc.
  З клавіатури відкрите меню переводить фокус на перший пункт (див. `enhance/menu.js`).
- [x] Консоль браузера без помилок на кожній сторінці (крім очікуваного 404 документа).
- [x] Прибрано `public/styleguide.php`.
- [x] Пункти аудиту ТЗ: `alt` з назвою товару, `eager` для першого ряду каталогу,
  «Додати в кошик» в `aria-label` (видимий текст «В кошик» — довший не влазить на 1280+).

## Поза межами frontend

`includes/`, `lib/`, `data/`, `api/`, `.htaccess` — це backend, навіть якщо фікс на один рядок:
пиши `handoff`. Деплой і git — оркестратор.
