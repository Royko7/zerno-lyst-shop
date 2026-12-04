<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

// Сторінка має сенс лише після оформлення: замовлення кладе в сесію checkout_handle().
// Прямий захід або закладка без замовлення → у каталог (контракт, розділ 5).
$order = order_last();
if ($order === null) {
    redirect('catalog.php');
}

$pageTitle = 'Замовлення № ' . (int) $order['number'] . ' прийнято';
$activeNav = '';

require __DIR__ . '/partials/header.php';
?>
<div class="container page">
  <section class="order-success" aria-labelledby="success-title">
    <span class="order-success__icon"><svg class="order-success__mark" aria-hidden="true"><use href="#i-check-solid"/></svg></span>
    <h1 class="text-headline order-success__title" id="success-title">Дякуємо за замовлення!</h1>
    <p class="text-body-lg text-muted">
      Замовлення № <span class="tabular"><?= (int) $order['number'] ?></span> прийнято.
      Ми зателефонуємо вам протягом 30 хвилин для підтвердження.
    </p>

    <div class="order-success__details">
      <h2 class="visually-hidden">Склад замовлення</h2>
      <ul class="summary__items" role="list">
<?php foreach ($order['items'] as $item): ?>
        <li class="summary__item">
          <span><?= e($item['name']) ?> × <?= (int) $item['qty'] ?></span>
          <span class="tabular"><?= e(format_price($item['line_total'])) ?></span>
        </li>
<?php endforeach; ?>
      </ul>

      <dl class="summary__lines summary__lines--muted">
        <div class="summary__line">
          <dt>Доставка:</dt>
          <dd><?= e($order['customer']['address']) ?></dd>
        </div>
        <div class="summary__line">
          <dt>Вартість доставки:</dt>
<?php if ((int) $order['delivery'] === 0): ?>
          <dd class="summary__free">безкоштовно</dd>
<?php else: ?>
          <dd class="tabular"><?= e(format_price($order['delivery'])) ?></dd>
<?php endif; ?>
        </div>
        <div class="summary__line">
          <dt>Оплата:</dt>
          <dd><?= e($order['payment']) ?></dd>
        </div>
      </dl>

      <p class="summary__total"><span>Разом:</span> <strong class="tabular"><?= e(format_price($order['total'])) ?></strong></p>
    </div>

    <a class="button button--primary button--lg" href="catalog.php">Повернутися до каталогу</a>
  </section>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
