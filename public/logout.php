<?php

require_once __DIR__ . '/../config/bootstrap.php';

$authController = new AuthController($pdo);
$authController->logout();
