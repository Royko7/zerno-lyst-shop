<?php
/**
 * Спільний старт кожної сторінки й API: налаштування, сесія, підключення функцій.
 * Кожна сторінка починається з `require __DIR__ . '/includes/bootstrap.php';`.
 *
 * Тут навмисно нема оголошень функцій: not_found() підключає 404.php, який сам
 * робить require bootstrap. Повторне підключення має тихо вийти, а оголошення
 * функцій у цьому файлі дали б fatal «Cannot redeclare» ще до рядка з return.
 */
declare(strict_types=1);

if (defined('APP_BOOT')) {
    return;
}

// Маркер для захисту від прямого виклику: файли з includes/, lib/, data/
// і partials/ перевіряють його й нічого не виконують без bootstrap.
define('APP_BOOT', true);

date_default_timezone_set('Europe/Kyiv');

require_once __DIR__ . '/helpers.php';

// Режим помилок за хостом: на хостингу нічого не показуємо, лише пишемо в лог.
error_reporting(E_ALL);
ini_set('display_errors', is_dev_host() ? '1' : '0');
ini_set('log_errors', is_dev_host() ? '0' : '1');

if (PHP_SAPI === 'cli') {
    // Для перевірок через `php -r`: сесії нема, але функції кошика й flash працюють.
    $_SESSION ??= [];
} elseif (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

if (PHP_SAPI !== 'cli' && !headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/../lib/products.php';
require_once __DIR__ . '/../lib/cart.php';
require_once __DIR__ . '/../lib/validation.php';
require_once __DIR__ . '/../lib/checkout.php';
require_once __DIR__ . '/../lib/contact.php';
