<?php
require_once 'config.php';


if (!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_GET['status'])) {
    header('Location: index.php');
    exit();
}

$id = (int)$_GET['id'];
$allowed_statuses = ['работает', 'отпуск', 'больничный', 'декрет', 'уволен'];
$status = in_array($_GET['status'], $allowed_statuses) ? $_GET['status'] : 'работает';

try {

    $stmt = $pdo->prepare("SELECT id FROM employees WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->fetch()) {

        $stmt = $pdo->prepare("UPDATE employees SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        
        header('Location: index.php?success=Статус сотрудника обновлен');
    } else {
        header('Location: index.php?error=Сотрудник не найден');
    }
    exit();
} catch (PDOException $e) {
    header('Location: index.php?error=Ошибка при обновлении статуса');
    exit();
}
?>