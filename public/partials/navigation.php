<?php
/**
 * Головна навігація: один масив пунктів, активний — за поточним файлом.
 * Сторінка може перевизначити активний пункт змінною $activeNav.
 * Без JS: на мобільному пункти стоять рядком під лого.
 * З JS: ховаються в панель за бургер-кнопкою (див. footer.php).
 */
declare(strict_types=1);
defined('APP_BOOT') || exit;

$navItems = [
    'index.php'    => 'Головна',
    'catalog.php'  => 'Каталог',
    'contacts.php' => 'Контакти',
];

// Сторінка товару — це розділ каталогу
$navAliases = ['product.php' => 'catalog.php'];
$script     = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$activeNav ??= $navAliases[$script] ?? $script;
?>
<nav class="nav" id="site-nav" aria-label="Головна навігація">
  <ul class="nav__list" role="list">
<?php foreach ($navItems as $href => $label): ?>
<?php $isActive = $href === $activeNav; ?>
    <li>
      <a class="nav__link<?= $isActive ? ' nav__link--active' : '' ?>" href="<?= e($href) ?>"<?= $isActive ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    </li>
<?php endforeach; ?>
  </ul>
</nav>
