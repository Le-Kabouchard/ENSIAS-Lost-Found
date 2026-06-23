<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user = currentUser($pdo);
if (!$user) {
    redirect('logout.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid form submission.';
    } else {
        $consent = isset($_POST['cndp_consent']) ? 1 : 0;
        
        // Retrieve and validate role if it is editable (needed for new SSO logins)
        $role = trim($_POST['role'] ?? '');
        if ($role !== '') {
            if (!in_array($role, ['student', 'professor'], true)) {
                $role = 'student';
            }
        } else {
            $role = $user['role']; // fallback to existing
        }

        if ($consent === 0) {
            $error = 'You must accept the CNDP Privacy Policy to use this application.';
        } else {
            // Update user consent and role
            $stmt = $pdo->prepare('UPDATE users SET cndp_consent = 1, role = :role WHERE id = :id');
            $success = $stmt->execute([
                'role' => $role,
                'id' => $user['id']
            ]);

            if ($success) {
                $_SESSION['user_role'] = $role;
                flash('success', 'Your consent has been recorded. Welcome to ENSIAS Lost & Found!');
                redirect('index.php');
            } else {
                $error = 'Unable to save your settings. Please try again.';
            }
        }
    }
}

// Show onboarding role selection if this is an SSO user who currently has a default role (or we can always show it if they need to consent)
$showRoleSelection = !empty($user['sso_provider']) && ($user['cndp_consent'] == 0);

include __DIR__ . '/../views/partials/header.php';
include __DIR__ . '/../views/consent.php';
include __DIR__ . '/../views/partials/footer.php';
