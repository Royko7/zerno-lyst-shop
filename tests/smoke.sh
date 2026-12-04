#!/usr/bin/env bash
# Smoke-тести магазину через curl: сторінки, API кошика, форми, безпека.
#
#   tests/smoke.sh http://localhost:8040
#
# ⚠️ На InfinityFree curl не пройде anti-bot перевірку aes.js — скрипт для локалки.
#    На хостингу ті самі сценарії перевіряються в браузері.
# Працює з bash 3.2 (macOS) і з будь-яким Apache чи `php -S`.
# Код виходу: 0 — усе пройшло, 1 — є провали.

set -u

BASE="${1:-}"
if [ -z "$BASE" ]; then
    echo "Використання: $0 <BASE_URL>   напр. $0 http://localhost:8040" >&2
    exit 2
fi
BASE="${BASE%/}"
API="$BASE/api/cart.php"

TMP="$(mktemp -d)"
JAR="$TMP/jar"
trap 'rm -rf "$TMP"' EXIT

PASS=0
FAIL=0

# --- маленький «фреймворк» ---------------------------------------------------

ok()   { PASS=$((PASS + 1)); printf '  \033[32mPASS\033[0m %s\n' "$1"; }
bad()  { FAIL=$((FAIL + 1)); printf '  \033[31mFAIL\033[0m %s\n' "$1"; [ -n "${2:-}" ] && printf '       %s\n' "$2"; }
section() { printf '\n\033[1m%s\033[0m\n' "$1"; }

# has <назва> <текст> <підрядок>
# Коротко про те, що прийшло: для HTML — <title> сторінки, інакше перші 200 символів.
brief() {
    local title
    title="$(printf '%s' "$1" | grep -o '<title>[^<]*</title>' | head -1)"
    if [ -n "$title" ]; then printf 'сторінка %s' "$title"; else printf '%s' "${1:0:200}"; fi
}
has() { case "$2" in *"$3"*) ok "$1" ;; *) bad "$1" "очікували «$3», отримали: $(brief "$2")" ;; esac; }
# hasnt <назва> <текст> <підрядок>
hasnt() { case "$2" in *"$3"*) bad "$1" "не мало бути «$3»" ;; *) ok "$1" ;; esac; }
# eq <назва> <отримано> <очікувано>
eq() { if [ "$2" = "$3" ]; then ok "$1"; else bad "$1" "очікували $3, отримали $2"; fi; }

# Сирий curl з cookie-jar сесії.
c() { curl -s -c "$JAR" -b "$JAR" "$@"; }
# HTTP-код.
code() { c -o /dev/null -w '%{http_code}' "$@"; }
# Код + Location одним рядком: "303 ../cart.php".
status_loc() { c -o /dev/null -w '%{http_code} %{redirect_url}' "$@" | sed "s#$BASE/##"; }
# JSON-запит до API (як React).
api() { c -H 'Accept: application/json' -w ' HTTP%{http_code}' "$API" --data-urlencode "csrf_token=$TOKEN" "$@"; }

# Сторінка без PHP-помилок у тілі (display_errors=1 на локалці виводить їх у HTML).
clean_page() {
    local name="$1" url="$2" expect="${3:-200}" body status
    body="$(c -w '\n%{http_code}' "$url")"
    status="${body##*$'\n'}"
    body="${body%$'\n'*}"
    if [ "$status" != "$expect" ]; then
        bad "$name → $expect" "отримали $status"
        return
    fi
    if printf '%s' "$body" | grep -qiE '(warning|notice|deprecated|fatal error|parse error|uncaught)(</b>)?:'; then
        bad "$name → $expect без PHP-помилок" "$(printf '%s' "$body" | grep -oiE '(warning|notice|deprecated|fatal error|parse error|uncaught)(</b>)?:.{0,120}' | head -1)"
    else
        ok "$name → $expect без PHP-помилок"
    fi
}

# --- 0. Сервер живий і видає CSRF-токен ---------------------------------------

section "0. Підготовка"
CATALOG="$(c "$BASE/catalog.php")"
TOKEN="$(printf '%s' "$CATALOG" | grep -oE 'name="csrf_token" value="[0-9a-f]{64}"' | head -1 | grep -oE '[0-9a-f]{64}')"
if [ -z "$TOKEN" ]; then
    echo "Не вдалося взяти csrf_token з $BASE/catalog.php — сервер не запущено або нема форм «В кошик»." >&2
    exit 1
fi
ok "csrf_token зі сторінки каталогу"

# --- 1. Сторінки ---------------------------------------------------------------

section "1. Сторінки"
clean_page "index.php"                   "$BASE/index.php"
clean_page "catalog.php"                 "$BASE/catalog.php"
clean_page "catalog.php?category=coffee" "$BASE/catalog.php?category=coffee"
clean_page "catalog.php?category=tea"    "$BASE/catalog.php?category=tea"
clean_page "product.php?id=1"            "$BASE/product.php?id=1"
clean_page "product.php?id=8"            "$BASE/product.php?id=8"
clean_page "cart.php (порожній)"         "$BASE/cart.php"
clean_page "contacts.php"                "$BASE/contacts.php"
clean_page "404.php"                     "$BASE/404.php" 404
for q in 'id=999' 'id=abc' 'id=' 'id%5B%5D=1' 'id=1.5' 'id=-1' ''; do
    clean_page "product.php?$q" "$BASE/product.php?$q" 404
done
eq "каталог: 8 кнопок «В кошик»" "$(printf '%s' "$CATALOG" | grep -o 'data-product-id="[0-9]*"' | sort -u | wc -l | tr -d ' ')" 8

# --- 2. API кошика -------------------------------------------------------------

section "2. API кошика (JSON)"
has "GET: порожнє зведення" "$(c "$API")" '{"ok":true,"cart":{"items":[],"total_qty":0,"subtotal":0,"delivery":0,"free_delivery_from":1000,"total":0}}'
has "GET: Content-Type JSON" "$(c -sI "$API" | tr -d '\r')" 'Content-Type: application/json; charset=utf-8'
eq  "HEAD → 200" "$(code -I "$API")" 200
has "add id=1 (qty за замовч. 1)"  "$(api -d action=add -d id=1)"            '"qty":1,"line_total":320'
has "add id=1 qty=2 → 3"           "$(api -d action=add -d id=1 -d qty=2)"   '"qty":3,"line_total":960'
has "add понад 20 → 20"            "$(api -d action=add -d id=1 -d qty=20)"  '"qty":20,"line_total":6400'
has "update id=1 qty=2"            "$(api -d action=update -d id=1 -d qty=2)" '"total_qty":2,"subtotal":640,"delivery":80,"free_delivery_from":1000,"total":720}} HTTP200'
has "update qty=0 видаляє"         "$(api -d action=update -d id=1 -d qty=0)" '"items":[]'
api -d action=add -d id=2 >/dev/null
has "remove"                       "$(api -d action=remove -d id=2)"         '"items":[],"total_qty":0'
has "remove повторно — ok"         "$(api -d action=remove -d id=2)"         'HTTP200'
api -d action=add -d id=2 >/dev/null; api -d action=add -d id=3 >/dev/null
has "1000 ₴ → доставка 0"          "$(api -d action=add -d id=4)"            '"subtotal":1000,"delivery":0,"free_delivery_from":1000,"total":1000'
api -d action=clear >/dev/null
api -d action=add -d id=3 -d qty=2 >/dev/null; api -d action=add -d id=5 >/dev/null
has "990 ₴ → доставка 80"          "$(api -d action=add -d id=6)"            '"subtotal":990,"delivery":80,"free_delivery_from":1000,"total":1070'
has "clear"                        "$(api -d action=clear)"                  '"total_qty":0'

section "2.1 API: помилки"
has "невідомий id → 404"     "$(api -d action=add -d id=999)"             '{"ok":false,"error":"Товар не знайдено"} HTTP404'
has "update невідомого → 404" "$(api -d action=update -d id=999 -d qty=1)" 'HTTP404'
has "id=abc → 400"           "$(api -d action=add -d id=abc)"             'HTTP400'
has "qty=abc → 400"          "$(api -d action=add -d id=1 -d qty=abc)"    'HTTP400'
has "qty=1.5 → 400"          "$(api -d action=add -d id=1 -d qty=1.5)"    'HTTP400'
has "add qty=0 → 400"        "$(api -d action=add -d id=1 -d qty=0)"      'HTTP400'
has "update qty=-1 → 400"    "$(api -d action=update -d id=1 -d qty=-1)"  'HTTP400'
has "update qty=21 → 400"    "$(api -d action=update -d id=1 -d qty=21)"  'HTTP400'
has "update без qty → 400"   "$(api -d action=update -d id=1)"            'HTTP400'
has "action=foo → 400"       "$(api -d action=foo)"                       '"error":"Невідома дія"} HTTP400'
has "без CSRF → 403"         "$(c -H 'Accept: application/json' -w ' HTTP%{http_code}' "$API" -d action=clear)" 'HTTP403'
has "чужий CSRF → 403"       "$(c -H 'Accept: application/json' -w ' HTTP%{http_code}' "$API" -d action=clear -d csrf_token=x)" 'HTTP403'
has "без сесії → 403"        "$(curl -s -H 'Accept: application/json' -w ' HTTP%{http_code}' "$API" -d action=clear --data-urlencode "csrf_token=$TOKEN")" 'HTTP403'
has "PUT → 405 + Allow"      "$(c -s -D - -o /dev/null -X PUT -H 'Accept: application/json' "$API" | tr -d '\r')" 'Allow: GET, HEAD, POST'

section "2.2 API: форма без JS (303 + flash)"
f() { status_loc "$API" --data-urlencode "csrf_token=$TOKEN" "$@"; }
eq  "add → 303 на return"          "$(f -d action=add -d id=1 -d 'return=catalog.php?category=tea#product-1')" '303 catalog.php?category=tea#product-1'
has "flash «додано» на сторінці"   "$(c "$BASE/cart.php")" 'Товар додано в кошик'
hasnt "flash не повторюється"      "$(c "$BASE/cart.php")" 'Товар додано в кошик'
eq  "без return → cart.php"        "$(f -d action=add -d id=1)"                                   '303 cart.php'
eq  "return=https://… → cart.php"  "$(f -d action=add -d id=1 -d 'return=https://evil.example')"   '303 cart.php'
eq  "return=//… → cart.php"        "$(f -d action=add -d id=1 -d 'return=//evil.example/x.php')"  '303 cart.php'
eq  "return=../… → cart.php"       "$(f -d action=add -d id=1 -d 'return=../x.php')"              '303 cart.php'
eq  "CRLF у return → cart.php"     "$(f -d action=add -d id=1 --data-urlencode $'return=cart.php\r\nX-Evil: 1')" '303 cart.php'
eq  "помилка → 303 на return"      "$(f -d action=add -d id=999 -d return=catalog.php)"           '303 catalog.php'
has "flash помилки на сторінці"    "$(c "$BASE/catalog.php")" 'Товар не знайдено'
eq  "без CSRF — кошик не чіпаємо"  "$(c -o /dev/null -w '%{http_code}' "$API" -d action=clear)"     303
has "кошик цілий (6 шт.)"          "$(c "$API")" '"total_qty":6'
clean_page "cart.php (заповнений)" "$BASE/cart.php"

# --- 3. Форми ------------------------------------------------------------------

section "3. Checkout"
co() { c -w '\n%{http_code}' "$BASE/checkout.php" --data-urlencode "csrf_token=$TOKEN" "$@"; }
clean_page "checkout.php (з товарами)" "$BASE/checkout.php"
R="$(co -d name= -d phone= -d email= -d address=)"
has "порожня: алерт"        "$R" 'Перевірте поля, позначені червоним'
has "порожня: name"         "$R" 'Вкажіть імʼя та прізвище'
has "порожня: phone"        "$R" 'Вкажіть номер телефону'
has "порожня: email"        "$R" 'Вкажіть email'
has "порожня: address"      "$R" 'Вкажіть адресу доставки'
R="$(co --data-urlencode 'name=Олена Петренко' --data-urlencode 'phone=067 123' -d email=olena@ --data-urlencode 'address=Київ, НП 5')"
has "067 123 → довжина"     "$R" 'Номер має містити 9 цифр після +380'
has "olena@ → формат"       "$R" 'Невірний формат email'
has "old: імʼя збережено"   "$R" 'value="Олена Петренко"'
hasnt "помилки без PHP-warning" "$R" 'Warning'
has "abcdefg → формат"      "$(co --data-urlencode 'phone=abcdefg')" 'Невірний формат телефону. Приклад: +380 67 123 45 67'
has "044… → код оператора"  "$(co --data-urlencode 'phone=044 123 45 67')" 'Невідомий код оператора'
has "маска +380 → порожнє"  "$(co --data-urlencode 'phone=+380 ')" 'Вкажіть номер телефону'
has "old: валідний телефон у формі +380 67 123 45 67" "$(co --data-urlencode 'phone=0671234567' -d email=olena@)" 'value="+380 67 123 45 67"'
R="$(c -w '\n%{http_code}' "$BASE/checkout.php" --data-urlencode 'name=Олена Петренко')"
has "без CSRF → помилка форми" "$R" 'Сесія застаріла'
OK_FIELDS=(--data-urlencode 'name=Дарʼя Мельник' --data-urlencode 'phone=+38 (067) 123-45-67' -d email=darya@example.com --data-urlencode 'address=Київ, відділення НП №5' --data-urlencode 'comment=Подзвоніть після 18:00')
eq  "валідна → 303 order-success" "$(status_loc "$BASE/checkout.php" --data-urlencode "csrf_token=$TOKEN" "${OK_FIELDS[@]}")" '303 order-success.php'
SUCCESS="$(c "$BASE/order-success.php")"
has "order-success: подяка"       "$SUCCESS" 'Дякуємо за замовлення'
has "order-success: оплата"       "$SUCCESS" 'Оплата при отриманні'
# `php -S` на неіснуючий шлях віддає index.php з кодом 200 — тому перевіряємо і <title>.
clean_page "order-success.php"    "$BASE/order-success.php"
hasnt "order-success — не головна" "$(brief "$SUCCESS")" 'свіжообсмажена кава та чай</title>'
has "кошик очищено"               "$(c "$API")" '"total_qty":0'
eq  "повторний POST → cart.php"   "$(status_loc "$BASE/checkout.php" --data-urlencode "csrf_token=$TOKEN" "${OK_FIELDS[@]}")" '303 cart.php'
eq  "checkout з порожнім кошиком → cart.php" "$(status_loc "$BASE/checkout.php")" '303 cart.php'
eq  "order-success без замовлення → catalog.php" "$(curl -s -o /dev/null -w '%{http_code} %{redirect_url}' "$BASE/order-success.php" | sed "s#$BASE/##")" '303 catalog.php'

section "3.1 Контакти"
ct() { c -w '\n%{http_code}' "$BASE/contacts.php" --data-urlencode "csrf_token=$TOKEN" "$@"; }
R="$(ct -d name= -d email= -d message=)"
has "порожня: name"     "$R" 'Вкажіть імʼя'
has "порожня: email"    "$R" 'Вкажіть email'
has "порожня: message"  "$R" 'Напишіть повідомлення'
R="$(ct -d name=Олена -d email=olena@ --data-urlencode 'message=коротко')"
has "email формат"      "$R" 'Невірний формат email'
has "коротке повідомлення" "$R" 'Повідомлення занадто коротке (мінімум 10 символів)'
eq  "валідна → 303 contacts.php" "$(status_loc "$BASE/contacts.php" --data-urlencode "csrf_token=$TOKEN" -d name=Олена -d email=olena@example.com --data-urlencode 'message=Чи є у вас декаф?')" '303 contacts.php'
has "успіх показано"    "$(c "$BASE/contacts.php")" 'Дякуємо! Ваше повідомлення надіслано. Ми відповімо протягом доби.'
hasnt "успіх лише раз"  "$(c "$BASE/contacts.php")" 'Дякуємо! Ваше повідомлення надіслано.'

# --- 4. Безпека ----------------------------------------------------------------

section "4. Безпека"
# На Apache — 404 від .htaccess; на `php -S` (.htaccess не діє) — порожнє тіло завдяки APP_BOOT.
for f in includes/bootstrap.php includes/helpers.php includes/csrf.php \
         lib/products.php lib/cart.php lib/validation.php lib/checkout.php lib/contact.php \
         data/products.php partials/header.php partials/footer.php partials/product-card.php; do
    r="$(curl -s -w '|%{http_code}' "$BASE/$f")"
    body="${r%|*}"; status="${r##*|}"
    if [ "$status" = "404" ] || [ -z "$body" ]; then ok "/$f закрито ($status)"; else bad "/$f закрито" "$status, ${#body} байт"; fi
done
H="$(curl -sI "$BASE/index.php" | tr -d '\r')"
has "X-Content-Type-Options" "$H" 'X-Content-Type-Options: nosniff'
has "Referrer-Policy"        "$H" 'Referrer-Policy: strict-origin-when-cross-origin'
has "cookie HttpOnly + SameSite=Lax" "$(curl -sI "$BASE/index.php" | tr -d '\r' | grep -i '^set-cookie')" 'HttpOnly; SameSite=Lax'

# --- Підсумок ------------------------------------------------------------------

printf '\n\033[1m== %d пройшло, %d впало ==\033[0m\n' "$PASS" "$FAIL"
[ "$FAIL" -eq 0 ]
