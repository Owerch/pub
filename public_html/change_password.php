<?php
require_once 'db.php';
require_once 'check_admin.php';
requireLogin();

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    check_csrf_token(); // Проверяем токен
    
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];
    
    $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->execute(array($_SESSION['user_id']));
    $user = $stmt->fetch();
    
    if(!password_verify($old, $user['password_hash'])) {
        $error = 'Неверный текущий пароль';
    } elseif(strlen($new) < 6) {
        $error = 'Новый пароль должен быть минимум 6 символов';
    } elseif($new !== $confirm) {
        $error = 'Пароли не совпадают';
    } else {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $stmt->execute(array($hash, $_SESSION['user_id']));
        $success = 'Пароль успешно изменён!';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Смена пароля</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <nav>
        <a href="index.php" class="logo">🍔 FoodShop</a>
        <div class="nav-links">
            <a href="index.php">Главная</a>
            <a href="profile.php">Мои заказы</a>
            <a href="logout.php">Выйти</a>
        </div>
    </nav>
</header>
<div class="form-container">
    <h2>Смена пароля</h2>
    <?php if($error): ?>
        <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="success"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <form method="POST">
        <?php echo csrf_token_input(); ?>
        <div class="form-group">
            <label>Текущий пароль</label>
            <input type="password" name="old_password" required>
        </div>
        <div class="form-group">
            <label>Новый пароль (мин. 6 символов)</label>
            <input type="password" name="new_password" required>
        </div>
        <div class="form-group">
            <label>Подтверждение нового пароля</label>
            <input type="password" name="confirm_password" required>
        </div>
        <button type="submit">Изменить пароль</button>
    </form>
</div>
</body>
</html>