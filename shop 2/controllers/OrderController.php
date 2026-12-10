<?php
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Order.php';

class OrderController extends Controller
{
    // Form đặt hàng
    public function checkout(): void
    {
        if (empty(Cart::items())) {
            $this->flash('warning', 'Giỏ hàng đang trống.');
            $this->redirect('cart');
        }
        $items = Cart::items();
        $total = Cart::total();
        $this->render('order/checkout', compact('items', 'total'));
    }

    // Xử lý đặt hàng (POST)
    public function place(): void
    {
        $name = trim($_POST['customer_name'] ?? '');

        if (empty(Cart::items())) {
            $this->redirect('cart');
        }
        if ($name === '') {
            $this->flash('danger', 'Vui lòng nhập tên khách hàng.');
            $this->redirect('order', 'checkout');
        }

        $orderId = (new Order())->create($name, Cart::total());
        Cart::clear();

        $_SESSION['order_success'] = ['id' => $orderId, 'name' => $name];
        $this->redirect('order', 'success');
    }

    // Thông báo thành công
    public function success(): void
    {
        $info = $_SESSION['order_success'] ?? null;
        if (!$info) {
            $this->redirect('product');
        }
        unset($_SESSION['order_success']);
        $this->render('order/success', compact('info'));
    }
}
