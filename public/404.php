<?php
// Відкривається двома шляхами: not_found() з іншої сторінки (bootstrap уже є,
// повторний require тихо виходить) або напряму / через ErrorDocument хостингу.
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';

http_response_code(404);
$pageTitle   = 'Сторінку не знайдено';
$activeNav   = '';

require __DIR__ . '/partials/header.php';
?>
<div class="container page">
  <section class="empty-state" aria-labelledby="nf-title">
    <p class="empty-state__code" aria-hidden="true">404</p>
    <h1 class="text-headline-md" id="nf-title">Сторінку не знайдено</h1>
    <p class="text-muted">Можливо, товар закінчився або посилання застаріло. Зазирніть у каталог — там завжди є свіжа кава й чай.</p>
    <div class="empty-state__actions">
      <a class="button button--primary button--lg" href="catalog.php">До каталогу</a>
      <a class="button button--secondary button--lg" href="index.php">На головну</a>
    </div>
  </section>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
