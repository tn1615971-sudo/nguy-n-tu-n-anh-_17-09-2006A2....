<?php
/** Giỏ hàng lưu trong $_SESSION['cart'][product_id] = [id, name, price, quantity] */
class Cart
{
    public static function items(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    public static function add(array $product, int $qty = 1): void
    {
        $id = (int)$product['id'];
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] += $qty;      // cộng dồn
        } else {
            $_SESSION['cart'][$id] = [
                'id'       => $id,
                'name'     => $product['name'],
                'image'    => $product['image'] ?? null,
                'price'    => (float)$product['price'],
                'quantity' => $qty,
            ];
        }
    }

    public static function remove(int $id): void
    {
        unset($_SESSION['cart'][$id]);
    }

    public static function clear(): void
    {
        unset($_SESSION['cart']);
    }

    public static function total(): float
    {
        $sum = 0;
        foreach (self::items() as $i) {
            $sum += $i['price'] * $i['quantity'];
        }
        return $sum;
    }

    public static function count(): int
    {
        return array_sum(array_column(self::items(), 'quantity'));
    }
}
