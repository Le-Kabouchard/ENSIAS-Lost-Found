<?php

require_once __DIR__ . '/../config/bootstrap.php';

$authController = new AuthController($pdo);
$resetUrl = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        flash('error', 'Invalid form submission.');
        redirect('password_reset_request.php');
    }

    $resetUrl = $authController->requestPasswordReset($_POST);
}

include __DIR__ . '/../views/partials/header.php';
include __DIR__ . '/../views/auth/reset_request.php';
include __DIR__ . '/../views/partials/footer.php';
