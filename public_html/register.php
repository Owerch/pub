<?php
require_once 'db.php';

if(isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    check_csrf_token(); // Проверяем токен
    
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    
    if(empty($username) || empty($email) || empty($password)) {
        $error = 'Заполните все поля';
    } elseif($password !== $confirm) {
        $error = 'Пароли не совпадают';
    } elseif(strlen($password) < 6) {
        $error = 'Пароль должен быть минимум 6 символов';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute(array($username, $email));
        if($stmt->fetch()) {
            $error = 'Пользователь с таким именем или email уже существует';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
            if($stmt->execute(array($username, $email, $hash))) {
                $success = 'Регистрация успешна! <a href="login.php">Войти</a>';
            } else {
                $error = 'Ошибка регистрации';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <nav>
        <a href="index.php" class="logo">🍔 FoodShop</a>
    </nav>
</header>
<div class="form-container">
    <h2>Регистрация</h2>
    <?php if($error): ?>
        <div class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="success"><?php echo $success; ?></div>
    <?php endif; ?>
    <form method="POST">
        <?php echo csrf_token_input(); ?>
        <div class="form-group">
            <label>Имя пользователя</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Пароль (мин. 6 символов)</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Подтверждение пароля</label>
            <input type="password" name="confirm_password" required>
        </div>
        <button type="submit">Зарегистрироваться</button>
        <p style="margin-top: 15px;">Уже есть аккаунт? <a href="login.php">Войти</a></p>
    </form>
</div>
</body>
</html>