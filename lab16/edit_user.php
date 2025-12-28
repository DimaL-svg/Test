<?php
require_once __DIR__ . '/UserModel.php';

$userModel = new UserModel();

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];
$user = $userModel->getUserById($id);

if (!$user) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    if ($name && $email) {
        $userModel->updateUser($id, $name, $email);
        header('Location: index.php');
        exit;
    } else {
        $error = "Всі поля обов'язкові";
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагувати користувача</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

</div>
</body>
</html>
