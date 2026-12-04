<?php
/**
 * <head>: мета, шрифти, стилі. Єдине місце, де підключаються CSS.
 * Очікує: $pageTitle (?string), $pageDescription (?string).
 */
declare(strict_types=1);
defined('APP_BOOT') || exit;

$siteName = 'Зерно & Лист';
$title    = isset($pageTitle) ? $pageTitle . ' — ' . $siteName : $siteName . ' — свіжообсмажена кава та чай';
$desc     = $pageDescription ?? 'Свіжообсмажена спешелті кава та відбірний листовий чай з київської ростерії. Доставка по Україні 1–3 дні.';

// Порядок важливий: токени → база → атоми → молекули → організми.
// Окремі <link>, а не @import: браузер вантажить їх паралельно.
$styles = ['tokens', 'base', 'atoms', 'molecules', 'organisms'];
?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($desc) ?>">
  <meta name="theme-color" content="#F7F1E8">
  <!-- Токен для fetch з React: форми мають свій прихований csrf_token, а тут спільне джерело -->
  <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
  <link rel="icon" href="<?= e(asset('assets/img/favicon.svg')) ?>" type="image/svg+xml">
  <!-- Клас js ставиться до відмальовки: CSS знає, чи є JS, і не блимає бургер-меню -->
  <script>document.documentElement.classList.replace('no-js', 'js');</script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;family=Playfair+Display:wght@600;700&amp;display=swap">
<?php foreach ($styles as $style): ?>
  <link rel="stylesheet" href="<?= e(asset("assets/css/{$style}.css")) ?>">
<?php endforeach; ?>
<?php if (is_file(__DIR__ . '/../assets/js/app.js')): ?>
  <!-- React-острівці (збірка Vite з frontend/). type="module" вантажиться паралельно і
       виконується після розбору HTML, тож сторінку не блокує. Без нього сайт працює формами. -->
  <script type="module" src="<?= e(asset('assets/js/app.js')) ?>"></script>
<?php endif; ?>
