<?php
/** Оформлення замовлення: checkout_handle(), order_last(). Оплати нема — при отриманні. */
declare(strict_types=1);

defined('APP_BOOT') || exit;

const CHECKOUT_FIELDS = ['name', 'phone', 'email', 'address', 'comment'];

/**
 * Обробка форми checkout за PRG.
 * GET ($post === null) — порожня форма. POST з помилками — errors + old для повторного показу.
 * Валідний POST — замовлення в сесію, кошик очищено, 303 на order-success.php і exit.
 *
 * @return array{errors: array<string, string>, old: array<string, string>}
 */
function checkout_handle(?array $post): array
{
    // Без товарів оформлювати нічого. Це ж закриває повторну відправку форми після успіху.
    if (cart_get()['items'] === []) {
        redirect('cart.php');
    }

    $old = [];
    foreach (CHECKOUT_FIELDS as $field) {
        $old[$field] = field_value($post, $field);
    }

    if ($post === null) {
        return ['errors' => [], 'old' => $old];
    }

    if (!csrf_check($post['csrf_token'] ?? null)) {
        return ['errors' => ['form' => CSRF_ERROR], 'old' => $old];
    }

    $errors = validate_checkout($old);
    if ($errors !== []) {
        return ['errors' => $errors, 'old' => $old];
    }

    $cart = cart_get(); // ціни й назви — з каталогу, не з браузера
    $_SESSION['last_order'] = [
        'number'     => random_int(1000, 9999),
        'created_at' => date('Y-m-d H:i'),
        'customer'   => $old,
        'items'      => $cart['items'],
        'total_qty'  => $cart['total_qty'],
        'subtotal'   => $cart['subtotal'],
        'delivery'   => $cart['delivery'],
        'total'      => $cart['total'],
        'payment'    => 'Оплата при отриманні',
    ];
    cart_clear();

    redirect('order-success.php');
}

/** Останнє замовлення з сесії або null — для order-success.php. */
function order_last(): ?array
{
    $order = $_SESSION['last_order'] ?? null;

    return is_array($order) ? $order : null;
}
