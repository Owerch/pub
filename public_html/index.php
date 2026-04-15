<?php
require_once 'db.php';
require_once 'check_admin.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$totalStmt = $pdo->query("SELECT COUNT(*) FROM products");
$totalProducts = $totalStmt->fetchColumn();
$totalPages = (int)ceil($totalProducts / $limit);

if($page > $totalPages && $totalPages > 0) $page = $totalPages;

$stmt = $pdo->prepare("SELECT * FROM products ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Магазин продуктов</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <nav>
        <a href="index.php" class="logo">🍔 FoodShop</a>
        <div class="nav-links">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="profile.php">Мои заказы</a>
                <?php if(isAdmin()): ?>
                    <a href="admin_panel.php">Админ-панель</a>
                <?php endif; ?>
                <a href="change_password.php">Сменить пароль</a>
                <a href="logout.php">Выйти</a>
            <?php else: ?>
                <a href="login.php">Вход</a>
                <a href="register.php">Регистрация</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
<div class="container">
    <h1>Наши продукты</h1>
    
    <?php if(!isset($_SESSION['user_id'])): ?>
        <div class="error" style="background: #fff3cd; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
            ⚠️ Для покупки товаров необходимо <a href="login.php">войти</a> или <a href="register.php">зарегистрироваться</a>
        </div>
    <?php endif; ?>
    
    <?php if(isset($_SESSION['success'])): ?>
        <div class="success" style="background: #d4edda; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
            <?php echo htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <div class="products-grid">
        <?php foreach($products as $product): ?>
            <div class="product-card">
                <img src="assets/uploads/<?php echo htmlspecialchars($product['image'] ?: 'default.jpg', ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>">
                <div class="product-info">
                    <div class="product-title"><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="product-price"><?php echo number_format($product['price'], 2); ?> ₽</div>
                    <div class="product-quantity">В наличии: <?php echo (int)$product['quantity']; ?> шт.</div>
                    <p><?php echo htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if($product['quantity'] > 0): ?>
                            <form action="make-order.php" method="POST">
                                <?php echo csrf_token_input(); ?>
                                <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                                <input type="number" name="quantity" min="1" max="<?php echo (int)$product['quantity']; ?>" value="1" required>
                                <button type="submit">Купить</button>
                            </form>
                        <?php else: ?>
                            <button disabled style="background: #95a5a6;">Нет в наличии</button>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <?php if(isAdmin()): ?>
                        <div class="actions" style="margin-top: 10px;">
                            <a href="edit_item.php?id=<?php echo (int)$product['id']; ?>" class="btn-warning" style="padding: 5px 10px; text-decoration: none;">✏️ Изменить</a>
                            <a href="delete_item.php?id=<?php echo (int)$product['id']; ?>" class="btn-danger" style="padding: 5px 10px; text-decoration: none;" onclick="return confirm('Удалить товар?')">🗑️ Удалить</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <?php if($totalPages > 1): ?>
        <div class="pagination">
            <?php for($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?php echo (int)$i; ?>" class="<?php echo $i == $page ? 'active' : ''; ?>"><?php echo (int)$i; ?></a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>