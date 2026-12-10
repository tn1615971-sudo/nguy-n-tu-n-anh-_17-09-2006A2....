<?php
require_once __DIR__ . '/../../models/Cart.php';
$bump = !empty($_SESSION['bump']); unset($_SESSION['bump']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cửa hàng thời trang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand bg-white border-bottom mb-4">
    <div class="container">
        <div class="navbar-nav me-auto">
            <a class="nav-link" href="index.php?controller=product">Trang chủ</a>
            <a class="nav-link" href="index.php?controller=product#products">Cửa hàng</a>
            <a class="nav-link" href="index.php?controller=product#categories">Danh mục</a>
        </div>
        <a class="nav-link" id="nav-cart" href="index.php?controller=cart">
            🛒 Giỏ hàng
            <span class="badge-cart px-2 <?= $bump ? 'bump' : '' ?>"><?= Cart::count() ?></span>
        </a>
    </div>
</nav>
<div class="container fade-in">
<?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
    <div class="alert alert-<?= htmlspecialchars($f['type']) ?> alert-dismissible fade show">
        <?= htmlspecialchars($f['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
