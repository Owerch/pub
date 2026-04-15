<?php
require_once 'db.php';
require_once 'check_admin.php';
requireAdmin();

$error = '';
$success = '';

$upload_dir = 'assets/uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    check_csrf_token(); // Проверяем токен
    
    $name = trim(htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8'));
    $description = trim(htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8'));
    $price = (float)$_POST['price'];
    $quantity = (int)$_POST['quantity'];
    
    if(empty($name)) {
        $error = 'Название товара обязательно';
    } elseif($price <= 0) {
        $error = 'Цена должна быть больше 0';
    } elseif($quantity < 0) {
        $error = 'Количество не может быть отрицательным';
    } else {
        $image = 'default.jpg';
        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = array('jpg', 'jpeg', 'png', 'gif');
            $filename = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if(in_array($ext, $allowed)) {
                $image = time() . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image);
            }
        }
        
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, quantity, image) VALUES (?, ?, ?, ?, ?)");
        if($stmt->execute(array($name, $description, $price, $quantity, $image))) {
            $_SESSION['success'] = 'Товар добавлен!';
            header('Location: admin_panel.php');
            exit;
        } else {
            $error = 'Ошибка добавления';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить товар</title>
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
<div class="form-container">
    <h2>Добавить товар</h2>
    <?php if($error): ?>
        <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <?php echo csrf_token_input(); ?>
        <div class="form-group">
            <label>Название</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Описание</label>
            <textarea name="description" rows="3"></textarea>
        </div>
        <div class="form-group">
            <label>Цена</label>
            <input type="number" step="0.01" name="price" required>
        </div>
        <div class="form-group">
            <label>Количество</label>
            <input type="number" name="quantity" required>
        </div>
        <div class="form-group">
            <label>Изображение</label>
            <input type="file" name="image" accept="image/*">
        </div>
        <button type="submit">Добавить</button>
    </form>
</div>
</body>
</html>