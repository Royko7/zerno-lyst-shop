<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$cart = cart_get();
if ($cart['items'] === []) {
    // Оформлювати нічого — назад у кошик (контракт, розділ 5)
    header('Location: cart.php', true, 303);
    exit;
}

// F4: тут зʼявиться $form = checkout_handle(...) від backend (B2)
$errors    = [];
$old       = [];
$submitted = false;

$fields = [
    'name'    => ['name' => 'name', 'label' => 'Імʼя та прізвище', 'required' => true, 'placeholder' => 'Олена Коваленко', 'autocomplete' => 'name', 'maxlength' => 100],
    'phone'   => ['name' => 'phone', 'label' => 'Телефон', 'type' => 'tel', 'required' => true, 'placeholder' => '+380 67 123 45 67', 'autocomplete' => 'tel', 'inputmode' => 'tel'],
    'email'   => ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true, 'placeholder' => 'name@example.com', 'autocomplete' => 'email', 'inputmode' => 'email'],
    'address' => ['name' => 'address', 'label' => 'Адреса доставки', 'required' => true, 'placeholder' => 'Місто, відділення Нової пошти', 'autocomplete' => 'street-address'],
    'comment' => ['name' => 'comment', 'label' => 'Коментар до замовлення', 'multiline' => true, 'placeholder' => 'Помел під пуровер або побажання щодо доставки', 'maxlength' => 500],
];

$pageTitle   = 'Оформлення замовлення';
$breadcrumbs = [
    ['label' => 'Головна', 'url' => 'index.php'],
    ['label' => 'Кошик', 'url' => 'cart.php'],
    ['label' => 'Оформлення замовлення'],
];

require __DIR__ . '/partials/header.php';
?>
<div class="container page">
<?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
  <h1 class="text-headline page__title">Оформлення замовлення</h1>

  <div class="checkout-layout">
    <form class="card form" method="post" action="checkout.php" novalidate>
      <h2 class="text-headline-md">Контактні дані та доставка</h2>
<?php if ($errors !== []): ?>
      <div class="alert alert--error" role="alert">
        <svg class="icon" aria-hidden="true"><use href="#i-alert"/></svg>
        Перевірте поля, позначені червоним
      </div>
<?php endif; ?>
      <?= csrf_field() ?>

<?php $field = $fields['name']; require __DIR__ . '/partials/form-field.php'; ?>
      <div class="field-row">
<?php $field = $fields['phone']; require __DIR__ . '/partials/form-field.php'; ?>
<?php $field = $fields['email']; require __DIR__ . '/partials/form-field.php'; ?>
      </div>
<?php $field = $fields['address']; require __DIR__ . '/partials/form-field.php'; ?>
<?php $field = $fields['comment']; require __DIR__ . '/partials/form-field.php'; ?>

      <div class="alert alert--info">
        <svg class="icon" aria-hidden="true"><use href="#i-cash"/></svg>
        Оплата при отриманні
      </div>
      <button class="button button--primary button--lg button--block" type="submit">Підтвердити замовлення</button>
    </form>

    <aside class="summary" aria-labelledby="summary-title" data-island="checkout-summary">
      <h2 class="text-headline-md summary__title" id="summary-title">Ваше замовлення</h2>
      <ul class="summary__items" role="list">
<?php foreach ($cart['items'] as $item): ?>
        <li class="summary__item">
          <span><?= e($item['name']) ?> × <?= (int) $item['qty'] ?></span>
          <span class="tabular"><?= e(format_price($item['line_total'])) ?></span>
        </li>
<?php endforeach; ?>
      </ul>
      <dl class="summary__lines summary__lines--muted">
        <div class="summary__line"><dt>Товарів:</dt><dd class="tabular"><?= (int) $cart['total_qty'] ?>&nbsp;шт.</dd></div>
        <div class="summary__line">
          <dt>Доставка:</dt>
<?php if ($cart['delivery'] === 0): ?>
          <dd class="summary__free">безкоштовно</dd>
<?php else: ?>
          <dd class="tabular"><?= e(format_price($cart['delivery'])) ?></dd>
<?php endif; ?>
        </div>
      </dl>
      <p class="summary__total"><span>Разом:</span> <strong class="summary__amount tabular"><?= e(format_price($cart['total'])) ?></strong></p>
    </aside>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
