<?php
require_once 'db.php';
require_once 'check_admin.php';
requireLogin();

$user_id = (int)$_SESSION['user_id'];

// Подготовленный запрос с JOIN
$stmt = $pdo->prepare("
    SELECT o.*, p.name as product_name, p.image 
    FROM orders o 
    JOIN products p ON o.product_id = p.id 
    WHERE o.user_id = ? 
    ORDER BY o.order_date DESC
");
$stmt->execute(array($user_id));
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои заказы</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <nav>
        <a href="index.php" class="logo">🍔 FoodShop</a>
        <div class="nav-links">
            <a href="index.php">Главная</a>
            <a href="profile.php">Мои заказы</a>
            <?php if(isAdmin()): ?>
                <a href="admin_panel.php">Админ-панель</a>
            <?php endif; ?>
            <a href="change_password.php">Сменить пароль</a>
            <a href="logout.php">Выйти</a>
        </div>
    </nav>
</header>
<div class="container">
    <h1>Мои заказы</h1>
    <?php if(empty($orders)): ?>
        <p>У вас пока нет заказов</p>
    <?php else: ?>
        <table class="orders-table">
            <thead>
                <tr><th>ID</th><th>Товар</th><th>Кол-во</th><th>Сумма</th><th>Дата</th></tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order): ?>
                    <tr>
                        <td><?php echo (int)$order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['product_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo (int)$order['quantity']; ?> шт.</td>
                        <td><?php echo number_format($order['total_price'], 2); ?> ₽</td>
                        <td><?php echo htmlspecialchars($order['order_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>