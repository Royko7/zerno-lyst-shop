<?php
/**
 * Правила валідації — чисті функції: на вході рядок, на виході текст помилки або null.
 * Без $_POST усередині, тому їх легко перевірити окремо від форм.
 * Тексти помилок — з таблиць розділу 5 контракту.
 */
declare(strict_types=1);

defined('APP_BOOT') || exit;

/**
 * Пробільні символи так, як їх бачить JS (`\s` і `String.prototype.trim`): ASCII-пробіли,
 * нерозривні U+00A0 / U+202F та інші Unicode-пробіли, U+FEFF.
 * Чому не просто trim() і `\s`: PHP trim() не прибирає NBSP (JS .trim() прибирає),
 * а `\s` у PHP не бачить U+FEFF (у JS бачить). Без цього класу значення, скопійоване з
 * сайту чи документа, PHP відхилив би, а JS пропустив. Кейси: tests/validation-cases.json.
 */
const VALIDATION_WS = '[\s\p{Z}\x{FEFF}]';

/** Значення поля форми як обрізаний рядок; масив чи відсутнє поле — порожній рядок. */
function field_value(?array $data, string $key): string
{
    $value = $data[$key] ?? '';

    return is_string($value) ? mb_trim_ws($value) : '';
}

/** trim за тими самими правилами, що й JS `.trim()`. */
function mb_trim_ws(string $value): string
{
    $ws = VALIDATION_WS;

    return preg_replace("/^{$ws}+|{$ws}+$/u", '', $value) ?? '';
}

/** Телефон без пробілів, дужок і дефісів: "+38 (067) 123-45-67" → "+380671234567". */
function normalize_phone(string $phone): string
{
    $ws = VALIDATION_WS;

    return preg_replace("/(?:{$ws}|[()\-])+/u", '', $phone) ?? '';
}

/**
 * ≥ 2 слова, кожне ≥ 2 літер, до 100 символів. Слово — шматок між пробілами:
 * апостроф і дефіс усередині нього дозволені, а літери рахуємо в усьому шматку,
 * інакше «Дарʼя» розпалося б на «Дар» + «я» і не пройшло.
 */
function validate_full_name(string $name): ?string
{
    if ($name === '') {
        return 'Вкажіть імʼя та прізвище';
    }
    $error = 'Вкажіть імʼя та прізвище через пробіл';
    $ws    = VALIDATION_WS;
    $word  = "\p{L}+(?:['ʼ’\-]\p{L}+)*";
    if (mb_strlen($name) > 100 || preg_match("/^{$word}(?:{$ws}+{$word})+$/u", $name) !== 1) {
        return $error;
    }
    foreach (preg_split("/{$ws}+/u", $name) ?: [] as $part) {
        if (preg_match_all('/\p{L}/u', $part) < 2) {
            return $error;
        }
    }

    return null;
}

/**
 * Коди мобільних операторів України (без нуля), список затвердив користувач 2026-12-04.
 * Міські коди (44 тощо) і 89 не приймаємо. Та сама константа є в JS (frontend/src/lib/phone.js).
 */
const PHONE_OPERATOR_CODES = [
    '67', '68', '77', '96', '97', '98', '39', // Київстар (39 — історичний)
    '50', '66', '75', '95', '99',             // Vodafone
    '63', '73', '93',                         // lifecell
    '91',                                     // ТриМоб / U Mobile
    '94',                                     // Інтертелеком
    '92',                                     // PEOPLEnet
];

/**
 * Розбір телефону в порядку з контракту: порожнє → символи → довжина → код оператора.
 * Однакові цифри підряд не забороняємо: «золоті» номери (067 777 77 77) справжні.
 *
 * @return array{0: ?string, 1: ?string} [текст першої помилки або null, 9 цифр абонента або null]
 */
function phone_check(string $phone): array
{
    $ws       = VALIDATION_WS;
    $stripped = normalize_phone($phone);

    // Без JS у полі стоїть маска «+380 » — без цифр абонента це те саме, що порожньо.
    if ($stripped === '' || $stripped === '+380') {
        return ['Вкажіть номер телефону', null];
    }

    // [0-9], а не \d: з /u PHP-шний \d приймає й повноширинні «０６７», а JS — ні.
    // «+» — лише один і лише на початку.
    $format = 'Невірний формат телефону. Приклад: +380 67 123 45 67';
    if (preg_match("/^(?:[0-9+()\-]|{$ws})*$/u", $phone) !== 1 || preg_match('/^\+?[0-9]+$/', $stripped) !== 1) {
        return [$format, null];
    }

    // Плюс без 380 — не український номер.
    if (str_starts_with($stripped, '+') && !str_starts_with($stripped, '+380')) {
        return [$format, null];
    }

    // Префікс необовʼязковий: +380, 380 або 0.
    // Після +380/380 ще й відкидаємо один зайвий 0 — без JS люди дописують його після маски
    // «+380 ». Це однозначно, бо жоден код оператора не починається з 0.
    if (preg_match('/^\+?380/', $stripped) === 1) {
        $subscriber = (string) preg_replace('/^\+?3800?/', '', $stripped);
    } elseif (str_starts_with($stripped, '0')) {
        $subscriber = substr($stripped, 1);
    } else {
        $subscriber = $stripped;
    }

    if (strlen($subscriber) !== 9) {
        return ['Номер має містити 9 цифр після +380', null];
    }
    if (!in_array(substr($subscriber, 0, 2), PHONE_OPERATOR_CODES, true)) {
        return ['Невідомий код оператора. Номер має починатися, наприклад, з 67, 50 або 63', null];
    }

    return [null, $subscriber];
}

function validate_phone(string $phone): ?string
{
    return phone_check($phone)[0];
}

/** Валідний номер → "+380671234567" (так зберігається в замовленні), інакше null. */
function phone_e164(string $phone): ?string
{
    $subscriber = phone_check($phone)[1];

    return $subscriber === null ? null : '+380' . $subscriber;
}

/** Валідний номер → "+380 67 123 45 67" (для old і сторінки успіху), інакше null. */
function phone_pretty(string $phone): ?string
{
    $s = phone_check($phone)[1];

    return $s === null
        ? null
        : sprintf('+380 %s %s %s %s', substr($s, 0, 2), substr($s, 2, 3), substr($s, 5, 2), substr($s, 7, 2));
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
    if (preg_match_all('/\p{L}/u', $address) < 3) {
        return 'Вкажіть місто і відділення або вулицю'; // «!!!!!» чи «12345» — не адреса
    }

    return null;
}

function validate_comment(string $comment): ?string
{
    return mb_strlen($comment) > 500 ? 'Коментар — до 500 символів' : null;
}

/** Обовʼязкове, 2–60 символів, ≥ 2 літери. Одне слово дозволене: прізвище тут не потрібне. */
function validate_contact_name(string $name): ?string
{
    $length = mb_strlen($name);
    if ($length < 2 || $length > 60) {
        return 'Вкажіть імʼя';
    }
    if (preg_match_all('/\p{L}/u', $name) < 2) {
        return 'Вкажіть імʼя літерами'; // «!!» чи «12» — не імʼя
    }

    return null;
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
