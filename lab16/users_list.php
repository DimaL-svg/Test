<?php
require_once 'UserModel.php';

$userClass = new User($pdo);
$users = $userClass->getAllUsers();
?>

<h2>Список користувачів</h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Ім'я</th>
        <th>Email</th>
        <th>Вік</th>
        <th>Дії</th>
    </tr>
    <?php foreach($users as $u): ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?= $u['name'] ?></td>
        <td><?= $u['email'] ?></td>
        <td><?= $u['age'] ?></td>
        <td>
            <a href="edit_user.php?id=<?= $u['id'] ?>">Редагувати</a> |
            <a href="delete_user.php?id=<?= $u['id'] ?>" onclick="return confirm('Видалити цього користувача?')">Видалити</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
