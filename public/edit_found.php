<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (!isLoggedIn()) {
    flash('error', 'Please log in to edit found reports.');
    redirect('login.php');
}

$itemController = new ItemController($pdo);
$id = (int) ($_GET['id'] ?? 0);
$item = $itemController->getFoundItemById($id);

if (!$item) {
    flash('error', 'Found item not found.');
    redirect('found.php');
}

if (($currentUser['id'] ?? null) !== $item['user_id']) {
    flash('error', 'You are not authorized to edit this report.');
    redirect('item.php?id=' . $id . '&type=found');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        flash('error', 'Invalid form submission.');
    } elseif ($itemController->updateFound($id, $_POST, $_FILES['image'] ?? [])) {
        flash('success', 'Found item updated successfully.');
        redirect('item.php?id=' . $id . '&type=found');
    }
}

include __DIR__ . '/../views/partials/header.php';
include __DIR__ . '/../views/edit_found.php';
include __DIR__ . '/../views/partials/footer.php';
