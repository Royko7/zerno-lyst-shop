<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$pageTitle = null; // головна: у <title> лише назва магазину
$popular   = products_popular(4);

$benefits = [
    ['icon' => 'i-flame', 'text' => 'Обсмажуємо щотижня'],
    ['icon' => 'i-truck', 'text' => 'Доставка по Україні 1–3 дні'],
    ['icon' => 'i-box',   'text' => 'Безкоштовно від ' . format_price(1000)],
    ['icon' => 'i-leaf',  'text' => 'Чесне походження'],
];

$categories = [
    [
        'slug'  => 'coffee',
        'title' => 'Кава',
        'text'  => 'Моносорти та бленди свіжого обсмаження під фільтр і еспресо.',
        'image' => 'assets/img/category-coffee.jpg',
        'alt'   => 'Миска з обсмаженими кавовими зернами',
    ],
    [
        'slug'  => 'tea',
        'title' => 'Чай',
        'text'  => 'Зелений, чорний, улуни та трав’яні збори з перевірених садів.',
        'image' => 'assets/img/category-tea.jpg',
        'alt'   => 'Скляні банки з ромашкою і зеленим листовим чаєм',
    ],
];

require __DIR__ . '/partials/header.php';
?>
<section class="hero container" aria-labelledby="hero-title">
  <div class="hero__content">
    <h1 class="hero__title text-display" id="hero-title">Зерно &amp; Лист</h1>
    <p class="hero__lead text-body-lg text-muted">Свіжообсмажена кава та чай з усього світу</p>
    <a class="button button--primary button--lg hero__cta" href="catalog.php">До каталогу</a>
  </div>
  <div class="hero__media">
    <img class="hero__image" src="<?= e(asset('assets/img/hero.jpg')) ?>" alt="Керамічна чашка кави і розсипані кавові зерна" width="1200" height="900" fetchpriority="high">
  </div>
</section>

<section class="container benefits-wrap" aria-label="Наші переваги">
  <ul class="benefits" role="list">
<?php foreach ($benefits as $benefit): ?>
    <li class="benefits__item">
      <span class="benefits__icon"><svg class="icon" aria-hidden="true"><use href="#<?= $benefit['icon'] ?>"/></svg></span>
      <span class="text-body-sm"><?= e($benefit['text']) ?></span>
    </li>
<?php endforeach; ?>
  </ul>
</section>

<section class="container section-block" aria-labelledby="popular-title">
  <div class="section-head">
    <h2 class="text-headline" id="popular-title">Популярні товари</h2>
    <a class="link-arrow" href="catalog.php">Весь каталог <span aria-hidden="true">→</span></a>
  </div>
  <div class="product-grid">
<?php foreach ($popular as $product): ?>
<?php require __DIR__ . '/partials/product-card.php'; ?>
<?php endforeach; ?>
  </div>
</section>

<section class="container section-block" aria-label="Категорії">
  <div class="category-grid">
<?php foreach ($categories as $category): ?>
    <article class="category-tile">
      <img class="category-tile__image" src="<?= e(asset($category['image'])) ?>" alt="<?= e($category['alt']) ?>" width="1200" height="675" loading="lazy" decoding="async">
      <div class="category-tile__body">
        <div>
          <h2 class="category-tile__title text-headline-md"><?= e($category['title']) ?></h2>
          <p class="text-muted"><?= e($category['text']) ?></p>
        </div>
        <a class="link-arrow category-tile__link" href="catalog.php?category=<?= e($category['slug']) ?>">Дивитись <span class="visually-hidden"><?= e(mb_strtolower($category['title'])) ?></span> <span aria-hidden="true">→</span></a>
      </div>
    </article>
<?php endforeach; ?>
  </div>
</section>

<section class="container section-block section-block--last" aria-labelledby="about-title">
  <div class="about">
    <img class="about__image" src="<?= e(asset('assets/img/about.jpg')) ?>" alt="Свіжообсмажені зерна висипаються з барабана ростера" width="1200" height="900" loading="lazy" decoding="async">
    <div class="about__body">
      <h2 class="text-headline" id="about-title">Про нас</h2>
      <p class="text-muted">«Зерно &amp; Лист» — невелика київська ростерія та чайна крамниця, де кожну партію кави обсмажують вручну раз на тиждень. Ми працюємо напряму з фермерами та чайними садами, щоб у вашій чашці завжди був чистий, прозорий смак без зайвої гіркоти.</p>
      <p class="text-muted">Ми ретельно тестуємо кожен врожай на капінгах і допомагаємо підібрати зерно чи лист під ваш улюблений спосіб заварювання.</p>
    </div>
  </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
