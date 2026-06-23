<section class="section auth-section">
    <div class="auth-card">
        <h2>Login</h2>
        <p>Access your ENSIAS Lost & Found account.</p>
        <form method="post" action="login.php">
            <?= csrf_field() ?>
            <label>
                Email :
                <input type="email" name="email" value="<?= sanitize(old('email')) ?>" required>
            </label>
            <h1></h1>
            <label>
                Password :
                <input type="password" name="password" required>
            </label>
            <h1></h1>



            <button type="submit" class="button button-primary">Login</button>
        </form>

        <div class="sso-divider" style="text-align: center; margin: 1.5rem 0 1rem; color: var(--muted); font-size: 0.9rem; position: relative;">
            <span style="background: var(--surface); padding: 0 0.75rem; position: relative; z-index: 1; font-weight: 500;">or use Single Sign-On</span>
            <div style="position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: var(--border); z-index: 0;"></div>
        </div>
        <a href="microsoft_login.php" class="button button-secondary sso-button" style="display: flex; align-items: center; justify-content: center; gap: 0.75rem; border-color: var(--border); width: 100%; transition: background 0.2s;">
            <svg width="18" height="18" viewBox="0 0 23 23" xmlns="http://www.w3.org/2000/svg">
                <path fill="#f25022" d="M0 0h11v11H0z"/>
                <path fill="#7fba00" d="M12 0h11v11H12z"/>
                <path fill="#00a4ef" d="M0 12h11v11H0z"/>
                <path fill="#ffb900" d="M12 12h11v11H12z"/>
            </svg>
            <span>Microsoft Account</span>
        </a>
        <p class="auth-footer" style="margin-top: 1rem;"><a href="password_reset_request.php">Forgot password?</a></p>
        <p class="auth-footer">New to the platform? <a href="register.php">Register here</a>.</p>
    </div>
</section>
