<?php
/**
 * Початок кожної сторінки: <head>, шапка, відкриття <main>.
 * Очікує від сторінки: $pageTitle, необовʼязково $pageDescription, $activeNav.
 * Закривається в footer.php.
 */
declare(strict_types=1);
defined('APP_BOOT') || exit;

$cartCount = cart_count();

// Поточна сторінка відносно кореня сайту (catalog.php?category=tea), без «/» на початку:
// у такому форматі api/cart.php приймає поле return і повертає туди після форми без JS.
$requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '');
$currentUrl = basename((string) parse_url($requestUri, PHP_URL_PATH)) ?: 'index.php';
$currentQuery = parse_url($requestUri, PHP_URL_QUERY);
if (is_string($currentQuery) && $currentQuery !== '') {
    $currentUrl .= '?' . $currentQuery;
}
?>
<!DOCTYPE html>
<html lang="uk" class="no-js">
<head>
<?php require __DIR__ . '/head_assets.php'; ?>
</head>
<body>
<?php require __DIR__ . '/icons.php'; ?>
  <a class="skip-link" href="#main">Перейти до вмісту</a>

  <header class="site-header">
    <div class="container site-header__inner">
      <a class="logo" href="index.php" aria-label="Зерно &amp; Лист — на головну">
        <svg class="logo__mark" width="28" height="28" viewBox="0 0 28 28" fill="none" aria-hidden="true">
          <ellipse cx="11" cy="15" rx="6" ry="9" transform="rotate(-22 11 15)" stroke="#B8692E" stroke-width="1.8"/>
          <path d="M9 8.5C11.5 12 10.5 17 13 21.5" stroke="#B8692E" stroke-width="1.6" stroke-linecap="round"/>
          <path d="M16 14C16 9.5 19.5 6 24 6C24 10.5 20.5 14 16 14Z" stroke="#5C7A4A" stroke-width="1.8" stroke-linejoin="round"/>
          <path d="M16 14L20.5 9.5" stroke="#5C7A4A" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        <span class="logo__text">Зерно &amp; Лист</span>
      </a>

<?php require __DIR__ . '/navigation.php'; ?>

      <div class="site-header__actions">
        <!-- Обгортка-острівець: React перемальовує посилання цілком, разом з aria-label -->
        <span class="island-contents" data-island="cart-badge" data-props="<?= e(json_encode(['total_qty' => $cartCount])) ?>">
          <a class="button button--icon" href="cart.php" aria-label="Кошик, товарів: <?= $cartCount ?>">
            <svg class="icon icon--lg" aria-hidden="true"><use href="#i-bag"/></svg>
            <span class="badge badge--count" aria-hidden="true"<?= $cartCount === 0 ? ' hidden' : '' ?>><?= $cartCount ?></span>
          </a>
        </span>
        <button class="button button--icon nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false" aria-label="Відкрити меню">
          <svg class="icon icon--lg nav-toggle__open" aria-hidden="true"><use href="#i-menu"/></svg>
          <svg class="icon icon--lg nav-toggle__close" aria-hidden="true"><use href="#i-close"/></svg>
        </button>
      </div>
    </div>
  </header>

  <!-- Сюди JS пише результат дій з кошиком; скрінрідер читає його, не перериваючи користувача -->
  <div class="visually-hidden" id="cart-status" role="status" aria-live="polite" aria-atomic="true"></div>

  <main id="main" tabindex="-1">
<?php require __DIR__ . '/flash.php'; ?>
