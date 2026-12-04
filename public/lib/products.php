<?php
/** Каталог: читання статичних даних з data/products.php. */
declare(strict_types=1);

defined('APP_BOOT') || exit;

/** Каталог завантажується один раз за запит. */
function products_data(): array
{
    static $products = null;
    $products ??= require __DIR__ . '/../data/products.php';

    return $products;
}

/** @param ?string $category 'coffee', 'tea' або null — усі товари */
function products_all(?string $category = null): array
{
    if ($category === null) {
        return products_data();
    }

    return array_values(array_filter(
        products_data(),
        fn (array $p): bool => $p['category'] === $category,
    ));
}

function products_popular(int $limit = 4): array
{
    $popular = array_filter(products_data(), fn (array $p): bool => $p['popular']);

    return array_slice(array_values($popular), 0, max(0, $limit));
}

function product_find(int $id): ?array
{
    foreach (products_data() as $product) {
        if ($product['id'] === $id) {
            return $product;
        }
    }

    return null;
}

/** Інші товари для «Вам також сподобається»: спершу тієї ж категорії, потім решта. */
function products_related(array $product, int $limit = 4): array
{
    $others = array_filter(products_data(), fn (array $p): bool => $p['id'] !== ($product['id'] ?? null));
    $same   = array_filter($others, fn (array $p): bool => $p['category'] === ($product['category'] ?? null));
    $rest   = array_filter($others, fn (array $p): bool => $p['category'] !== ($product['category'] ?? null));

    return array_slice([...array_values($same), ...array_values($rest)], 0, max(0, $limit));
}
