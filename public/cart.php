<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$cart        = cart_get();
$isEmpty     = $cart['items'] === [];
$pageTitle   = 'Кошик';
$breadcrumbs = [['label' => 'Головна', 'url' => 'index.php'], ['label' => 'Кошик']];

require __DIR__ . '/partials/header.php';
?>
<div class="container page">
<?php require __DIR__ . '/partials/breadcrumbs.php'; ?>

<!-- Острівець cart-page: PHP-розмітка нижче — повністю робоча версія без JS.
     З JS React перемальовує її тими самими класами і веде ±, видалення, суми без reload. -->
<div data-island="cart-page" data-props="<?= e(json_encode($cart, JSON_UNESCAPED_UNICODE)) ?>">
<?php if ($isEmpty): ?>
  <section class="empty-state" aria-labelledby="empty-title">
    <span class="empty-state__art"><svg aria-hidden="true"><use href="#i-cup"/></svg></span>
    <h1 class="text-headline-md" id="empty-title">Ваш кошик порожній</h1>
    <p class="text-muted">Оберіть свіжообсмажену каву або відбірний чай у нашому каталозі.</p>
    <a class="button button--primary button--lg" href="catalog.php">До каталогу</a>
  </section>
<?php else: ?>
  <h1 class="text-headline page__title">Кошик</h1>

  <div class="cart-layout">
    <div class="cart-layout__main">
      <ul class="cart-list" role="list">
<?php foreach ($cart['items'] as $item): ?>
        <li class="cart-row">
          <?php // Той самий шлях, що в JSON API: інакше React після монтування перезавантажив би фото ?>
          <img class="cart-row__image" src="<?= e($item['image']) ?>" alt="" width="80" height="80" loading="lazy" decoding="async">
          <div class="cart-row__info">
            <h2 class="cart-row__name"><a href="product.php?id=<?= (int) $item['id'] ?>"><?= e($item['name']) ?></a></h2>
            <p class="cart-row__meta text-body-sm text-muted tabular"><?= (int) $item['weight_g'] ?>&nbsp;г · <?= e(format_price($item['price'])) ?> / шт.</p>
          </div>

          <!-- Без JS: кожна кнопка ± надсилає форму з уже порахованою новою кількістю -->
          <form class="stepper cart-row__stepper" method="post" action="api/cart.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
            <input type="hidden" name="return" value="cart.php">
            <button class="stepper__button" type="submit" name="qty" value="<?= $item['qty'] - 1 ?>" aria-label="Зменшити кількість: <?= e($item['name']) ?>">
              <svg class="icon icon--sm" aria-hidden="true"><use href="#i-minus"/></svg>
            </button>
            <span class="stepper__value tabular" aria-label="Кількість: <?= (int) $item['qty'] ?>"><?= (int) $item['qty'] ?></span>
            <button class="stepper__button" type="submit" name="qty" value="<?= $item['qty'] + 1 ?>" aria-label="Збільшити кількість: <?= e($item['name']) ?>"<?= $item['qty'] >= 20 ? ' disabled' : '' ?>>
              <svg class="icon icon--sm" aria-hidden="true"><use href="#i-plus"/></svg>
            </button>
          </form>

          <p class="cart-row__total tabular"><?= e(format_price($item['line_total'])) ?></p>

          <form class="cart-row__remove" method="post" action="api/cart.php">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="remove">
            <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
            <input type="hidden" name="return" value="cart.php">
            <button class="button button--ghost button--square" type="submit" aria-label="Видалити <?= e($item['name']) ?> з кошика">
              <svg class="icon" aria-hidden="true"><use href="#i-trash"/></svg>
            </button>
          </form>
        </li>
<?php endforeach; ?>
      </ul>

      <a class="link-arrow cart-layout__back" href="catalog.php"><svg class="icon icon--sm" aria-hidden="true"><use href="#i-arrow-left"/></svg> Продовжити покупки</a>
    </div>

    <aside class="summary" aria-labelledby="summary-title">
      <h2 class="text-headline-md summary__title" id="summary-title">Ваше замовлення</h2>
      <dl class="summary__lines">
        <div class="summary__line"><dt>Товарів:</dt><dd class="tabular"><?= (int) $cart['total_qty'] ?>&nbsp;шт.</dd></div>
        <div class="summary__line"><dt>Сума:</dt><dd class="tabular"><?= e(format_price($cart['subtotal'])) ?></dd></div>
        <div class="summary__line">
          <dt>Доставка:</dt>
<?php if ($cart['delivery'] === 0): ?>
          <dd class="summary__free">безкоштовно</dd>
<?php else: ?>
          <dd class="tabular"><?= e(format_price($cart['delivery'])) ?></dd>
<?php endif; ?>
        </div>
      </dl>
<?php if ($cart['delivery'] > 0): ?>
      <p class="summary__hint text-body-sm text-muted">До безкоштовної доставки ще <?= e(format_price($cart['free_delivery_from'] - $cart['subtotal'])) ?></p>
<?php endif; ?>
      <p class="summary__total"><span>Разом:</span> <strong class="summary__amount tabular"><?= e(format_price($cart['total'])) ?></strong></p>
      <a class="button button--primary button--lg button--block summary__cta" href="checkout.php">Оформити замовлення</a>
    </aside>
  </div>

  <!-- На мобільному головна дія завжди під пальцем, як на екрані 08d -->
  <div class="sticky-bar">
    <a class="button button--primary button--lg button--block" href="checkout.php">Оформити замовлення</a>
  </div>
<?php endif; ?>
</div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
