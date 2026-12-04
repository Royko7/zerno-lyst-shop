<?php
/**
 * Проганяє PHP-правила валідації через спільний набір прикладів.
 *
 *   php tests/validation-test.php
 *
 * tests/validation-cases.json — масив [{form, field, value, error, note?}]:
 *   form  — 'checkout' | 'contact';
 *   value — сирий ввід користувача, ДО trim (обрізання — частина правила);
 *   error — текст першої помилки поля або null;
 *   довжина рахується в символах (code points), не в UTF-16 одиницях.
 * Той самий файл frontend проганяє через JS-правила, тож розбіжність PHP і JS
 * видно на конкретному прикладі. Новий крайній випадок спершу додається в JSON.
 *
 * Код виходу: 0 — усі кейси пройшли, 1 — є провали.
 */
declare(strict_types=1);

require __DIR__ . '/../public/includes/bootstrap.php';

$cases = json_decode((string) file_get_contents(__DIR__ . '/validation-cases.json'), true, flags: JSON_THROW_ON_ERROR);

$validators = [
    'checkout' => 'validate_checkout',
    'contact'  => 'validate_contact',
];

$failed = 0;
foreach ($cases as $i => $case) {
    // Як на справжній формі: поле береться з «POST» через field_value (з trim).
    $values = [$case['field'] => field_value([$case['field'] => $case['value']], $case['field'])];
    $errors = $validators[$case['form']]($values);
    $got    = $errors[$case['field']] ?? null;

    if ($got !== $case['error']) {
        $failed++;
        $shown = mb_strlen($case['value']) > 40 ? mb_substr($case['value'], 0, 40) . '…' : $case['value'];
        printf(
            "FAIL #%d %s.%s %s%s\n     очікували: %s\n     отримали:  %s\n",
            $i,
            $case['form'],
            $case['field'],
            json_encode($shown, JSON_UNESCAPED_UNICODE),
            isset($case['note']) ? ' (' . $case['note'] . ')' : '',
            var_export($case['error'], true),
            var_export($got, true),
        );
    }
}

printf("== %d кейсів, %d пройшло, %d впало\n", count($cases), count($cases) - $failed, $failed);
exit($failed === 0 ? 0 : 1);
