<?php

require_once __DIR__ . '/../config/bootstrap.php';

$itemController = new ItemController($pdo);
$id = (int) ($_GET['id'] ?? 0);

$type = $_GET['type'] ?? null;

if ($type === 'lost') {
    $item = $itemController->getLostItemById($id);
    $itemType = 'lost';
} elseif ($type === 'found') {
    $item = $itemController->getFoundItemById($id);
    $itemType = 'found';
} else {
    $item = $itemController->getLostItemById($id);
    $itemType = 'lost';

    if (!$item) {
        $item = $itemController->getFoundItemById($id);
        $itemType = 'found';
    }
}


if (!$item) {
    flash('error', 'Item not found.');
    redirect('index.php');
}

$claimController = new ClaimController($pdo);
$claims = [];
$canClaim = false;
$hasPendingClaim = false;

if ($itemType === 'found') {
    $claims = $claimController->getClaimsByFoundItem($item['id']);
    if (isLoggedIn() && ($currentUser['id'] ?? null) !== $item['user_id'] && $item['status'] === 'open') {
        $hasPendingClaim = $claimController->userHasPendingClaim($item['id'], $currentUser['id']);
        $canClaim = !$hasPendingClaim;
    }
}

include __DIR__ . '/../views/partials/header.php';
include __DIR__ . '/../views/item_detail.php';
include __DIR__ . '/../views/partials/footer.php';
