<!-- Banner -->
<div id="heroCarousel" class="carousel slide hero mb-4" data-bs-ride="false">
    <div class="carousel-inner">
        <?php foreach ([['hero1.svg','Bộ sưu tập mới'],['hero2.svg','Nhẹ nhàng ngày nắng'],['hero3.svg','Ấm áp mùa lạnh']] as $n => $h): ?>
        <div class="carousel-item <?= $n === 0 ? 'active' : '' ?>">
            <img src="assets/img/<?= $h[0] ?>" class="d-block w-100" alt="<?= htmlspecialchars($h[1]) ?>">
            <div class="cap"><?= htmlspecialchars($h[1]) ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    <button class="ar l" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Ảnh trước">‹</button>
    <button class="ar r" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Ảnh sau">›</button>
</div>

<!-- Danh mục -->
<div id="categories" class="d-flex justify-content-between align-items-baseline mt-4 mb-3">
    <h2 class="sec-title">Mua theo danh mục</h2>
    <a class="small text-dark" href="index.php?controller=product#products">Xem tất cả</a>
</div>
<div class="row row-cols-2 row-cols-md-5 g-3">
<?php foreach ($categories as $key => [$label, $img]): ?>
    <div class="col">
        <a class="cat-card <?= $category === $key ? 'on' : '' ?>"
           href="index.php?controller=product&cat=<?= $key ?>#products">
            <img src="assets/img/<?= $img ?>" alt=""><span><?= $label ?></span>
        </a>
    </div>
<?php endforeach; ?>
</div>

<!-- Dịch vụ -->
<div class="row row-cols-2 row-cols-md-4 g-3 mt-2">
<?php foreach ([['Miễn phí vận chuyển','Đơn từ 500.000 đ'],['Thanh toán an toàn','Bảo mật 100%'],
                ['Đổi trả dễ dàng','Trong 30 ngày'],['Hỗ trợ 24/7','Luôn sẵn sàng']] as $f): ?>
    <div class="col"><div class="feature"><b><?= $f[0] ?></b><small><?= $f[1] ?></small></div></div>
<?php endforeach; ?>
</div>

<!-- Sản phẩm -->
<div id="products" class="d-flex justify-content-between align-items-baseline mt-4 mb-3">
    <h2 class="sec-title"><?= $category && isset($categories[$category]) ? htmlspecialchars($categories[$category][0]) : 'Sản phẩm nổi bật' ?></h2>
    <?php if ($category): ?><a class="small text-dark" href="index.php?controller=product#products">Xem tất cả</a><?php endif; ?>
</div>
<div class="row g-3 mb-4">
<?php foreach ($products as $p): $img = $p['image'] ?: 'default.svg'; ?>
    <div class="col-lg-3 col-md-4 col-6">
        <div class="card-prod h-100 d-flex flex-column">
            <div class="thumb"><img src="assets/img/<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($p['name']) ?>"></div>
            <div class="p-3 d-flex flex-column flex-grow-1">
                <h3 class="h6 mb-1"><?= htmlspecialchars($p['name']) ?></h3>
                <div class="price"><?= number_format($p['price'], 0, ',', '.') ?> đ</div>
                <div class="text-muted small mb-2">Còn lại: <?= (int)$p['quantity'] ?></div>
                <form method="post" action="index.php?controller=cart&action=add" class="mt-auto js-add-form">
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button class="btn btn-navy w-100" <?= $p['quantity'] < 1 ? 'disabled' : '' ?>>Thêm vào giỏ</button>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>
<?php if (!$products): ?><div class="col-12"><div class="alert alert-light">Chưa có sản phẩm trong danh mục này.</div></div><?php endif; ?>
</div>
