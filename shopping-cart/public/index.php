<?php
require_once __DIR__ . '/../inc/init.php';

$productModel = new Product();
$cart = new Cart();

// Handle actions
$action = $_GET['action'] ?? null;

if ($action === 'add' && isset($_POST['product_id'], $_POST['qty'])) {
    $product = $productModel->getById((int)$_POST['product_id']);
    if ($product) {
        $cart->add($product['id'], (int)$_POST['qty'], (float)$product['price']);
    }
    header("Location: index.php");
    exit;
}

if ($action === 'update' && isset($_POST['product_id'], $_POST['qty'])) {
    $cart->update((int)$_POST['product_id'], (int)$_POST['qty']);
    header("Location: index.php?page=cart");
    exit;
}

if ($action === 'remove' && isset($_GET['product_id'])) {
    $cart->remove((int)$_GET['product_id']);
    header("Location: index.php?page=cart");
    exit;
}

if ($action === 'clear') {
    $cart->clear();
    header("Location: index.php?page=cart");
    exit;
}

// Routing
$page = $_GET['page'] ?? 'products';

include __DIR__ . '/../views/header.php';

if ($page === 'cart') {
    include __DIR__ . '/../views/cart.php';
} else {
    include __DIR__ . '/../views/products.php';
}

include __DIR__ . '/../views/footer.php';
