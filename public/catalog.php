<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

// Фільтр — звичайні посилання ?category=…, тому працює без JS і має власний URL
$filters = [
    ''       => 'Усі',
    'coffee' => 'Кава',
    'tea'    => 'Чай',
];
$category = (string) ($_GET['category'] ?? '');
if (!array_key_exists($category, $filters)) {
    $category = ''; // невідома категорія — показуємо все, а не порожню сторінку
}

$products    = products_all($category === '' ? null : $category);
$pageTitle   = $category === '' ? 'Каталог' : $filters[$category] . ' — каталог';
$breadcrumbs = [['label' => 'Головна', 'url' => 'index.php'], ['label' => 'Каталог']];

require __DIR__ . '/partials/header.php';
?>
<div class="container page">
<?php require __DIR__ . '/partials/breadcrumbs.php'; ?>
  <h1 class="text-headline page__title">Каталог</h1>

  <div class="catalog-toolbar">
    <!-- Фільтр — звичайні посилання ?category=: URL можна скопіювати, і він працює без JS -->
    <nav class="chips" aria-label="Категорії товарів">
<?php foreach ($filters as $slug => $label): ?>
<?php $isActive = $slug === $category; ?>
      <a class="chip<?= $isActive ? ' chip--active' : '' ?>" href="catalog.php<?= $slug === '' ? '' : '?category=' . e($slug) ?>"<?= $isActive ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
<?php endforeach; ?>
    </nav>
    <p class="catalog-toolbar__count text-body-sm text-muted" aria-live="polite">Товарів: <?= count($products) ?></p>
  </div>

  <div class="product-grid">
<?php foreach (array_values($products) as $cardIndex => $product): ?>
<?php $imageLoading = $cardIndex < 4 ? 'eager' : 'lazy'; // перший ряд — на першому екрані ?>
<?php require __DIR__ . '/partials/product-card.php'; ?>
<?php endforeach; ?>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
