<?php
/**
 * Картка товару — одна на головну, каталог і «Вам також сподобається».
 * Очікує: $product (масив товару з контракту, розділ 2) і $currentUrl з header.php.
 * Після додавання без JS повертаємось до цієї ж картки (#product-N), а не на верх сторінки.
 * «В кошик» — звичайна POST-форма на api/cart.php: працює без JS,
 * а острівець add-to-cart (F3) перехоплює submit і робить те саме через fetch.
 */
declare(strict_types=1);
defined('APP_BOOT') || exit;

$productUrl = 'product.php?id=' . $product['id'];
$cardId     = 'product-' . $product['id'];
// Сторінка може попросити eager для карток першого екрана; за замовчуванням — lazy
$loading    = ($imageLoading ?? 'lazy') === 'eager' ? 'eager' : 'lazy';
?>
<article class="product-card" id="<?= $cardId ?>" aria-labelledby="<?= $cardId ?>-title">
  <a class="product-card__media" href="<?= e($productUrl) ?>" tabindex="-1" aria-hidden="true">
    <img class="product-card__image" src="<?= e(asset($product['image'])) ?>" alt="<?= e($product['name']) ?>" width="800" height="800" loading="<?= $loading ?>" decoding="async">
  </a>
  <span class="badge badge--<?= e($product['category']) ?> product-card__badge"><?= e($product['category_label']) ?></span>

  <div class="product-card__body">
    <h3 class="product-card__title" id="<?= $cardId ?>-title">
      <a class="product-card__link" href="<?= e($productUrl) ?>"><?= e($product['name']) ?></a>
    </h3>
    <p class="product-card__text"><?= e($product['short']) ?></p>

    <div class="product-card__meta">
      <span class="product-card__weight"><?= (int) $product['weight_g'] ?>&nbsp;г</span>
      <span class="product-card__price tabular"><?= e(format_price($product['price'])) ?></span>
    </div>

    <div class="product-card__actions">
      <a class="button button--secondary button--compact" href="<?= e($productUrl) ?>" aria-describedby="<?= $cardId ?>-title">Детальніше</a>
      <form class="product-card__form" method="post" action="api/cart.php" data-add-to-cart>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
        <input type="hidden" name="return" value="<?= e(($currentUrl ?? 'catalog.php') . '#' . $cardId) ?>">
        <?php /* Видимо «В кошик»: «Додати в кошик» на 1280+ розпирає ряд із двох кнопок за межі
                 картки. Повна назва з ТЗ — в aria-label; він містить видимий текст (WCAG 2.5.3),
                 тож голосова команда «натисни В кошик» теж спрацює. */ ?>
        <button class="button button--primary button--compact button--block" type="submit" data-product-id="<?= (int) $product['id'] ?>" data-product-name="<?= e($product['name']) ?>" aria-label="Додати в кошик: <?= e($product['name']) ?>">
          <svg class="icon icon--sm" aria-hidden="true"><use href="#i-cart"/></svg>
          В кошик
        </button>
      </form>
    </div>
  </div>
</article>
