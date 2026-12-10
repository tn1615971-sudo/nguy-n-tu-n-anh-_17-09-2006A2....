<?php
require_once __DIR__ . '/../models/Product.php';

class ProductController extends Controller
{
    public function index(): void
    {
        $category   = $_GET['cat'] ?? null;
        $products   = (new Product())->all($category);
        $categories = Product::CATEGORIES;
        $this->render('products/index', compact('products', 'categories', 'category'));
    }
}
