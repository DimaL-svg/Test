<?php
require_once 'models/User.php';

$userModel = new UserModel();
$users = $userModel->getAllUsers();
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Список користувачів</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Список користувачів</h1>
    <a class="add-button" href="add_user.php">Додати користувача</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Ім'я</th>
            <th>Email</th>
            <th>Дії</th>
        </tr>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['name']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td>
                <a class="edit" href="edit_user.php?id=<?= $user['id'] ?>">Редагувати</a>
                <a class="delete" href="?delete=<?= $user['id'] ?>" onclick="return confirm('Видалити користувача?')">Видалити</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>
