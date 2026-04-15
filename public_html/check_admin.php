<?php
require_once 'db.php';

function isAdmin() {
    if (!isset($_SESSION['user_id'])) {
        return false;
    }
    
    global $pdo;
    // Подготовленный запрос
    $stmt = $pdo->prepare("SELECT is_admin FROM users WHERE id = ?");
    $stmt->execute(array((int)$_SESSION['user_id']));
    $user = $stmt->fetch();
    
    return $user && (int)$user['is_admin'] === 1;
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: index.php');
        exit;
    }
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}
?>