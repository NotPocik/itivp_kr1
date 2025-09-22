<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM employees ORDER BY created_at DESC");
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Система учета сотрудников</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Система учета сотрудников</h1>
            <a href="add.php" class="btn">Добавить сотрудника</a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (empty($employees)): ?>
            <p>Нет сотрудников. <a href="add.php">Добавить первого сотрудника</a></p>
        <?php else: ?>
            <table class="task-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ФИО</th>
                        <th>Должность</th>
                        <th>Зарплата</th>
                        <th>Статус</th>
                        <th>Дата добавления</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employees as $employee): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($employee['id']); ?></td>
                            <td><?php echo htmlspecialchars($employee['name']); ?></td>
                            <td><?php echo htmlspecialchars($employee['position']); ?></td>
                            <td><?php echo number_format($employee['salary'], 2, ',', ' '); ?> BYN</td>
                            <td>
                                <span class="status-<?php echo htmlspecialchars($employee['status']); ?>">
                                    <?php echo htmlspecialchars($employee['status']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($employee['created_at']); ?></td>
                            <td class="actions">
                                <div class="status-actions">
                                    <select onchange="updateStatus(<?php echo $employee['id']; ?>, this.value)" 
                                            class="status-select">
                                        <option value="работает" <?php echo $employee['status'] == 'работает' ? 'selected' : ''; ?>>Работает</option>
                                        <option value="отпуск" <?php echo $employee['status'] == 'отпуск' ? 'selected' : ''; ?>>Отпуск</option>
                                        <option value="больничный" <?php echo $employee['status'] == 'больничный' ? 'selected' : ''; ?>>Больничный</option>
                                        <option value="декрет" <?php echo $employee['status'] == 'декрет' ? 'selected' : ''; ?>>Декрет</option>
                                        <option value="уволен" <?php echo $employee['status'] == 'уволен' ? 'selected' : ''; ?>>Уволен</option>
                                    </select>
                                </div>
                                <a href="edit.php?id=<?php echo $employee['id']; ?>" class="btn">Редактировать</a>
                                <a href="delete.php?id=<?php echo $employee['id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Вы уверены, что хотите удалить этого сотрудника?')">Удалить</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>
    </div>

    <script>
    function updateStatus(employeeId, newStatus) {
        if (confirm('Изменить статус сотрудника?')) {
            window.location.href = 'update_status.php?id=' + employeeId + '&status=' + newStatus;
        }
    }
    </script>
</body>
</html>