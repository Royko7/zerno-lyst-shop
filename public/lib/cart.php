<?php
/**
 * Кошик у PHP Session: $_SESSION['cart'] = [productId => qty].
 * Клієнт передає лише id і qty; ціни й назви завжди з data/products.php.
 */
declare(strict_types=1);

defined('APP_BOOT') || exit;

const CART_QTY_MIN       = 1;
const CART_QTY_MAX       = 20;
const FREE_DELIVERY_FROM = 1000;
const DELIVERY_PRICE     = 80;

/** Сирий стан кошика з сесії: лише валідні пари int id => int qty. */
function cart_raw(): array
{
    $cart = $_SESSION['cart'] ?? [];

    return is_array($cart) ? $cart : [];
}

/** Зведення кошика — та сама форма, що віддає API (контракт, розділ 3). */
function cart_get(): array
{
    $items    = [];
    $totalQty = 0;
    $subtotal = 0;

    foreach (cart_raw() as $id => $qty) {
        $product = product_find((int) $id);
        if ($product === null) {
            continue; // товар зник із каталогу — не показуємо і не рахуємо
        }
        $qty       = (int) $qty;
        $lineTotal = $product['price'] * $qty;
        $items[]   = [
            'id'         => $product['id'],
            'name'       => $product['name'],
            'slug'       => $product['slug'],
            'image'      => $product['image'],
            'weight_g'   => $product['weight_g'],
            'price'      => $product['price'],
            'qty'        => $qty,
            'line_total' => $lineTotal,
        ];
        $totalQty += $qty;
        $subtotal += $lineTotal;
    }

    $delivery = ($subtotal === 0 || $subtotal >= FREE_DELIVERY_FROM) ? 0 : DELIVERY_PRICE;

    return [
        'items'              => $items,
        'total_qty'          => $totalQty,
        'subtotal'           => $subtotal,
        'delivery'           => $delivery,
        'free_delivery_from' => FREE_DELIVERY_FROM,
        'total'              => $subtotal + $delivery,
    ];
}

/** Загальна кількість одиниць — для бейджа в шапці. */
function cart_count(): int
{
    return cart_get()['total_qty'];
}

/**
 * Помилка операції з кошиком. Код — HTTP-статус (400 невірні дані, 404 нема товару),
 * щоб API лише переклав виняток у відповідь, а логіка кошика нічого не знала про HTTP.
 */
final class CartException extends RuntimeException
{
}

/** Товар з каталогу або 404: невідомий id — помилка, а не тиха ігнорація. */
function cart_require_product(int $id): array
{
    $product = product_find($id);
    if ($product === null) {
        throw new CartException('Товар не знайдено', 404);
    }

    return $product;
}

/** Додає qty до наявної кількості; понад максимум — обрізаємо до 20, а не сваримось. */
function cart_add(int $id, int $qty = 1): void
{
    cart_require_product($id);
    if ($qty < CART_QTY_MIN || $qty > CART_QTY_MAX) {
        throw new CartException('Кількість має бути від 1 до 20', 400);
    }

    $cart      = cart_raw();
    $cart[$id] = min(CART_QTY_MAX, ($cart[$id] ?? 0) + $qty);
    $_SESSION['cart'] = $cart;
}

/** Встановлює кількість; 0 видаляє позицію. */
function cart_update(int $id, int $qty): void
{
    cart_require_product($id);
    if ($qty < 0 || $qty > CART_QTY_MAX) {
        throw new CartException('Кількість має бути від 0 до 20', 400);
    }
    if ($qty === 0) {
        cart_remove($id);
        return;
    }

    $cart      = cart_raw();
    $cart[$id] = $qty;
    $_SESSION['cart'] = $cart;
}

/** Видаляє позицію. Повторне видалення — не помилка (ідемпотентно). */
function cart_remove(int $id): void
{
    cart_require_product($id);
    $cart = cart_raw();
    unset($cart[$id]);
    $_SESSION['cart'] = $cart;
}

function cart_clear(): void
{
    $_SESSION['cart'] = [];
}
