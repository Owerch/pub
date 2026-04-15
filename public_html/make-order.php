<?php
require_once 'db.php';
require_once 'check_admin.php';
requireLogin();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    check_csrf_token(); // Проверяем токен
    
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $user_id = (int)$_SESSION['user_id'];
    
    if($product_id <= 0 || $quantity <= 0) {
        $_SESSION['error'] = 'Некорректные данные';
        header('Location: index.php');
        exit;
    }
    
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute(array($product_id));
    $product = $stmt->fetch();
    
    if(!$product) {
        $_SESSION['error'] = 'Товар не найден';
        header('Location: index.php');
        exit;
    }
    
    if($quantity > (int)$product['quantity']) {
        $_SESSION['error'] = 'Недостаточно товара';
        header('Location: index.php');
        exit;
    }
    
    $total_price = (float)$product['price'] * $quantity;
    
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, product_id, quantity, total_price) VALUES (?, ?, ?, ?)");
    $stmt->execute(array($user_id, $product_id, $quantity, $total_price));
    
    $new_quantity = (int)$product['quantity'] - $quantity;
    $stmt = $pdo->prepare("UPDATE products SET quantity = ? WHERE id = ?");
    $stmt->execute(array($new_quantity, $product_id));
    
    $_SESSION['success'] = 'Заказ оформлен!';
    header('Location: profile.php');
    exit;
}

header('Location: index.php');
exit;
?>