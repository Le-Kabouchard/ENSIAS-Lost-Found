<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (!isLoggedIn()) {
    flash('error', 'Please log in to report a found item.');
    redirect('login.php');
}

$itemController = new ItemController($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        flash('error', 'Invalid form submission.');
    } elseif ($itemController->createFound($_POST, $_FILES['image'] ?? [])) {
        redirect('found.php');
    }
}

include __DIR__ . '/../views/partials/header.php';
include __DIR__ . '/../views/report_found.php';
include __DIR__ . '/../views/partials/footer.php';
