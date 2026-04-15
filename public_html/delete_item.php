<?php
require_once 'db.php';
require_once 'check_admin.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = 'Товар удалён';
}

header('Location: index.php');
exit;
?>