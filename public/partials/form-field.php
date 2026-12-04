<?php
/**
 * Поле форми: label + input/textarea + текст помилки, повʼязані aria-атрибутами.
 * Очікує:
 *   $field  = ['name', 'label', 'type' => 'text', 'required' => false, 'placeholder',
 *              'autocomplete', 'inputmode', 'multiline' => false, 'hint',
 *              'attrs' => [додаткові атрибути, напр. 'data-phone-mask' => '']]
 *   $errors = [name => повідомлення], $old = [name => введене значення]
 *   $submitted — форму вже надсилали (тоді валідні поля отримують зелену рамку, як на 05b)
 */
declare(strict_types=1);
defined('APP_BOOT') || exit;

$name      = $field['name'];
$id        = 'field-' . $name;
$error     = $errors[$name] ?? null;
$value     = (string) ($old[$name] ?? '');
$required  = $field['required'] ?? false;
$multiline = $field['multiline'] ?? false;

$classes = ['input'];
if ($multiline) {
    $classes[] = 'input--textarea';
}
if ($error !== null) {
    $classes[] = 'input--invalid';
} elseif (!empty($submitted) && $value !== '') {
    $classes[] = 'input--valid';
}

// Атрибути збираємо масивом, щоб не плодити умов усередині тегу
$attrs = [
    'class'        => implode(' ', $classes),
    'id'           => $id,
    'name'         => $name,
    'placeholder'  => $field['placeholder'] ?? null,
    'autocomplete' => $field['autocomplete'] ?? null,
    'inputmode'    => $field['inputmode'] ?? null,
    'maxlength'    => $field['maxlength'] ?? null,
    'autocapitalize' => $field['autocapitalize'] ?? null,
    'spellcheck'   => $field['spellcheck'] ?? null,
] + ($field['attrs'] ?? []);
if ($required) {
    $attrs['aria-required'] = 'true';
}
$describedBy = [];
if (!empty($field['hint'])) {
    $describedBy[] = $id . '-hint';
}
if ($error !== null) {
    $attrs['aria-invalid'] = 'true';
    $describedBy[] = $id . '-error';
}
if ($describedBy !== []) {
    $attrs['aria-describedby'] = implode(' ', $describedBy);
}

$attrHtml = '';
foreach ($attrs as $attr => $attrValue) {
    if ($attrValue !== null) {
        $attrHtml .= ' ' . $attr . '="' . e((string) $attrValue) . '"';
    }
}
?>
<div class="field">
  <label class="field__label" for="<?= $id ?>">
    <?= e($field['label']) ?><?php if ($required): ?> <span class="field__required" aria-hidden="true">*</span><?php endif; ?>
  </label>
<?php if ($multiline): ?>
  <textarea<?= $attrHtml ?> rows="4"><?= e($value) ?></textarea>
<?php else: ?>
  <input type="<?= e($field['type'] ?? 'text') ?>"<?= $attrHtml ?> value="<?= e($value) ?>">
<?php endif; ?>
<?php if (!empty($field['hint'])): ?>
  <p class="field__hint" id="<?= $id ?>-hint"><?= e($field['hint']) ?></p>
<?php endif; ?>
<?php if ($error !== null): ?>
  <p class="field__error" id="<?= $id ?>-error"><?= e($error) ?></p>
<?php endif; ?>
</div>
