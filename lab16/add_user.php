<?php
require_once __DIR__ . '/UserModel.php';
$userModel = new UserModel();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';

    if ($name && $email) {
        $userModel->addUser($name, $email);
        header('Location: index.php'); 
        exit;
    } else {
        $error = "Заповніть усі поля!";
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Додати користувача</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Додати користувача</h1>
    <?php if (!empty($error)) : ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form action="" method="post">
        <label>Ім'я:</label>
        <input type="text" name="name" required>
        <label>Email:</label>
        <input type="email" name="email" required>
        <button type="submit">Додати</button>
    </form>
    <p><a href="index.php">Повернутися до списку користувачів</a></p>
</div>
</body>
</html>

