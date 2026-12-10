<h3 class="mb-3">Đặt hàng</h3>
<div class="row g-4">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header">Tóm tắt đơn hàng</div>
            <ul class="list-group list-group-flush">
            <?php foreach ($items as $i): ?>
                <li class="list-group-item d-flex justify-content-between">
                    <span><img class="mini" src="assets/img/<?= htmlspecialchars($i['image'] ?: 'default.svg') ?>" alt=""><?= htmlspecialchars($i['name']) ?> × <?= (int)$i['quantity'] ?></span>
                    <span><?= number_format($i['price'] * $i['quantity'], 0, ',', '.') ?> đ</span>
                </li>
            <?php endforeach; ?>
                <li class="list-group-item d-flex justify-content-between fw-bold">
                    <span>Tổng cộng</span>
                    <span style="color:var(--navy)"><?= number_format($total, 0, ',', '.') ?> đ</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header">Thông tin khách hàng</div>
            <div class="card-body">
                <form method="post" action="index.php?controller=order&action=place">
                    <div class="mb-3">
                        <label class="form-label">Tên khách hàng</label>
                        <input type="text" name="customer_name" class="form-control" required maxlength="255">
                    </div>
                    <button class="btn btn-navy w-100">Xác nhận đặt hàng</button>
                </form>
            </div>
        </div>
    </div>
</div>
