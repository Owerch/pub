<?php
$host = 'localhost';
$dbname = 'g961228r_nomnom';
$username = 'g961228r_nomnom';
$password = 'Nomnom900';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password,
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        )
    );
    session_start();
    
    // Генерация CSRF-токена если его нет
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
} catch(PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}

// Функция для вывода поля с токеном
function csrf_token_input() {
    return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}

// Функция для проверки токена
function check_csrf_token() {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('CSRF-атака! Запрос отклонён.');
    }
}
?>