<?php
/**
 * API кошика (контракт, розділ 4).
 *
 * Одна точка для двох клієнтів:
 *  - React шле `Accept: application/json` і отримує JSON з HTTP-кодом;
 *  - звичайна HTML-форма без JS отримує 303 на `return` і flash-повідомлення.
 * Так кнопки «В кошик» працюють навіть тоді, коли JS не завантажився
 * (наприклад, через anti-bot aes.js на InfinityFree).
 */
declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

header('Cache-Control: no-store');

const CART_FLASH_OK    = 'cart';
const CART_FLASH_ERROR = 'cart_error';

$wantsJson = str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
$method    = $_SERVER['REQUEST_METHOD'] ?? 'GET';

/** JSON-відповідь і кінець виконання. */
function api_json(int $status, array $body): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Куди повертати після форми без JS. Дозволено лише сторінку цього сайту
 * вигляду `catalog.php?x=1#y` — ніяких схем, `//host` чи `../`, тож open redirect
 * неможливий. Префікс `../` — бо API лежить у теці api/, а сторінки в корені.
 */
function api_return_location(mixed $return): string
{
    $ok = is_string($return)
        && preg_match('/^[A-Za-z0-9_-]+\.php(\?[A-Za-z0-9_\-=&%.+]*)?(#[A-Za-z0-9_-]*)?$/', $return) === 1;

    return '../' . ($ok ? $return : 'cart.php');
}

/** Відповідь для форми без JS: flash + 303 See Other (PRG). */
function api_redirect(string $flashKey, string $message): never
{
    flash_set($flashKey, $message);
    header('Location: ' . api_return_location($_POST['return'] ?? null), true, 303);
    exit;
}

/** Помилка у форматі, який чекає клієнт. */
function api_fail(bool $wantsJson, int $status, string $message): never
{
    if ($wantsJson) {
        api_json($status, ['ok' => false, 'error' => $message]);
    }
    api_redirect(CART_FLASH_ERROR, $message);
}

/** Ціле невідʼємне число з рядка форми або null; "1.5", "abc", "-1" — не числа. */
function api_int(mixed $value): ?int
{
    return is_string($value) && preg_match('/^\d{1,6}$/', $value) === 1 ? (int) $value : null;
}

// HEAD — той самий GET без тіла (його шлють браузери, монітори, curl -I); тіло PHP відкине сам.
if ($method === 'GET' || $method === 'HEAD') {
    api_json(200, ['ok' => true, 'cart' => cart_get()]);
}

if ($method !== 'POST') {
    header('Allow: GET, HEAD, POST');
    if ($wantsJson) {
        api_json(405, ['ok' => false, 'error' => 'Метод не підтримується']);
    }
    http_response_code(405);
    echo 'Метод не підтримується';
    exit;
}

if (!csrf_check($_POST['csrf_token'] ?? null)) {
    api_fail($wantsJson, 403, CSRF_ERROR);
}

$action = $_POST['action'] ?? null;
$id     = api_int($_POST['id'] ?? null);
$qtyRaw = $_POST['qty'] ?? null;
$qty    = api_int($qtyRaw);

try {
    switch ($action) {
        case 'add':
            if ($id === null || ($qtyRaw !== null && $qty === null)) {
                throw new CartException('Невірні дані товару', 400);
            }
            cart_add($id, $qty ?? 1);
            $message = 'Товар додано в кошик';
            break;
        case 'update':
            if ($id === null || $qty === null) {
                throw new CartException('Невірні дані товару', 400);
            }
            cart_update($id, $qty);
            $message = $qty === 0 ? 'Товар видалено з кошика' : 'Кількість оновлено';
            break;
        case 'remove':
            if ($id === null) {
                throw new CartException('Невірні дані товару', 400);
            }
            cart_remove($id);
            $message = 'Товар видалено з кошика';
            break;
        case 'clear':
            cart_clear();
            $message = 'Кошик очищено';
            break;
        default:
            throw new CartException('Невідома дія', 400);
    }
} catch (CartException $e) {
    api_fail($wantsJson, $e->getCode(), $e->getMessage());
}

if ($wantsJson) {
    api_json(200, ['ok' => true, 'cart' => cart_get()]);
}
api_redirect(CART_FLASH_OK, $message);
