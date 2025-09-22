<?php
require_once 'config.php';


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = (int)$_GET['id'];

try {

    $stmt = $pdo->prepare("SELECT id FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->fetch()) {

        $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        
        header('Location: index.php?success=Задача успешно удалена');
    } else {
        header('Location: index.php?error=Задача не найдена');
    }
    exit();
} catch (PDOException $e) {
    header('Location: index.php?error=Ошибка при удалении задачи');
    exit();
}
?>