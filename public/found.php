<?php

require_once __DIR__ . '/../config/bootstrap.php';

$search = trim($_GET['q'] ?? '');
$itemController = new ItemController($pdo);
$foundItems = $itemController->getFoundItems($search);

include __DIR__ . '/../views/partials/header.php';
include __DIR__ . '/../views/found_list.php';
include __DIR__ . '/../views/partials/footer.php';
