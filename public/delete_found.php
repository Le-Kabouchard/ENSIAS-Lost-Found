<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (!isLoggedIn()) {
    flash('error', 'Please log in to delete found reports.');
    redirect('login.php');
}

$id = (int) ($_GET['id'] ?? 0);
$itemController = new ItemController($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('item.php?id=' . $id . '&type=found');
}

if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
    flash('error', 'Invalid form submission.');
    redirect('item.php?id=' . $id . '&type=found');
}

if ($itemController->deleteFound($id)) {
    flash('success', 'Found item deleted successfully.');
    redirect('found.php');
}
redirect('item.php?id=' . $id . '&type=found');
