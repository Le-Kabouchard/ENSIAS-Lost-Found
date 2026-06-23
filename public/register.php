<?php

require_once __DIR__ . '/../config/bootstrap.php';

$authController = new AuthController($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        flash('error', 'Invalid form submission.');
    } elseif ($authController->attemptRegister($_POST)) {
        redirect('login.php');
    }
}

include __DIR__ . '/../views/partials/header.php';
include __DIR__ . '/../views/auth/register.php';
include __DIR__ . '/../views/partials/footer.php';
