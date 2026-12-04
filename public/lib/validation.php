<?php
/**
 * Правила валідації — чисті функції: на вході рядок, на виході текст помилки або null.
 * Без $_POST усередині, тому їх легко перевірити окремо від форм.
 * Тексти помилок — з таблиць розділу 5 контракту.
 */
declare(strict_types=1);

defined('APP_BOOT') || exit;

/** Значення поля форми як обрізаний рядок; масив чи відсутнє поле — порожній рядок. */
function field_value(?array $data, string $key): string
{
    $value = $data[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

/** Телефон без пробілів, дужок і дефісів: "+38 (067) 123-45-67" → "+380671234567". */
function normalize_phone(string $phone): string
{
    return preg_replace('/[\s()\-]+/u', '', $phone) ?? '';
}

/** ≥ 2 слова з літер (апостроф і дефіс усередині слова дозволені), до 100 символів. */
function validate_full_name(string $name): ?string
{
    if ($name === '') {
        return 'Вкажіть імʼя та прізвище';
    }
    $word = "\p{L}+(?:['ʼ’\-]\p{L}+)*";
    if (mb_strlen($name) > 100 || preg_match("/^{$word}(?:\s+{$word})+$/u", $name) !== 1) {
        return 'Вкажіть імʼя та прізвище через пробіл';
    }

    return null;
}

function validate_phone(string $phone): ?string
{
    if ($phone === '') {
        return 'Вкажіть номер телефону';
    }
    if (preg_match('/^(\+?38)?0\d{9}$/', normalize_phone($phone)) !== 1) {
        return 'Невірний формат телефону. Приклад: +380 67 123 45 67';
    }

    return null;
}

function validate_email(string $email): ?string
{
    if ($email === '') {
        return 'Вкажіть email';
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return 'Невірний формат email';
    }

    return null;
}

function validate_address(string $address): ?string
{
    if ($address === '') {
        return 'Вкажіть адресу доставки';
    }
    if (mb_strlen($address) < 5) {
        return 'Адреса занадто коротка';
    }

    return null;
}

function validate_comment(string $comment): ?string
{
    return mb_strlen($comment) > 500 ? 'Коментар — до 500 символів' : null;
}

function validate_contact_name(string $name): ?string
{
    $length = mb_strlen($name);

    return ($length < 2 || $length > 60) ? 'Вкажіть імʼя' : null;
}

function validate_message(string $message): ?string
{
    $length = mb_strlen($message);
    if ($length === 0) {
        return 'Напишіть повідомлення';
    }
    if ($length < 10) {
        return 'Повідомлення занадто коротке (мінімум 10 символів)';
    }
    if ($length > 1000) {
        return 'Повідомлення — до 1000 символів';
    }

    return null;
}

/**
 * Застосовує правила до полів і повертає лише ті, де є помилка.
 * @param array<string, string> $values
 * @param array<string, callable(string): ?string> $rules
 * @return array<string, string>
 */
function validate_fields(array $values, array $rules): array
{
    $errors = [];
    foreach ($rules as $field => $rule) {
        $error = $rule($values[$field] ?? '');
        if ($error !== null) {
            $errors[$field] = $error;
        }
    }

    return $errors;
}

/** @return array<string, string> помилки checkout за полями */
function validate_checkout(array $values): array
{
    return validate_fields($values, [
        'name'    => 'validate_full_name',
        'phone'   => 'validate_phone',
        'email'   => 'validate_email',
        'address' => 'validate_address',
        'comment' => 'validate_comment',
    ]);
}

/** @return array<string, string> помилки контактної форми за полями */
function validate_contact(array $values): array
{
    return validate_fields($values, [
        'name'    => 'validate_contact_name',
        'email'   => 'validate_email',
        'message' => 'validate_message',
    ]);
}
