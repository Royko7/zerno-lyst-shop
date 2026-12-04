<?php
/** CSRF: один токен на сесію, у кожну POST-форму і в кожен fetch від React. */
declare(strict_types=1);

defined('APP_BOOT') || exit;

/** Один текст для всіх форм і API: токен застарів (сесія закінчилась) або підроблений запит. */
const CSRF_ERROR = 'Сесія застаріла. Оновіть сторінку і спробуйте ще раз';

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** hash_equals порівнює за сталий час, щоб токен не можна було підібрати за часом відповіді. */
function csrf_check(mixed $token): bool
{
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}
