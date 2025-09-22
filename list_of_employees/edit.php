<?php
require_once 'config.php';


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = (int)$_GET['id'];
$error = '';


try {
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->execute([$id]);
    $employee = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$employee) {
        header('Location: index.php?error=Сотрудник не найден');
        exit();
    }
} catch (PDOException $e) {
    $error = 'Ошибка при получении данных сотрудника: ' . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $salary = trim($_POST['salary'] ?? '');

    if (empty($name)) {
        $error = 'ФИО сотрудника обязательно для заполнения';
    } elseif (empty($position)) {
        $error = 'Должность обязательна для заполнения';
    } elseif (!is_numeric($salary) || $salary < 0) {
        $error = 'Зарплата должна быть положительным числом';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE employees SET name = ?, position = ?, salary = ? WHERE id = ?");
            $stmt->execute([$name, $position, $salary, $id]);
            
            header('Location: index.php?success=Данные сотрудника успешно обновлены');
            exit();
        } catch (PDOException $e) {
            $error = 'Ошибка при обновлении данных сотрудника: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать сотрудника</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Редактировать данные сотрудника</h1>
            <a href="index.php" class="btn">Назад к списку</a>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="name">ФИО сотрудника *</label>
                <input type="text" id="name" name="name" required 
                       value="<?php echo htmlspecialchars($employee['name']); ?>">
            </div>

            <div class="form-group">
                <label for="position">Должность *</label>
                <input type="text" id="position" name="position" required 
                       value="<?php echo htmlspecialchars($employee['position']); ?>">
            </div>

            <div class="form-group">
                <label for="salary">Зарплата (руб.) *</label>
                <input type="number" id="salary" name="salary" step="0.01" min="0" required 
                       value="<?php echo htmlspecialchars($employee['salary']); ?>">
            </div>

            <button type="submit" class="btn btn-success">Сохранить изменения</button>
            <a href="index.php" class="btn">Отмена</a>
        </form>
    </div>
</body>
</html>