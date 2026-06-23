<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (!isLoggedIn()) {
    flash('error', 'Please log in to access your profile.');
    redirect('login.php');
}

$userId = $currentUser['id'];
$itemController = new ItemController($pdo);
$claimController = new ClaimController($pdo);
$lostItems = $itemController->getUserLostItems($userId);
$foundItems = $itemController->getUserFoundItems($userId);
$claims = $claimController->getClaimsForUser($userId);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        flash('error', 'Invalid form submission.');
        redirect('profile.php');
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($name === '' || $email === '') {
            flash('error', 'Please fill in all profile fields.');
            redirect('profile.php');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please enter a valid email address.');
            redirect('profile.php');
        }

        if (User::emailExistsForOther($pdo, $email, $userId)) {
            flash('error', 'That email is already registered to another account.');
            redirect('profile.php');
        }

        // Handle optional profile image upload
        $imageFilename = $currentUser['image'] ?? null;
        if (!empty($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                flash('error', 'Unable to upload profile image.');
                redirect('profile.php');
            }

            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

            if (!in_array($extension, $allowed, true)) {
                flash('error', 'Only JPG, PNG and GIF image types are allowed for profile photos.');
                redirect('profile.php');
            }

            $newFilename = 'user_' . $userId . '_' . uniqid() . '.' . $extension;
            $destination = __DIR__ . '/../public/uploads/' . $newFilename;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                flash('error', 'Unable to save uploaded profile image.');
                redirect('profile.php');
            }

            // Remove old uploaded image if present
            if (!empty($currentUser['image']) && file_exists(__DIR__ . '/../public/uploads/' . $currentUser['image'])) {
                @unlink(__DIR__ . '/../public/uploads/' . $currentUser['image']);
            }

            $imageFilename = $newFilename;
        }

        if (User::updateProfile($pdo, $userId, $name, $email, $imageFilename)) {
            flash('success', 'Your profile has been updated.');
            redirect('profile.php');
        }

        flash('error', 'Unable to update profile.');
        redirect('profile.php');
    }

    if ($action === 'change_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            flash('error', 'Please fill in all password fields.');
            redirect('profile.php');
        }

        if ($newPassword !== $confirmPassword) {
            flash('error', 'New passwords do not match.');
            redirect('profile.php');
        }

        if (!password_verify($currentPassword, $currentUser['password'])) {
            flash('error', 'Current password is incorrect.');
            redirect('profile.php');
        }

        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

        if (User::updatePassword($pdo, $userId, $passwordHash)) {
            flash('success', 'Your password has been updated.');
            redirect('profile.php');
        }

        flash('error', 'Unable to update your password.');
        redirect('profile.php');
    }

    if ($action === 'export_data') {
        // Construct the CNDP data portability package
        $dataExport = [
            'exported_at' => date('Y-m-d H:i:s'),
            'regulatory_compliance' => 'Loi marocaine n° 09-08 (CNDP)',
            'data_controller' => 'ENSIAS Lost & Found Administration',
            'user' => [
                'name' => $currentUser['name'],
                'email' => $currentUser['email'],
                'role' => $currentUser['role'],
                'sso_provider' => $currentUser['sso_provider'] ?? 'None',
                'created_at' => $currentUser['created_at']
            ],
            'reported_lost_items' => array_map(function($item) {
                return [
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'category' => $item['category'],
                    'date_lost' => $item['date_lost'],
                    'location' => $item['location'],
                    'status' => $item['status'],
                    'created_at' => $item['created_at']
                ];
            }, $lostItems),
            'reported_found_items' => array_map(function($item) {
                return [
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'category' => $item['category'],
                    'date_found' => $item['date_found'],
                    'location' => $item['location'],
                    'status' => $item['status'],
                    'created_at' => $item['created_at']
                ];
            }, $foundItems),
            'claims' => array_map(function($claim) {
                return [
                    'item_title' => $claim['item_title'],
                    'note' => $claim['note'],
                    'status' => $claim['status'],
                    'created_at' => $claim['created_at']
                ];
            }, $claims)
        ];

        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="cndp_data_export_' . $userId . '.json"');
        echo json_encode($dataExport, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($action === 'withdraw_consent') {
        // Withdraw CNDP consent - deactivate account
        $stmt = $pdo->prepare('UPDATE users SET cndp_consent = 0 WHERE id = :id');
        $stmt->execute(['id' => $userId]);

        // Destroy session and log out
        session_unset();
        session_destroy();
        session_start();
        flash('success', 'Votre consentement a été retiré avec succès. Votre compte est maintenant désactivé conformément à la loi 09-08.');
        redirect('index.php');
    }

    if ($action === 'delete_account') {
        // Delete user's profile image if it exists
        if (!empty($currentUser['image'])) {
            $userImagePath = __DIR__ . '/../public/uploads/' . $currentUser['image'];
            if (file_exists($userImagePath)) {
                @unlink($userImagePath);
            }
        }

        // Delete all images associated with the user's lost reports
        foreach ($lostItems as $item) {
            if (!empty($item['image'])) {
                $itemImagePath = __DIR__ . '/../public/uploads/' . $item['image'];
                if (file_exists($itemImagePath)) {
                    @unlink($itemImagePath);
                }
            }
        }

        // Delete all images associated with the user's found reports
        foreach ($foundItems as $item) {
            if (!empty($item['image'])) {
                $itemImagePath = __DIR__ . '/../public/uploads/' . $item['image'];
                if (file_exists($itemImagePath)) {
                    @unlink($itemImagePath);
                }
            }
        }

        // Delete the user from the database. ON DELETE CASCADE will handle references in lost_items, found_items, claims, etc.
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $userId]);

        // Log out
        session_unset();
        session_destroy();
        session_start();
        flash('success', 'Votre compte et toutes vos données personnelles ont été supprimés définitivement de nos serveurs en conformité avec la loi 09-08 (droit à l\'oubli).');
        redirect('index.php');
    }
}

$currentUser = User::findById($pdo, $userId);

include __DIR__ . '/../views/partials/header.php';
include __DIR__ . '/../views/profile.php';
include __DIR__ . '/../views/partials/footer.php';
