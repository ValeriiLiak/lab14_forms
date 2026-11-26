<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Respect\Validation\Validator as v;

$errors = [];
$name = '';
$email = '';
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($isPost) {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Валідація за допомогою бібліотеки Respect\Validation
    if (!v::stringType()->notEmpty()->validate($name)) {
        $errors[] = "Поле «Ім'я» не може бути порожнім.";
    }

    if (!v::stringType()->notEmpty()->validate($email)) {
        $errors[] = "Поле «Email» не може бути порожнім.";
    } elseif (!v::email()->validate($email)) {
        $errors[] = "Email має некоректний формат.";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат обробки форми (Respect\Validation)</title>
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
