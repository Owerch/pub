<?php
require_once 'db.php';
require_once 'check_admin.php';
requireAdmin();

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute(array($id));
$product = $stmt->fetch();

if(!$product) {
    header('Location: index.php');
    exit;
}

$upload_dir = 'assets/uploads/';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    check_csrf_token(); // Проверяем токен
    
    $name = trim(htmlspecialchars($_POST['name'], ENT_QUOTES, 'UTF-8'));
    $description = trim(htmlspecialchars($_POST['description'], ENT_QUOTES, 'UTF-8'));
    $price = (float)$_POST['price'];
    $quantity = (int)$_POST['quantity'];
    $image = $product['image'];
    
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = array('jpg', 'jpeg', 'png', 'gif');
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if(in_array($ext, $allowed)) {
            $image = time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image);
        }
    }
    
    $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, quantity=?, image=? WHERE id=?");
    $stmt->execute(array($name, $description, $price, $quantity, $image, $id));
    $_SESSION['success'] = 'Товар обновлён!';
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать товар</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <nav>
        <a href="index.php" class="logo">🍔 FoodShop</a>
    </nav>
</header>
<div class="form-container">
    <h2>Редактировать товар</h2>
    <form method="POST" enctype="multipart/form-data">
        <?php echo csrf_token_input(); ?>
        <div class="form-group">
            <label>Название</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
        </div>
        <div class="form-group">
            <label>Описание</label>
            <textarea name="description" rows="3"><?php echo htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8'); ?></textarea>
        </div>
        <div class="form-group">
            <label>Цена</label>
            <input type="number" step="0.01" name="price" value="<?php echo (float)$product['price']; ?>" required>
        </div>
        <div class="form-group">
            <label>Количество</label>
            <input type="number" name="quantity" value="<?php echo (int)$product['quantity']; ?>" required>
        </div>
        <div class="form-group">
            <label>Новое изображение (оставь пустым, чтобы не менять)</label>
            <input type="file" name="image" accept="image/*">
        </div>
        <button type="submit">Сохранить</button>
        <a href="index.php" style="margin-left: 10px;">Отмена</a>
    </form>
</div>
</body>
</html>