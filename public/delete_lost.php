<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (!isLoggedIn()) {
    flash('error', 'Please log in to delete lost reports.');
    redirect('login.php');
}

$id = (int) ($_GET['id'] ?? 0);
$itemController = new ItemController($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('item.php?id=' . $id . '&type=lost');
}

if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
    flash('error', 'Invalid form submission.');
    redirect('item.php?id=' . $id . '&type=lost');
}

if ($itemController->deleteLost($id)) {
    flash('success', 'Lost item deleted successfully.');
    redirect('lost.php');
}
redirect('item.php?id=' . $id . '&type=lost');
