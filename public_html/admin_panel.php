<?php
require_once 'db.php';
require_once 'check_admin.php';
requireAdmin();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <nav>
        <a href="index.php" class="logo">🍔 FoodShop</a>
        <div class="nav-links">
            <a href="index.php">Главная</a>
            <a href="admin_panel.php">Панель</a>
            <a href="admin_orders.php">Заказы</a>
            <a href="add_item.php">Добавить товар</a>
            <a href="change_password.php">Сменить пароль</a>
            <a href="logout.php">Выйти</a>
        </div>
    </nav>
</header>
<div class="container">
    <h1>Админ-панель</h1>
    
    <?php if(isset($_SESSION['success'])): ?>
        <div class="success" style="background: #d4edda; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
            <?php echo htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8'); ?>
            <?php unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px;">
        <div class="product-card" style="padding: 20px; text-align: center;">
            <h3>📦 Управление товарами</h3>
            <p>Добавляй, редактируй и удаляй товары</p>
            <a href="add_item.php" class="btn">Добавить товар</a>
        </div>
        <div class="product-card" style="padding: 20px; text-align: center;">
            <h3>📋 Заказы</h3>
            <p>Просмотр и удаление заказов</p>
            <a href="admin_orders.php" class="btn">Перейти к заказам</a>
        </div>
    </div>
</div>
</body>
</html>