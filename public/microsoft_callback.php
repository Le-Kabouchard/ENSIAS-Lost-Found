<?php

require_once __DIR__ . '/../config/bootstrap.php';

$ssoController = new MicrosoftAuthController($pdo);

if ($ssoController->handleCallback($_GET)) {
    // Refresh user context
    $user = currentUser($pdo);
    if ($user && (int)$user['cndp_consent'] === 0) {
        redirect('consent.php');
    } else {
        redirect('index.php');
    }
} else {
    redirect('login.php');
}
