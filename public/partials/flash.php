<?php
/**
 * Одноразові повідомлення після redirect (PRG): «Товар додано в кошик», помилки API без JS.
 * Підключається в header.php, тож працює на кожній сторінці.
 * Ключ = тип повідомлення. flash_take() видаляє його, тож після F5 воно не повториться.
 */
declare(strict_types=1);
defined('APP_BOOT') || exit;

$flashMessages = [];
// Ключі задає backend (api/cart.php): cart — успіх, cart_error — помилка
foreach (['cart' => 'success', 'cart_error' => 'error'] as $flashKey => $flashType) {
    $flashText = flash_take($flashKey);
    if ($flashText !== null) {
        $flashMessages[$flashType] = $flashText;
    }
}
if ($flashMessages === []) {
    return;
}
?>
    <div class="container flash-area">
<?php foreach ($flashMessages as $flashType => $flashText): ?>
      <div class="alert alert--<?= $flashType ?>" role="<?= $flashType === 'error' ? 'alert' : 'status' ?>">
        <svg class="icon" aria-hidden="true"><use href="#<?= $flashType === 'error' ? 'i-alert' : 'i-check' ?>"/></svg>
        <span><?= e($flashText) ?></span>
      </div>
<?php endforeach; ?>
    </div>
