<section class="section auth-section">
    <div class="auth-card">
        <h2>Set New Password</h2>
        <p>Choose a new password for your account.</p>
        <form method="post" action="password_reset.php?token=<?= urlencode($token) ?>">
            <?= csrf_field() ?>
            <label>
                New password :
                <input type="password" name="password" required>
            </label>
            <h1></h1>
            <label>
                Confirm password :
                <input type="password" name="confirm_password" required>
            </label>
            <h1></h1>
            <button type="submit" class="button button-primary">Reset password</button>
        </form>
        <p class="auth-footer"><a href="login.php">Back to login</a></p>
    </div>
</section>
