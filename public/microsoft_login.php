<?php

require_once __DIR__ . '/../config/bootstrap.php';

$ssoController = new MicrosoftAuthController($pdo);
$loginUrl = $ssoController->getLoginUrl();

redirect($loginUrl);
