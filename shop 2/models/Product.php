<?php
require_once __DIR__ . '/../core/Database.php';

class Product
{
    // key => [tên hiển thị, ảnh đại diện]
    public const CATEGORIES = [
        'men'   => ['Nam', 'shirt.svg'],
        'women' => ['Nữ', 'coat.svg'],
        'shoes' => ['Giày', 'sneaker.svg'],
        'bags'  => ['Túi xách', 'bag.svg'],
        'acc'   => ['Phụ kiện', 'glasses.svg'],
    ];

    public function all(?string $category = null): array
    {
        $pdo = Database::connect();
        if ($category !== null && isset(self::CATEGORIES[$category])) {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE category = :c ORDER BY id");
            $stmt->execute(['c' => $category]);
            return $stmt->fetchAll();
        }
        return $pdo->query("SELECT * FROM products ORDER BY id")->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = Database::connect()->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }
}
