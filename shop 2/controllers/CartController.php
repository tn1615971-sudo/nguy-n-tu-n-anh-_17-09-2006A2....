<?php
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Cart.php';

class CartController extends Controller
{
    // Trang giỏ hàng
    public function index(): void
    {
        $items = Cart::items();
        $total = Cart::total();
        $this->render('cart/index', compact('items', 'total'));
    }

    // Thêm vào giỏ (POST)
    public function add(): void
    {
        $id  = (int)($_POST['id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));

        $product = (new Product())->find($id);
        if (!$product) {
            $this->flash('danger', 'Sản phẩm không tồn tại.');
            $this->redirect('product');
        }

        $inCart = Cart::items()[$id]['quantity'] ?? 0;
        if ($inCart + $qty > $product['quantity']) {
            $this->flash('warning', "Chỉ còn {$product['quantity']} sản phẩm \"{$product['name']}\" trong kho.");
            $this->redirect('product');
        }

        Cart::add($product, $qty);
        $_SESSION['bump'] = true;
        $this->flash('success', "Đã thêm \"{$product['name']}\" vào giỏ hàng.");
        $this->redirect('product');
    }

    // Xóa khỏi giỏ (POST)
    public function remove(): void
    {
        Cart::remove((int)($_POST['id'] ?? 0));
        $this->flash('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        $this->redirect('cart');
    }
}
