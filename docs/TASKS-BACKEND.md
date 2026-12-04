# Задачі backend

Роль: `.claude/context/roles/backend.md`. Контракт: [CONTRACT.md](CONTRACT.md). Вимоги: [../BRIEF.md](../BRIEF.md).
Процес кожної фази — скіл `explore-plan-code-commit`: план → «так» користувача → код → перевірка.

Мова — PHP 8.4 без фреймворків і Composer. Перевірка локально: `./serve.sh` + `curl`.
Після кожної фази: `find public -name '*.php' -exec php -l {} \;` без помилок, запис у
`docs/AI-LOG.md` і `ctx.py log` з `handoff` для frontend.

## B0 — Каркас і дані *(першою: розблоковує frontend)*

- [x] `includes/bootstrap.php`: `declare(strict_types=1)`, часовий пояс `Europe/Kyiv`,
      `session_start()` з `httponly`, `samesite=Lax` і `secure`, коли HTTPS,
      підключення `helpers.php`, `csrf.php` і всіх `lib/*.php`.
- [x] Режим помилок: на `localhost` — показувати все, на хостингу — `display_errors=0`, `log_errors=1`.
      Визначати за хостом, без ручного перемикання перед деплоєм.
- [x] `includes/helpers.php`: `e()`, `format_price()`, `asset()`, `not_found()`, flash-повідомлення.
- [x] `includes/csrf.php`: `csrf_token()`, `csrf_field()`, перевірка через `hash_equals`.
- [x] `data/products.php`: 8 товарів за схемою з контракту; 4 з них `popular`.
      Тексти `description` і `specs` — природною українською, без вигаданих «нагород».
- [x] `lib/products.php`: `products_all()`, `products_popular()`, `product_find()`, `products_related()`.

**Готово, коли:** `php -r` з `require bootstrap` викликає кожну функцію і отримує очікувані дані;
`handoff` для frontend: «B0 готово, функції з розділу 2 контракту доступні».

## B1 — Кошик і API

- [x] `lib/cart.php`: `cart_get()`, `cart_count()`, додати/оновити/видалити/очистити;
      обмеження кількості 1–20; невідомий `id` → помилка, а не тиха ігнорація.
- [x] `api/cart.php` точно за розділом 4 контракту: JSON для `Accept: application/json`,
      `303` + flash для звичайної форми; поле `return` — лише відносний шлях цього сайту
      (захист від open redirect).
- [x] Ціни рахуються з `data/products.php`, ніколи не з запиту.

**Готово, коли** через `curl` (з cookie-jar) пройдено: add → update → remove → clear,
невідомий id → 404, без CSRF → 403, `GET`-зведення відповідає контракту, суми правильні
на межі доставки (999 ₴ → доставка 80, 1000 ₴ → 0).

## B2 — Валідація і форми

- [x] `lib/validation.php`: чисті функції-правила (без `$_POST` всередині), щоб їх було легко тестувати.
- [x] `checkout_handle()`: правила й тексти — таблиця з розділу 5 контракту; `old` повертає
      введені значення (обрізані `trim`); успіх → номер замовлення, `last_order`, очищення
      кошика, PRG на `order-success.php`; порожній кошик → `cart.php`.
- [x] `order_last()`.
- [x] `contact_handle()`: правила з контракту, успіх — PRG + flash.
- [x] Обидві форми перевіряють CSRF.

**Готово, коли** перевірено `curl`: порожня форма → помилка на кожному обовʼязковому полі;
`067 123` і `olena@` → саме повідомлення про формат; валідні дані → `303`; повторний F5
нічого не відправляє вдруге; телефон `+38 (067) 123-45-67` вважається валідним.

## B3 — Безпека і продакшн

- [x] `.htaccess`: заборона прямого доступу до `includes/`, `lib/`, `data/`, `partials/`;
      `ErrorDocument 404 /404.php`; `Options -Indexes`.
- [x] Прямий запит до `partials/header.php` або `lib/cart.php` нічого не виконує і не показує
      (подвійний захист: `.htaccess` + перевірка константи з bootstrap).
- [x] `product.php?id=999`, `?id=abc` → `not_found()` з кодом 404.
- [x] Заголовки: `X-Content-Type-Options: nosniff`, `Referrer-Policy`.

## B4 — Smoke-тести

- [x] `tests/smoke.sh`: `curl`-сценарії з B1–B3 + усі сторінки повертають 200 і не містять
      `Warning`, `Notice`, `Fatal`. Базовий URL — аргументом скрипта.
      ⚠️ На InfinityFree `curl` не пройде anti-bot перевірку `aes.js`, тож скрипт — для локалки.
      На хостингу ті самі сценарії перевіряються в браузері.

## Поза межами backend

Розмітка, CSS, partials, React, фото — це frontend. Деплой і git — оркестратор.
