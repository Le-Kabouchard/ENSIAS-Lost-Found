<section class="section auth-section">
    <div class="auth-card">
        <h2>Password Reset</h2>
        <p>Enter the email address for your account. A reset link will be generated if that account exists.</p>
        <form method="post" action="password_reset_request.php">
            <?= csrf_field() ?>
            <label>
                Email :
                <input type="email" name="email" value="<?= sanitize(old('email')) ?>" required>
            </label>
            <h1></h1>
            <button type="submit" class="button button-primary">Send reset link</button>
        </form>
        <p class="auth-footer"><a href="login.php">Back to login</a></p>
        <?php if (!empty($resetUrl)): ?>
            <div class="alert alert-success">
                Reset URL: <a href="<?= sanitize($resetUrl) ?>"><?= sanitize($resetUrl) ?></a>
            </div>
        <?php endif; ?>
    </div>
</section>
