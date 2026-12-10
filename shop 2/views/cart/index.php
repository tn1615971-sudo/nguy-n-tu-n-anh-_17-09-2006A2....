<h3 class="mb-3">Giỏ hàng của bạn</h3>
<?php if (empty($items)): ?>
    <div class="alert alert-light border">Giỏ hàng đang trống.
        <a href="index.php?controller=product">Tiếp tục mua sắm</a></div>
<?php else: ?>
<div class="table-responsive">
<table class="table align-middle">
    <thead class="">
        <tr>
            <th>#</th><th>Tên sản phẩm</th>
            <th class="text-end">Đơn giá</th>
            <th class="text-center">Số lượng</th>
            <th class="text-end">Thành tiền</th>
            <th class="text-center">Thao tác</th>
        </tr>
    </thead>
    <tbody>
    <?php $stt = 1; foreach ($items as $i): ?>
        <tr>
            <td><?= $stt++ ?></td>
            <td>
                <img class="mini" src="assets/img/<?= htmlspecialchars($i['image'] ?: 'default.svg') ?>" alt="">
                <?= htmlspecialchars($i['name']) ?>
            </td>
            <td class="text-end"><?= number_format($i['price'], 0, ',', '.') ?> đ</td>
            <td class="text-center"><?= (int)$i['quantity'] ?></td>
            <td class="text-end"><?= number_format($i['price'] * $i['quantity'], 0, ',', '.') ?> đ</td>
            <td class="text-center">
                <form method="post" action="index.php?controller=cart&action=remove">
                    <input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
                    <button class="btn btn-sm btn-outline-danger js-remove">Xóa</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="4" class="text-end">Tổng tiền:</th>
            <th class="text-end fs-5" style="color:var(--navy)"><?= number_format($total, 0, ',', '.') ?> đ</th>
            <th></th>
        </tr>
    </tfoot>
</table>
</div>
<div class="d-flex justify-content-between">
    <a href="index.php?controller=product" class="btn btn-outline-navy">← Tiếp tục mua sắm</a>
    <a href="index.php?controller=order&action=checkout" class="btn btn-navy">Đặt hàng</a>
</div>
<?php endif; ?>
