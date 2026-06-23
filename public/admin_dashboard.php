<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (!isLoggedIn() || ($currentUser['role'] ?? '') !== 'admin') {
    flash('error', 'Administrator access required.');
    redirect('login.php');
}

$claimController = new ClaimController($pdo);
$pendingClaims = $claimController->getPendingClaims();
$users = User::findAll($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        flash('error', 'Invalid form submission.');
        redirect('admin_dashboard.php');
    }

    $claimId = (int) ($_POST['claim_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($claimId <= 0) {
        flash('error', 'Invalid claim selected.');
        redirect('admin_dashboard.php');
    }

    if ($action === 'approve' && $claimController->approveClaim($claimId, $currentUser['id'])) {
        flash('success', 'Claim approved and item marked as claimed.');
    } elseif ($action === 'reject' && $claimController->rejectClaim($claimId, $currentUser['id'])) {
        flash('success', 'Claim rejected.');
    } else {
        flash('error', 'Unable to process the claim.');
    }

    redirect('admin_dashboard.php');
}

include __DIR__ . '/../views/partials/header.php';
include __DIR__ . '/../views/admin/dashboard.php';
include __DIR__ . '/../views/partials/footer.php';
