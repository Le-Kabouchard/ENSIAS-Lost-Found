<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (!isLoggedIn()) {
    flash('error', 'Please log in to claim an item.');
    redirect('login.php');
}

$itemController = new ItemController($pdo);
$claimController = new ClaimController($pdo);

$id = (int) ($_GET['id'] ?? 0);
$item = $itemController->getFoundItemById($id);

if (!$item) {
    flash('error', 'Found item not found.');
    redirect('found.php');
}

if ($item['user_id'] === $currentUser['id']) {
    flash('error', 'You cannot claim an item you reported.');
    redirect('item.php?id=' . $id . '&type=found');
}

if ($item['status'] !== 'open') {
    flash('error', 'This item is no longer available for claims.');
    redirect('item.php?id=' . $id . '&type=found');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        flash('error', 'Invalid form submission.');
        redirect('claim_found.php?id=' . $id);
    }

    $note = trim($_POST['note'] ?? '');

    if ($note === '') {
        flash('error', 'Please explain why the item belongs to you.');
    } elseif ($claimController->createClaim($id, $currentUser['id'], $note)) {
        flash('success', 'Claim submitted successfully. An admin will review it soon.');
        redirect('item.php?id=' . $id . '&type=found');
    }
}

include __DIR__ . '/../views/partials/header.php';
include __DIR__ . '/../views/claim_form.php';
include __DIR__ . '/../views/partials/footer.php';
