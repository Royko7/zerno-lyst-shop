<?php
/**
 * Загальний алерт форми над полями (екрани 05b, 07b).
 * Очікує: $errors = [поле => текст], де ключ 'form' — помилка всієї форми (CSRF).
 *
 * Рендериться завжди: без помилок він прихований і порожній. JS-валідація
 * (frontend/src/enhance/form-validation.js) показує той самий вузол і вписує текст.
 * Live-регіон, який уже є на сторінці, скрінрідер оголошує надійніше, ніж щойно вставлений.
 */
declare(strict_types=1);
defined('APP_BOOT') || exit;

$alertText = $errors['form'] ?? ($errors !== [] ? 'Перевірте поля, позначені червоним' : '');
?>
      <div class="alert alert--error" role="alert" data-form-alert<?= $alertText === '' ? ' hidden' : '' ?>>
        <svg class="icon" aria-hidden="true"><use href="#i-alert"/></svg>
        <span data-form-alert-text><?= e($alertText) ?></span>
      </div>
