<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

// Невідомий або кривий id (?id=abc, ?id=999) → 404 ще до виводу шапки
$id      = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$product = is_int($id) ? product_find($id) : null;
if ($product === null) {
    not_found();
}

$related         = products_related($product, 4);
$pageTitle       = $product['name'];
$pageDescription = $product['short'] . ' ' . $product['type'] . ', ' . $product['weight_g'] . ' г.';
$breadcrumbs     = [
    ['label' => 'Головна', 'url' => 'index.php'],
    ['label' => 'Каталог', 'url' => 'catalog.php'],
    ['label' => $product['name']],
];

require __DIR__ . '/partials/header.php';
?>
<div class="container page">
<?php require __DIR__ . '/partials/breadcrumbs.php'; ?>

  <article class="product-detail">
    <div class="product-detail__media">
      <img class="product-detail__image" src="<?= e(asset($product['image'])) ?>" alt="<?= e($product['name'] . ' — ' . mb_strtolower($product['type'])) ?>" width="800" height="800" fetchpriority="high">
    </div>

    <div class="product-detail__info">
      <span class="badge badge--<?= e($product['category']) ?>"><?= e($product['category_label']) ?></span>
      <h1 class="text-headline product-detail__title"><?= e($product['name']) ?></h1>
      <p class="product-detail__price">
        <span class="product-detail__amount tabular"><?= e(format_price($product['price'])) ?></span>
        <span class="text-muted"><?= (int) $product['weight_g'] ?>&nbsp;г · <?= e(mb_strtolower($product['type'])) ?></span>
      </p>
      <p class="text-muted product-detail__text"><?= e($product['description']) ?></p>

      <dl class="specs">
<?php foreach ($product['specs'] as $term => $value): ?>
        <div class="specs__row">
          <dt class="specs__term"><?= e($term) ?></dt>
          <dd class="specs__value"><?= e($value) ?></dd>
        </div>
<?php endforeach; ?>
      </dl>

      <form class="product-detail__buy" method="post" action="api/cart.php" data-add-to-cart>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
        <input type="hidden" name="return" value="<?= e($currentUrl) ?>">
        <div class="stepper" data-stepper>
          <button class="stepper__button" type="button" data-step="-1" aria-label="Зменшити кількість">
            <svg class="icon icon--sm" aria-hidden="true"><use href="#i-minus"/></svg>
          </button>
          <label class="visually-hidden" for="buy-qty">Кількість</label>
          <input class="stepper__input tabular" id="buy-qty" name="qty" type="number" inputmode="numeric" min="1" max="20" value="1">
          <button class="stepper__button" type="button" data-step="1" aria-label="Збільшити кількість">
            <svg class="icon icon--sm" aria-hidden="true"><use href="#i-plus"/></svg>
          </button>
        </div>
        <button class="button button--primary button--lg product-detail__submit" type="submit" data-product-id="<?= (int) $product['id'] ?>" data-product-name="<?= e($product['name']) ?>">
          <svg class="icon icon--sm" aria-hidden="true"><use href="#i-cart"/></svg>
          Додати в кошик
        </button>
      </form>
    </div>
  </article>

  <section class="section-block section-block--last" aria-labelledby="related-title">
    <h2 class="text-headline section-head" id="related-title">Вам також сподобається</h2>
    <div class="product-grid">
<?php foreach ($related as $product): ?>
<?php require __DIR__ . '/partials/product-card.php'; ?>
<?php endforeach; ?>
    </div>
  </section>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
