<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (!isLoggedIn()) {
    flash('error', 'Please log in to edit lost reports.');
    redirect('login.php');
}

$itemController = new ItemController($pdo);
$id = (int) ($_GET['id'] ?? 0);
$item = $itemController->getLostItemById($id);

if (!$item) {
    flash('error', 'Lost item not found.');
    redirect('lost.php');
}

if (($currentUser['id'] ?? null) !== $item['user_id']) {
    flash('error', 'You are not authorized to edit this report.');
    redirect('item.php?id=' . $id . '&type=lost');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        flash('error', 'Invalid form submission.');
    } elseif ($itemController->updateLost($id, $_POST, $_FILES['image'] ?? [])) {
        flash('success', 'Lost item updated successfully.');
        redirect('item.php?id=' . $id . '&type=lost');
    }
}

include __DIR__ . '/../views/partials/header.php';
include __DIR__ . '/../views/edit_lost.php';
include __DIR__ . '/../views/partials/footer.php';
