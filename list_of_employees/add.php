<?php
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $salary = trim($_POST['salary'] ?? '');
    $status = $_POST['status'] ?? 'работает';

    if (empty($name)) {
        $error = 'ФИО сотрудника обязательно для заполнения';
    } elseif (empty($position)) {
        $error = 'Должность обязательна для заполнения';
    } elseif (!is_numeric($salary) || $salary < 0) {
        $error = 'Зарплата должна быть положительным числом';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO employees (name, position, salary, status) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $position, $salary, $status]);

            header('Location: index.php?success=Сотрудник успешно добавлен');
            exit();
        } catch (PDOException $e) {
            $error = 'Ошибка при добавлении сотрудника: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить сотрудника</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Добавить нового сотрудника</h1>
            <a href="index.php" class="btn">Назад к списку</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="name">ФИО сотрудника *</label>
                <input type="text" id="name" name="name" required
                    value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                    placeholder="Иванов Иван Иванович">
            </div>

            <div class="form-group">
                <label for="position">Должность *</label>
                <input type="text" id="position" name="position" required
                    value="<?php echo htmlspecialchars($_POST['position'] ?? ''); ?>"
                    placeholder="Менеджер по продажам">
            </div>

            <div class="form-group">
                <label for="salary">Зарплата (руб.) *</label>
                <input type="number" id="salary" name="salary" step="0.01" min="0" required
                    value="<?php echo htmlspecialchars($_POST['salary'] ?? ''); ?>"
                    placeholder="50000.00">
            </div>

            <div class="form-group">
                <label for="status">Статус *</label>
                <select id="status" name="status" class="status-select" required>
                    <option value="работает" selected>Работает</option>
                    <option value="отпуск">Отпуск</option>
                    <option value="больничный">Больничный</option>
                    <option value="декрет">Декрет</option>
                    <option value="уволен">Уволен</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Добавить сотрудника</button>
            <a href="index.php" class="btn">Отмена</a>
        </form>
    </div>
</body>

</html>