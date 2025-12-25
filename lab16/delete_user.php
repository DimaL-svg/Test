<?php
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $userModel->deleteUser($id);
    header('Location: index.php');
    exit;
}
?>