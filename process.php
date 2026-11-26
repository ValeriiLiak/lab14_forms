<?php
declare(strict_types=1);

$errors = [];
$name = '';
$email = '';
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($isPost) {
    // Отримання даних; якщо ключа немає – порожній рядок
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Валідація імені
    if ($name === '') {
        $errors[] = "Поле «Ім'я» не може бути порожнім.";
    }

    // Валідація email
    if ($email === '') {
        $errors[] = "Поле «Email» не може бути порожнім.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email має некоректний формат.";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат обробки форми</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="card">
    <h1>Результат</h1>
    <?php if (!$isPost): ?>
        <p>Форму не було надіслано. Перейдіть на <a href="form.html">сторінку з формою</a>.</p>
    <?php elseif ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <a class="back" href="form.html">← Повернутися до форми</a>
    <?php else: ?>
        <div class="success">
            Дякуємо, <b><?= htmlspecialchars($name) ?></b>! Ваш email
            <b><?= htmlspecialchars($email) ?></b> успішно збережено.
        </div>
        <a class="back" href="form.html">← Повернутися до форми</a>
    <?php endif; ?>
</div>
</body>
</html>
