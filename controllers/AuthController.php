<?php

class AuthController extends BaseModel
{
    public function attemptLogin(array $data): bool
    {
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';

        if ($email === '' || $password === '') {
            flash('error', 'Please enter both email and password.');
            return false;
        }

        $user = User::findByEmail($this->pdo, $email);

        if (!$user || !password_verify($password, $user['password'])) {
            flash('error', 'Email or password is incorrect.');
            return false;
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        flash('success', 'You are now logged in.');

        return true;
    }

    public function attemptRegister(array $data): bool
    {
        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $confirmPassword = $data['confirm_password'] ?? '';
        $role = strtolower(trim($data['role'] ?? 'student'));

        if ($name === '' || $email === '' || $password === '' || $confirmPassword === '') {
            flash('error', 'Please fill in all fields.');
            return false;
        }

        if (empty($data['cndp_consent'])) {
            flash('error', 'You must accept the CNDP Privacy Policy to register.');
            return false;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please enter a valid email address.');
            return false;
        }

        if ($password !== $confirmPassword) {
            flash('error', 'Passwords do not match.');
            return false;
        }

        // Validate role
        if (!in_array($role, ['student', 'professor', 'admin'], true)) {
            $role = 'student';
        }

        // If registering an admin account, require admin access code
        if ($role === 'admin') {
            $adminCode = trim((string)($data['admin_code'] ?? ''));
            $configAdmin = require_once __DIR__ . '/../config/admin.php';
            $expectedAdminCode = (string)($configAdmin['admin_access_code'] ?? '');

            if ($expectedAdminCode === '' || $adminCode === '' || !hash_equals($expectedAdminCode, $adminCode)) {
                flash('error', 'Invalid admin access code.');
                return false;
            }
        }

        if (User::emailExists($this->pdo, $email)) {
            flash('error', 'That email is already registered.');
            return false;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        if (!User::create($this->pdo, $name, $email, $passwordHash, $role)) {
            flash('error', 'Registration failed. Please try again later.');
            return false;
        }

        flash('success', 'Registration complete. Please log in.');
        return true;
    }

    public function requestPasswordReset(array $data): ?string
    {
        $email = trim($data['email'] ?? '');

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Please enter a valid email address.');
            return null;
        }

        $user = User::findByEmail($this->pdo, $email);

        if (!$user) {
            flash('success', 'If that email is registered, a reset link has been generated.');
            return null;
        }

        $passwordReset = new PasswordReset($this->pdo);
        $token = $passwordReset->createToken($email);

        if (!$token) {
            flash('error', 'Unable to generate password reset token.');
            return null;
        }

        flash('success', 'A password reset link has been generated.');
        return 'password_reset.php?token=' . urlencode($token);
    }

    public function resetPassword(string $token, array $data): bool
    {
        $password = $data['password'] ?? '';
        $confirmPassword = $data['confirm_password'] ?? '';

        if ($password === '' || $confirmPassword === '') {
            flash('error', 'Please fill in both password fields.');
            return false;
        }

        if ($password !== $confirmPassword) {
            flash('error', 'Passwords do not match.');
            return false;
        }

        $passwordReset = new PasswordReset($this->pdo);
        $resetRecord = $passwordReset->findByToken($token);

        if (!$resetRecord) {
            flash('error', 'This password reset link is invalid or has expired.');
            return false;
        }

        $user = User::findByEmail($this->pdo, $resetRecord['email']);

        if (!$user) {
            flash('error', 'Unable to find the account for this reset link.');
            return false;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        if (!User::updatePassword($this->pdo, $user['id'], $passwordHash)) {
            flash('error', 'Unable to update your password. Please try again.');
            return false;
        }

        $passwordReset->markUsed((int) $resetRecord['id']);
        flash('success', 'Your password has been reset. You may now log in.');
        return true;
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        session_start();
        flash('success', 'You have been logged out.');
        redirect('login.php');
    }
}

