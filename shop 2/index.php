<?php
// Front controller: index.php?controller=...&action=...
session_start();

require_once __DIR__ . '/core/Controller.php';

$name   = strtolower($_GET['controller'] ?? 'product');
$action = $_GET['action'] ?? 'index';

$allowed = ['product', 'cart', 'order'];
if (!in_array($name, $allowed, true)) {
    http_response_code(404);
    exit('404 - Không tìm thấy trang');
}

$class = ucfirst($name) . 'Controller';
require_once __DIR__ . "/controllers/{$class}.php";

$controller = new $class();
if (!method_exists($controller, $action) || !preg_match('/^[a-z]+$/i', $action)) {
    http_response_code(404);
    exit('404 - Không tìm thấy hành động');
}

$controller->$action();
