<?php
require_once 'db.php';
require_once 'check_admin.php';
requireAdmin();

// Безопасное удаление через подготовленный запрос
if(isset($_GET['delete'])) {
    $order_id = (int)$_GET['delete'];
    if($order_id > 0) {
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->execute(array($order_id));
        $_SESSION['success'] = 'Заказ удалён';
    }
    header('Location: admin_orders.php');
    exit;
}

// Подготовленный запрос с JOIN
$stmt = $pdo->query("
    SELECT o.*, u.username, p.name as product_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    JOIN products p ON o.product_id = p.id 
    ORDER BY o.order_date DESC
");
$orders = $stmt->fetchAll();
?>
<!-- HTML часть -->
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Управление заказами</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <nav>
        <a href="index.php" class="logo">🍔 FoodShop</a>
        <div class="nav-links">
            <a href="admin_panel.php">Назад</a>
            <a href="logout.php">Выйти</a>
        </div>
    </nav>
</header>
<div class="container">
    <h1>Все заказы</h1>
    <table class="orders-table">
        <thead>
            <tr><th>ID</th><th>Пользователь</th><th>Товар</th><th>Кол-во</th><th>Сумма</th><th>Дата</th><th>Действия</th></tr>
        </thead>
        <tbody>
            <?php foreach($orders as $order): ?>
                <tr>
                    <td><?php echo (int)$order['id']; ?></td>
                    <td><?php echo htmlspecialchars($order['username'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($order['product_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo (int)$order['quantity']; ?> шт.</td>
                    <td><?php echo number_format($order['total_price'], 2); ?> ₽</td>
                    <td><?php echo htmlspecialchars($order['order_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><a href="?delete=<?php echo (int)$order['id']; ?>" class="btn-danger" onclick="return confirm('Удалить заказ?')">Удалить</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>