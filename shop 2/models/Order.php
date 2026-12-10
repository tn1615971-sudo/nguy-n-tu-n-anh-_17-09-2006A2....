<?php
require_once __DIR__ . '/../core/Database.php';

class Order
{
    public function create(string $customerName, float $total): int
    {
        $pdo  = Database::connect();
        $stmt = $pdo->prepare(
            "INSERT INTO orders (customer_name, total_amount, created_at)
             VALUES (:name, :total, NOW())"
        );
        $stmt->execute(['name' => $customerName, 'total' => $total]);
        return (int)$pdo->lastInsertId();
    }
}
