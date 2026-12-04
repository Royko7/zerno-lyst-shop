<?php
/** Контактна форма: contact_handle(). Реальна відправка пошти не потрібна (ТЗ). */
declare(strict_types=1);

defined('APP_BOOT') || exit;

const CONTACT_FIELDS = ['name', 'email', 'message'];

/**
 * Обробка контактної форми за PRG.
 * Успіх — flash і 303 на contacts.php; наступний GET отримує success = true рівно один раз.
 *
 * @return array{errors: array<string, string>, old: array<string, string>, success: bool}
 */
function contact_handle(?array $post): array
{
    $old = [];
    foreach (CONTACT_FIELDS as $field) {
        $old[$field] = field_value($post, $field);
    }

    if ($post === null) {
        return ['errors' => [], 'old' => $old, 'success' => flash_take('contact') !== null];
    }

    if (!csrf_check($post['csrf_token'] ?? null)) {
        return ['errors' => ['form' => CSRF_ERROR], 'old' => $old, 'success' => false];
    }

    $errors = validate_contact($old);
    if ($errors !== []) {
        return ['errors' => $errors, 'old' => $old, 'success' => false];
    }

    flash_set('contact', 'Дякуємо! Ваше повідомлення надіслано. Ми відповімо протягом доби.');
    redirect('contacts.php');
}
