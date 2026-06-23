<?php

require_once __DIR__ . '/database.php';
require_once __DIR__ . '/helpers.php';

spl_autoload_register(function ($class) {
    $directories = [
        __DIR__ . '/../models/',
        __DIR__ . '/../controllers/',
    ];

    $candidates = [
        $class . '.php',
        strtolower($class) . '.php',
        preg_replace('/(?<!^)([A-Z])/', '_$1', $class) . '.php',
        strtolower(preg_replace('/(?<!^)([A-Z])/', '_$1', $class)) . '.php',
    ];

    foreach ($directories as $directory) {
        foreach ($candidates as $candidate) {
            $path = $directory . $candidate;
            if (file_exists($path)) {
                require_once $path;
                return;
            }
        }

        foreach (glob($directory . '*'. $class . '*.php') as $path) {
            if (file_exists($path)) {
                require_once $path;
                return;
            }
        }
    }
});

$pdo = getDatabaseConnection();
$currentUser = currentUser($pdo);

if ($currentUser) {
    $_SESSION['user_role'] = $currentUser['role'];
    
    // Enforce CNDP Consent check for all logged-in users
    $scriptName = basename($_SERVER['SCRIPT_NAME'] ?? '');
    if ((int)$currentUser['cndp_consent'] === 0 && !in_array($scriptName, ['consent.php', 'logout.php', 'privacy_policy.php', 'microsoft_callback.php'], true)) {
        redirect('consent.php');
    }
}
