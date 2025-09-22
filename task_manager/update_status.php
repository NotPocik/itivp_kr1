<?php
require_once 'config.php';


if (!isset($_GET['id']) || !is_numeric($_GET['id']) || !isset($_GET['status'])) {
    header('Location: index.php');
    exit();
}

$id = (int)$_GET['id'];
$status = $_GET['status'] === 'выполнена' ? 'выполнена' : 'не выполнена';

try {

    $stmt = $pdo->prepare("SELECT id FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
    
    if ($stmt->fetch()) {

        $stmt = $pdo->prepare("UPDATE tasks SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        
        header('Location: index.php?success=Статус задачи обновлен');
    } else {
        header('Location: index.php?error=Задача не найдена');
    }
    exit();
} catch (PDOException $e) {
    header('Location: index.php?error=Ошибка при обновлении статуса');
    exit();
}
?>