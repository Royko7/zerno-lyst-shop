<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

// Уся логіка форми — у backend (lib/checkout.php), за PRG:
// GET → порожня форма; POST з помилками → errors + old; валідний POST → 303 на
// order-success.php. Порожній кошик → 303 на cart.php: цю перевірку робить сам handle.
$isPost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$form   = checkout_handle($isPost ? $_POST : null);
$errors = $form['errors'];
$old    = $form['old'];
// Зелена рамка «валідно» — лише після справжньої перевірки полів. Якщо впав CSRF,
// поля не перевірялись, і позначати їх валідними було б неправдою.
$submitted = $isPost && !isset($errors['form']);
// Без JS у полі одразу стоїть префікс: людина дописує 9 цифр, сервер приймає «+380 671234567»
// (backend повертає old після trim, тож порожня маска приходить як «+380» без пробілу)
if ($old['phone'] === '' || $old['phone'] === '+380') {
    $old['phone'] = '+380 ';
}

$cart = cart_get();

$fields = [
    'name'    => ['name' => 'name', 'label' => 'Імʼя та прізвище', 'required' => true, 'placeholder' => 'Олена Коваленко', 'autocomplete' => 'name', 'maxlength' => 100],
    // Маска «+380 » + 9 цифр (контракт §5, «Телефон — деталі»): веде JS, frontend/src/enhance/phone-mask.js
    'phone'   => ['name' => 'phone', 'label' => 'Телефон', 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel', 'inputmode' => 'tel', 'attrs' => ['data-phone-mask' => '']],
    // type="text", а не "email": Chrome у полі email перекодовує кириличний домен у punycode
    // (olena@пошта.укр → olena@xn--…), і таке значення проходить і JS, і FILTER_VALIDATE_EMAIL.
    // inputmode="email" лишає мобільну клавіатуру з «@».
    'email'   => ['name' => 'email', 'label' => 'Email', 'required' => true, 'placeholder' => 'name@example.com', 'autocomplete' => 'email', 'inputmode' => 'email', 'autocapitalize' => 'off', 'spellcheck' => 'false'],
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
    <form class="card form" method="post" action="checkout.php" novalidate data-validate="checkout">
      <h2 class="text-headline-md">Контактні дані та доставка</h2>
<?php require __DIR__ . '/partials/form-alert.php'; ?>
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

    <aside class="summary" aria-labelledby="summary-title" data-island="checkout-summary" data-props="<?= e(json_encode($cart, JSON_UNESCAPED_UNICODE)) ?>">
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
