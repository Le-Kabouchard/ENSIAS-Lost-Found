<?php

require_once __DIR__ . '/../config/bootstrap.php';

$authController = new AuthController($pdo);
$token = trim($_GET['token'] ?? '');

if ($token === '') {
    flash('error', 'Password reset token is missing.');
    redirect('password_reset_request.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        flash('error', 'Invalid form submission.');
        redirect('password_reset.php?token=' . urlencode($token));
    }

    if ($authController->resetPassword($token, $_POST)) {
        redirect('login.php');
    }
}

include __DIR__ . '/../views/partials/header.php';
include __DIR__ . '/../views/auth/reset_password.php';
include __DIR__ . '/../views/partials/footer.php';
