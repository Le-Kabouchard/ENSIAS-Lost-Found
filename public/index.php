<?php

require_once __DIR__ . '/../config/bootstrap.php';

$itemController = new ItemController($pdo);
$lostItems = $itemController->getLostItems();
$foundItems = $itemController->getFoundItems();

$latestItems = [];
foreach ($lostItems as $item) {
    $item['type'] = 'lost';
    $latestItems[] = $item;
}

foreach ($foundItems as $item) {
    $item['type'] = 'found';
    $latestItems[] = $item;
}

usort($latestItems, fn ($a, $b) => strtotime($b['created_at']) <=> strtotime($a['created_at']));
$latestItems = array_slice($latestItems, 0, 6);

include __DIR__ . '/../views/partials/header.php';
include __DIR__ . '/../views/home.php';
include __DIR__ . '/../views/partials/footer.php';
