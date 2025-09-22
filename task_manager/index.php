<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM tasks ORDER BY created_at DESC");
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Система управления задачами</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Система управления задачами</h1>
            <a href="add.php" class="btn">Добавить задачу</a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($tasks)): ?>
            <p>Нет задач</p>
        <?php else: ?>
            <table class="task-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Описание</th>
                        <th>Статус</th>
                        <th>Дата создания</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $task): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($task['id']); ?></td>
                            <td><?php echo htmlspecialchars($task['title']); ?></td>
                            <td><?php echo htmlspecialchars($task['description']); ?></td>
                            <td>
                                <span class="<?php echo $task['status'] === 'выполнена' ? 'status-completed' : 'status-pending'; ?>">
                                    <?php echo htmlspecialchars($task['status']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($task['created_at']); ?></td>
                            <td class="actions">
                                <?php if ($task['status'] === 'не выполнена'): ?>
                                    <a href="update_status.php?id=<?php echo $task['id']; ?>&status=выполнена" 
                                       class="btn btn-success">Выполнена</a>
                                <?php else: ?>
                                    <a href="update_status.php?id=<?php echo $task['id']; ?>&status=не выполнена" 
                                       class="btn btn-warning">Не выполнена</a>
                                <?php endif; ?>
                                <a href="edit.php?id=<?php echo $task['id']; ?>" class="btn">Редактировать</a>
                                <a href="delete.php?id=<?php echo $task['id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Вы уверены, что хотите удалить эту задачу?')">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>