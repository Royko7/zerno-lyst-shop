<?php
/** Загальні хелпери: екранування, ціни, ассети, 404, flash, оточення. */
declare(strict_types=1);

defined('APP_BOOT') || exit;

/** Локальна розробка чи хостинг — за хостом, без ручного перемикача перед деплоєм. */
function is_dev_host(): bool
{
    if (PHP_SAPI === 'cli') {
        return true;
    }
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? ''));
    $host = preg_replace('/:\d+$/', '', $host); // прибрати порт, лишивши [::1] цілим

    return in_array($host, ['localhost', '127.0.0.1', '[::1]'], true)
        || str_ends_with($host, '.localhost')
        || str_ends_with($host, '.test');
}

/** HTTPS напряму або через проксі хостингу (тоді PHP бачить лише заголовок). */
function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (string) ($_SERVER['SERVER_PORT'] ?? '') === '443'
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
}

/** Усе, що виводиться в HTML, — через e(). */
function e(?string $s): string
{
    return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** 1450 → "1 450 ₴": вузький нерозривний пробіл (U+202F) між розрядами і перед ₴. */
function format_price(int $uah): string
{
    $nnbsp = "\u{202F}";
    return number_format($uah, 0, '', $nnbsp) . $nnbsp . '₴';
}

/** Шлях до файлу з public/ з ?v=filemtime, щоб браузер скидав кеш після зміни. */
function asset(string $path): string
{
    $path = ltrim($path, '/');
    $file = __DIR__ . '/../' . $path;

    return is_file($file) ? $path . '?v=' . filemtime($file) : $path;
}

/** Код 404 + сторінка 404.php (її верстає frontend) і кінець виконання. */
function not_found(): never
{
    http_response_code(404);
    $page = __DIR__ . '/../404.php';
    if (is_file($page)) {
        require $page;
    } else {
        echo '<!DOCTYPE html><html lang="uk"><meta charset="UTF-8"><title>404</title>'
            . '<h1>Сторінку не знайдено</h1><p><a href="index.php">На головну</a></p></html>';
    }
    exit;
}

/** 303 See Other на сторінку сайту і кінець виконання (PRG: F5 не відправить форму вдруге). */
function redirect(string $location): never
{
    header('Location: ' . $location, true, 303);
    exit;
}

/** Одноразове повідомлення для наступного запиту (PRG). */
function flash_set(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

/** Читає повідомлення і видаляє його, щоб після F5 воно не показалось удруге. */
function flash_take(string $key): ?string
{
    $message = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);

    return is_string($message) ? $message : null;
}
