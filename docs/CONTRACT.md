# Контракт між frontend і backend

Єдине джерело правди про структуру файлів, PHP-функції, API кошика і правила валідації.
Обидві сесії пишуть код **за цим файлом**. Змінити контракт може лише оркестратор (або
користувач). Сесія, якій чогось бракує, пише `handoff` в контекст, а не міняє чужий файл.

## 1. Структура і власники файлів

```
public/                      ← docroot; на хостинг заливається ВМІСТ цієї теки
├── index.php                FE  сторінки: розмітка + 2–4 рядки виклику функцій BE
├── catalog.php              FE
├── product.php              FE
├── cart.php                 FE
├── checkout.php             FE
├── order-success.php        FE
├── contacts.php             FE
├── 404.php                  FE  розмітка; код 404 ставить BE (not_found())
├── partials/                FE  head_assets, header, navigation, footer, product-card,
│                                form-field, breadcrumbs, flash
├── assets/css/              FE
├── assets/img/              FE
├── assets/js/               FE  ЗГЕНЕРОВАНО Vite з frontend/, руками не правити
├── includes/                BE  bootstrap.php, helpers.php, csrf.php
├── lib/                     BE  products.php, cart.php, validation.php, checkout.php, contact.php
├── data/products.php        BE  статичний каталог (БД заборонена ТЗ)
├── api/cart.php             BE  JSON-API кошика
└── .htaccess                BE  заборона прямого доступу до includes/lib/data/partials, 404
frontend/                    FE  джерела React + Vite (поза docroot)
tests/                       BE  smoke-тести (curl)
docs/                        оркестратор; docs/AI-LOG.md — пишуть усі
design/                      оркестратор; лише читати
```

Кожна сторінка починається так:

```php
<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
```

Шляхи в `include` завжди відносні до `__DIR__`, а не до поточної робочої теки.

## 2. PHP-функції, які надає backend

Усі доступні після `bootstrap.php`. Сигнатури фіксовані.

| Функція | Повертає | Примітка |
|---|---|---|
| `e(?string $s): string` | екранований рядок | `htmlspecialchars(…, ENT_QUOTES, 'UTF-8')`. Усе, що виводиться в HTML, — через `e()` |
| `format_price(int $uah): string` | `"1 450 ₴"` | вузький нерозривний пробіл між розрядами і перед ₴ |
| `asset(string $path): string` | `"assets/css/main.css?v=1733…"` | додає `?v=filemtime` для скидання кешу |
| `products_all(?string $category = null): array` | список товарів | `$category`: `'coffee'`, `'tea'` або `null` |
| `products_popular(int $limit = 4): array` | товари з `popular = true` | |
| `product_find(int $id): ?array` | товар або `null` | |
| `products_related(array $product, int $limit = 4): array` | інші товари, спершу тієї ж категорії | |
| `cart_get(): array` | зведення кошика (форма — розділ 3) | те саме, що віддає API |
| `cart_count(): int` | загальна кількість одиниць | для бейджа в шапці |
| `csrf_field(): string` | `<input type="hidden" name="csrf_token" …>` | у кожну `POST`-форму |
| `csrf_token(): string` | токен | для `fetch` з React |
| `checkout_handle(?array $post): array` | `['errors' => [field => msg], 'old' => [field => value]]` | див. розділ 5 |
| `order_last(): ?array` | останнє замовлення з сесії або `null` | для `order-success.php` |
| `contact_handle(?array $post): array` | `['errors' => […], 'old' => […], 'success' => bool]` | див. розділ 5 |
| `not_found(): never` | — | ставить код 404, підключає `404.php`, `exit` |
| `flash_set(string $key, string $message): void` | — | одноразове повідомлення в сесії (для PRG) |
| `flash_take(string $key): ?string` | повідомлення або `null` | читає і **видаляє**; `partials/flash.php` показує його |

Виклик на сторінці (приклад для checkout):

```php
$form = checkout_handle($_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : null);
// при валідних даних функція сама робить redirect (PRG) і exit
$errors = $form['errors'];
$old    = $form['old'];
```

### Товар

```php
[
  'id'             => 1,
  'slug'           => 'ethiopia-yirgacheffe',
  'name'           => 'Ефіопія Іргачеффе',
  'category'       => 'coffee',            // 'coffee' | 'tea'
  'category_label' => 'Кава',              // 'Кава' | 'Чай'
  'type'           => 'Зерно, світле обсмаження',
  'weight_g'       => 250,
  'price'          => 320,                 // int, гривні
  'short'          => 'Квіткові ноти, бергамот, лимонна цедра.',
  'description'    => '…абзац для сторінки товару…',
  'specs'          => ['Походження' => 'Ефіопія', 'Обсмаження' => 'світле', …],
  'image'          => 'assets/img/products/ethiopia-yirgacheffe.jpg',
  'popular'        => true,
]
```

8 товарів, назви і ціни — з [design/STITCH-PROMPTS.md](../design/STITCH-PROMPTS.md), промпт 02.

## 3. Кошик

Зберігається в `$_SESSION['cart']` як `[productId => qty]`. Кількість одного товару — від 1 до 20.
Доставка: `0`, якщо кошик порожній або `subtotal >= 1000`, інакше `80`.

Форма зведення (`cart_get()` і JSON API — однакова):

```json
{
  "items": [
    { "id": 1, "name": "Ефіопія Іргачеффе", "slug": "ethiopia-yirgacheffe",
      "image": "assets/img/products/ethiopia-yirgacheffe.jpg", "weight_g": 250,
      "price": 320, "qty": 2, "line_total": 640 }
  ],
  "total_qty": 5,
  "subtotal": 1450,
  "delivery": 0,
  "free_delivery_from": 1000,
  "total": 1450
}
```

**Ціни й назви завжди беруться з `data/products.php`**, клієнт передає лише `id` і `qty`.

## 4. API `api/cart.php`

| Запит | Дія |
|---|---|
| `GET` | повертає зведення кошика |
| `POST action=add id qty?` | додає `qty` (за замовчуванням 1) до наявної кількості |
| `POST action=update id qty` | встановлює кількість; `qty = 0` видаляє позицію |
| `POST action=remove id` | видаляє позицію |
| `POST action=clear` | очищує кошик |

- Тіло `POST` — `application/x-www-form-urlencoded` або `FormData`, з полем `csrf_token`.
- **Відповідь залежить від заголовка `Accept`:**
  - `Accept: application/json` (так шле React) → JSON:
    успіх `200 {"ok": true, "cart": {…}}`,
    помилка `{"ok": false, "error": "текст українською"}` з кодом
    `400` (невірні дані), `403` (CSRF), `404` (нема товару), `405` (метод).
  - інакше (звичайна HTML-форма без JS) → `303 See Other` на поле `return` (лише відносний
    шлях цього сайту) або на `cart.php`, з flash-повідомленням у сесії.
- Після успішного `fetch` фронтенд робить
  `window.dispatchEvent(new CustomEvent('cart:updated', { detail: cart }))`, і всі острівці
  оновлюються з `detail`.

Так кнопки «В кошик» і степпер кількості — це звичайні `<form method="post" action="api/cart.php">`,
які працюють без JS. React перехоплює `submit` і робить те саме через `fetch`.

## 5. Форми і валідація

Атрибут `novalidate` на формах: помилки показуємо свої (як у дизайні), а не бульбашки браузера.
Валідація **обовʼязково на сервері**. JS-валідація на фронті — необовʼязкова, і якщо є, то
з тими самими правилами й текстами, що в таблицях нижче.

Після успішного `POST` — завжди redirect (PRG), щоб F5 не відправив форму вдруге.

### Checkout (`checkout.php`), поля: `name`, `phone`, `email`, `address`, `comment`

| Поле | Правило | Повідомлення |
|---|---|---|
| `name` | обовʼязкове | «Вкажіть імʼя та прізвище» |
| | ≥ 2 слова з літер (апостроф і дефіс дозволені), до 100 символів | «Вкажіть імʼя та прізвище через пробіл» |
| `phone` | обовʼязкове | «Вкажіть номер телефону» |
| | після видалення пробілів, дужок, дефісів: `^(\+?38)?0\d{9}$` | «Невірний формат телефону. Приклад: +380 67 123 45 67» |
| `email` | обовʼязкове | «Вкажіть email» |
| | `filter_var(FILTER_VALIDATE_EMAIL)` | «Невірний формат email» |
| `address` | обовʼязкове | «Вкажіть адресу доставки» |
| | ≥ 5 символів | «Адреса занадто коротка» |
| `comment` | необовʼязкове, ≤ 500 символів | «Коментар — до 500 символів» |

- Загальний алерт над формою, якщо є помилки: «Перевірте поля, позначені червоним».
- Порожній кошик → redirect на `cart.php`.
- Успіх: номер замовлення (наприклад `1000 + random`), замовлення кладеться в
  `$_SESSION['last_order']`, кошик очищується, redirect на `order-success.php`.
- `order-success.php` без `order_last()` → redirect на `catalog.php`.
- Оплати нема: «Оплата при отриманні».

### Контакти (`contacts.php`), поля: `name`, `email`, `message`

| Поле | Правило | Повідомлення |
|---|---|---|
| `name` | обовʼязкове, 2–60 символів | «Вкажіть імʼя» |
| `email` | обовʼязкове / формат | «Вкажіть email» / «Невірний формат email» |
| `message` | обовʼязкове | «Напишіть повідомлення» |
| | 10–1000 символів | «Повідомлення занадто коротке (мінімум 10 символів)» / «Повідомлення — до 1000 символів» |

Успіх: redirect на `contacts.php`, flash →
`success = true` → «Дякуємо! Ваше повідомлення надіслано. Ми відповімо протягом доби.»
Реальна відправка пошти не потрібна (ТЗ).

## 6. React-острівці

Точка монтування рендериться PHP:

```php
<div data-island="cart-page" data-props="<?= e(json_encode(cart_get(), JSON_UNESCAPED_UNICODE)) ?>">
  <!-- серверний fallback: та сама таблиця кошика, працює без JS -->
</div>
```

Острівці: `cart-badge` (шапка), `cart-page`, `checkout-summary`, `add-to-cart` (перехоплення
форм «В кошик»). Один бандл `assets/js/app.js` знаходить усі `[data-island]` і монтує
потрібний компонент.
