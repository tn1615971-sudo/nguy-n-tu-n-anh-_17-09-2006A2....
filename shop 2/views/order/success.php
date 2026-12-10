<div class="text-center py-5">
    <div class="success-icon">✓</div>
    <h3 class="mt-3">Đặt hàng thành công!</h3>
    <p class="text-muted">
        Cảm ơn <strong><?= htmlspecialchars($info['name']) ?></strong>,
        mã đơn hàng của bạn là <strong>#<?= (int)$info['id'] ?></strong>.
    </p>
    <a href="index.php?controller=product" class="btn btn-navy">Tiếp tục mua sắm</a>
</div>
