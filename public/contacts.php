<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

// Логіка форми — у backend (lib/contact.php), за PRG: успіх → flash і 303 на contacts.php,
// наступний GET отримує success = true рівно один раз.
$isPost    = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$form      = contact_handle($isPost ? $_POST : null);
$errors    = $form['errors'];
$old       = $form['old'];
$submitted = $isPost && !isset($errors['form']);

$fields = [
    'name'    => ['name' => 'name', 'label' => 'Імʼя', 'required' => true, 'placeholder' => 'Ваше імʼя', 'autocomplete' => 'name', 'maxlength' => 60],
    // type="text", а не "email": Chrome у полі email перекодовує кириличний домен у punycode
    // (olena@пошта.укр → olena@xn--…), і таке значення проходить і JS, і FILTER_VALIDATE_EMAIL.
    // inputmode="email" лишає мобільну клавіатуру з «@».
    'email'   => ['name' => 'email', 'label' => 'Email', 'required' => true, 'placeholder' => 'name@example.com', 'autocomplete' => 'email', 'inputmode' => 'email', 'autocapitalize' => 'off', 'spellcheck' => 'false'],
    'message' => ['name' => 'message', 'label' => 'Повідомлення', 'required' => true, 'multiline' => true, 'placeholder' => 'Запитання щодо сортів, гуртових замовлень або доставки', 'maxlength' => 1000],
];

$contacts = [
    ['icon' => 'i-pin',   'label' => 'Адреса',        'lines' => ['вул. Хрещатик, 1, Київ']],
    ['icon' => 'i-phone', 'label' => 'Телефон',       'lines' => ['+380 67 123 45 67'], 'href' => 'tel:+380671234567'],
    ['icon' => 'i-mail',  'label' => 'Email',         'lines' => ['hello@zerno-lyst.ua'], 'href' => 'mailto:hello@zerno-lyst.ua'],
    ['icon' => 'i-clock', 'label' => 'Графік роботи', 'lines' => ['Пн–Пт 9:00–20:00', 'Сб–Нд 10:00–18:00']],
];

$pageTitle   = 'Контакти';
$breadcrumbs = [['label' => 'Головна', 'url' => 'index.php'], ['label' => 'Контакти']];

require __DIR__ . '/partials/header.php';
?>
<div class="container page">
<?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
  <h1 class="text-headline page__title">Контакти</h1>

  <div class="contacts-layout">
    <div class="contacts-layout__info">
      <ul class="contact-cards" role="list">
<?php foreach ($contacts as $contact): ?>
        <li class="contact-card">
          <span class="benefits__icon"><svg class="icon" aria-hidden="true"><use href="#<?= $contact['icon'] ?>"/></svg></span>
          <div>
            <p class="contact-card__label"><?= e($contact['label']) ?></p>
<?php foreach ($contact['lines'] as $line): ?>
<?php if (isset($contact['href'])): ?>
            <a class="contact-card__value" href="<?= e($contact['href']) ?>"><?= e($line) ?></a>
<?php else: ?>
            <p class="contact-card__value"><?= e($line) ?></p>
<?php endif; ?>
<?php endforeach; ?>
          </div>
        </li>
<?php endforeach; ?>
      </ul>
      <!-- Не iframe: стороння карта важить сотні КБ, ставить cookie і може бути заблокована.
           Посилання відкриває мапу лише тому, кому вона справді потрібна. -->
      <a class="map" href="https://www.openstreetmap.org/?mlat=50.4501&amp;mlon=30.5234#map=17/50.4501/30.5234" target="_blank" rel="noopener">
        <span class="map__pin"><svg aria-hidden="true"><use href="#i-pin"/></svg></span>
        <span class="map__address">вул. Хрещатик, 1, Київ</span>
        <span class="link-arrow">Відкрити на мапі <span aria-hidden="true">→</span><span class="visually-hidden">(нова вкладка)</span></span>
      </a>
    </div>

    <form class="card form" method="post" action="contacts.php" novalidate data-validate="contact">
      <h2 class="text-headline-md">Напишіть нам</h2>
<?php if ($form['success']): ?>
      <!-- data-autofocus: на мобільному форма нижче мапи, і після redirect успіх був би поза екраном -->
      <div class="alert alert--success" role="status" tabindex="-1" data-autofocus>
        <svg class="icon" aria-hidden="true"><use href="#i-check"/></svg>
        <span>Дякуємо! Ваше повідомлення надіслано. Ми відповімо протягом доби.</span>
      </div>
<?php endif; ?>
<?php require __DIR__ . '/partials/form-alert.php'; ?>
      <?= csrf_field() ?>
<?php foreach ($fields as $field): ?>
<?php require __DIR__ . '/partials/form-field.php'; ?>
<?php endforeach; ?>
      <button class="button button--primary button--lg button--block" type="submit">Надіслати</button>
    </form>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
