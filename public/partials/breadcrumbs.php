<?php
/**
 * Хлібні крихти. Очікує: $breadcrumbs = [['label' => 'Головна', 'url' => 'index.php'], ['label' => 'Каталог']].
 * Останній пункт — поточна сторінка, без посилання.
 */
declare(strict_types=1);
defined('APP_BOOT') || exit;

$breadcrumbs ??= [];
$lastIndex = array_key_last($breadcrumbs);
?>
<nav class="breadcrumbs" aria-label="Ви тут">
  <ol class="breadcrumbs__list" role="list">
<?php foreach ($breadcrumbs as $i => $crumb): ?>
    <li class="breadcrumbs__item">
<?php if ($i === $lastIndex || empty($crumb['url'])): ?>
      <span aria-current="page"><?= e($crumb['label']) ?></span>
<?php else: ?>
      <a class="breadcrumbs__link" href="<?= e($crumb['url']) ?>"><?= e($crumb['label']) ?></a>
<?php endif; ?>
    </li>
<?php endforeach; ?>
  </ol>
</nav>
