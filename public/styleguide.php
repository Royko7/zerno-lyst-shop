<?php
// ТИМЧАСОВА сторінка-вітрина атомів (фаза F0). Видаляється у F5 перед деплоєм.
// Не підключає bootstrap.php: на момент F0 backend ще не готовий, а тут нема логіки.
declare(strict_types=1);

$css = ['tokens', 'base', 'atoms', 'molecules', 'organisms'];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Styleguide — Зерно &amp; Лист</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&amp;family=Playfair+Display:wght@600;700&amp;display=swap">
<?php foreach ($css as $name): ?>
  <link rel="stylesheet" href="assets/css/<?= $name ?>.css?v=<?= filemtime(__DIR__ . "/assets/css/$name.css") ?>">
<?php endforeach; ?>
  <style>
    /* Лише для цієї сторінки: сітка демо-блоків */
    .sg-block { display: grid; gap: var(--space-md); padding-block: var(--space-xl); border-bottom: var(--border-hairline); }
    .sg-row { display: flex; flex-wrap: wrap; align-items: center; gap: var(--space-md); }
    .sg-card { padding: var(--space-lg); border: var(--border-hairline); border-radius: var(--radius-lg); background: var(--color-surface); box-shadow: var(--shadow-soft); display: grid; gap: var(--space-lg); }
    .sg-swatch { width: 96px; display: grid; gap: var(--space-xs); font-size: var(--text-label-sm); }
    .sg-swatch span:first-child { height: 48px; border-radius: var(--radius-sm); border: var(--border-hairline); }
    .sg-pair { display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-sm); max-width: 280px; }
    .sg-dark { padding: var(--space-lg); border-radius: var(--radius-lg); background: var(--color-surface-dark); color: var(--color-on-surface-dark); }
  </style>
</head>
<body>
  <a class="skip-link" href="#main">Перейти до вмісту</a>

  <main id="main" class="container">
    <section class="sg-block">
      <h1 class="text-display">Зерно &amp; Лист</h1>
      <p class="text-body-lg text-muted">Свіжообсмажена кава та чай з усього світу</p>
      <h2 class="text-headline">Популярні товари</h2>
      <h3 class="text-headline-md">Контактні дані та доставка</h3>
      <p class="text-title">Ефіопія Іргачеффе <span class="tabular">320&#8239;₴</span></p>
      <p class="text-body-sm text-muted">Квітковий аромат жасмину, соковитий бергамот і солодкі ноти білого персика.</p>
      <p class="text-label">Мітка label-lg · <span class="tabular">1&#8239;450&#8239;₴</span></p>
    </section>

    <section class="sg-block" aria-labelledby="sg-colors">
      <h2 id="sg-colors" class="text-title">Кольори</h2>
      <div class="sg-row">
<?php foreach (['background', 'surface', 'on-surface', 'on-surface-muted', 'primary', 'primary-hover', 'secondary', 'error', 'outline', 'surface-dark'] as $c): ?>
        <div class="sg-swatch"><span style="background: var(--color-<?= $c ?>)"></span><span><?= $c ?></span></div>
<?php endforeach; ?>
      </div>
    </section>

    <section class="sg-block" aria-labelledby="sg-buttons">
      <h2 id="sg-buttons" class="text-title">Кнопки</h2>
      <div class="sg-row">
        <a class="button button--primary button--lg" href="#main">До каталогу</a>
        <button class="button button--primary" type="button">
          <svg class="icon icon--sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2.5 3.5h2.6l2.4 11.2a1.6 1.6 0 0 0 1.6 1.3h8.6a1.6 1.6 0 0 0 1.6-1.2l1.7-7.3H6.2"/></svg>
          В кошик
        </button>
        <button class="button button--secondary" type="button">Детальніше</button>
        <button class="button button--primary" type="button" disabled>Зачекайте…</button>
        <button class="button button--ghost" type="button">Видалити</button>
        <button class="button button--icon" type="button" aria-label="Кошик, 3 товари">
          <svg class="icon icon--lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5.5 7.5h13l-1 13h-11z"/><path d="M9 10V6.5a3 3 0 0 1 6 0V10"/></svg>
          <span class="badge badge--count" aria-hidden="true">3</span>
        </button>
        <button class="button button--icon" type="button" aria-label="Відкрити меню" aria-expanded="false">
          <svg class="icon icon--lg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
      </div>
      <div class="sg-pair">
        <button class="button button--secondary button--compact" type="button">Детальніше</button>
        <button class="button button--primary button--compact" type="button">В кошик</button>
      </div>
      <button class="button button--primary button--lg button--block" type="button">Підтвердити замовлення</button>
    </section>

    <section class="sg-block" aria-labelledby="sg-badges">
      <h2 id="sg-badges" class="text-title">Бейджі й посилання</h2>
      <div class="sg-row">
        <span class="badge badge--coffee">Кава</span>
        <span class="badge badge--tea">Чай</span>
        <a class="link-arrow" href="#main">Весь каталог <span aria-hidden="true">→</span></a>
        <a class="link" href="#main">hello@zerno-lyst.ua</a>
      </div>
      <div class="sg-dark">
        <a class="button button--icon" href="#main" aria-label="Фокус на темному фоні">→</a>
        <p class="text-body-sm">Футер: перевірка рамки фокусу на темному фоні (Tab).</p>
      </div>
    </section>

    <section class="sg-block" aria-labelledby="sg-form">
      <h2 id="sg-form" class="text-title">Форма: стани як на екрані 05b</h2>
      <form class="sg-card" action="#" method="post" novalidate>
        <div class="alert alert--error" role="alert">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7.5v5.5M12 16.5v.01"/></svg>
          Перевірте поля, позначені червоним
        </div>

        <div class="field">
          <label class="field__label" for="sg-name">Імʼя та прізвище <span class="field__required" aria-hidden="true">*</span></label>
          <input class="input input--invalid" id="sg-name" name="name" type="text" placeholder="Олена Коваленко" aria-required="true" aria-invalid="true" aria-describedby="sg-name-error">
          <p class="field__error" id="sg-name-error">Вкажіть імʼя та прізвище</p>
        </div>

        <div class="field-row">
          <div class="field">
            <label class="field__label" for="sg-phone">Телефон <span class="field__required" aria-hidden="true">*</span></label>
            <input class="input input--invalid" id="sg-phone" name="phone" type="tel" value="067 123" aria-required="true" aria-invalid="true" aria-describedby="sg-phone-error">
            <p class="field__error" id="sg-phone-error">Невірний формат телефону. Приклад: +380 67 123 45 67</p>
          </div>
          <div class="field">
            <label class="field__label" for="sg-email">Email <span class="field__required" aria-hidden="true">*</span></label>
            <input class="input input--invalid" id="sg-email" name="email" type="email" value="olena@" aria-required="true" aria-invalid="true" aria-describedby="sg-email-error">
            <p class="field__error" id="sg-email-error">Невірний формат email</p>
          </div>
        </div>

        <div class="field">
          <label class="field__label" for="sg-address">Адреса доставки <span class="field__required" aria-hidden="true">*</span></label>
          <input class="input input--valid" id="sg-address" name="address" type="text" value="Київ, відділення Нової пошти №12" aria-required="true">
        </div>

        <div class="field">
          <label class="field__label" for="sg-comment">Коментар до замовлення</label>
          <textarea class="input input--textarea" id="sg-comment" name="comment" placeholder="Помел під пуровер або побажання щодо доставки"></textarea>
        </div>

        <div class="alert alert--info">Оплата при отриманні</div>
        <div class="alert alert--success" role="status">Дякуємо! Ваше повідомлення надіслано. Ми відповімо протягом доби.</div>

        <button class="button button--primary button--lg button--block" type="button">Підтвердити замовлення</button>
      </form>
    </section>
  </main>
</body>
</html>
