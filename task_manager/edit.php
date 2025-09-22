<?php
require_once 'config.php';


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = (int)$_GET['id'];
$error = '';


try {
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
    $task = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$task) {
        header('Location: index.php');
        exit();
    }
} catch (PDOException $e) {
    $error = 'Ошибка при получении задачи: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

 
    if (empty($title)) {
        $error = 'Название задачи обязательно для заполнения';
    } elseif (strlen($title) > 255) {
        $error = 'Название задачи не должно превышать 255 символов';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE tasks SET title = ?, description = ? WHERE id = ?");
            $stmt->execute([$title, $description, $id]);
            
            header('Location: index.php?success=Задача успешно обновлена');
            exit();
        } catch (PDOException $e) {
            $error = 'Ошибка при обновлении задачи: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать задачу</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Редактировать задачу</h1>
            <a href="index.php" class="btn">Назад к списку</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="title">Название задачи *</label>
                <input type="text" id="title" name="title" required 
                       value="<?php echo htmlspecialchars($task['title']); ?>">
            </div>

            <div class="form-group">
                <label for="description">Описание задачи</label>
                <textarea id="description" name="description"><?php echo htmlspecialchars($task['description']); ?></textarea>
            </div>

            <button type="submit" class="btn btn-success">Сохранить изменения</button>
            <a href="index.php" class="btn">Отмена</a>
        </form>
    </div>
</body>
</html>