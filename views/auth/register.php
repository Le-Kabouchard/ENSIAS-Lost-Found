<section class="section auth-section">
    <div class="auth-card">
        <h2>Register</h2>
        <p>Create a secure account for ENSIAS Lost & Found.</p>
        <form method="post" action="register.php">
            <?= csrf_field() ?>
            <label>
                Full Name :
                <input type="text" name="name" value="<?= sanitize(old('name')) ?>" required>
            </label>
            <h1></h1>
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
            <label>
                Confirm Password :
                <input type="password" name="confirm_password" required>
            </label>
            <h1></h1>
            <label>
                Role :
                <select name="role" required>
                    <option value="student" <?= old('role') === 'student' ? 'selected' : '' ?>>Student</option>
                    <option value="professor" <?= old('role') === 'professor' ? 'selected' : '' ?>>Professor</option>
                    <option value="admin" <?= old('role') === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </label>

            <div id="admin-code-section" style="display: none;">
                <label>
                    Admin access code
                    <input type="password" name="admin_code" autocomplete="off" >
                </label>
                <h1></h1>
            </div>

            <script>
                (function() {
                    const roleSelect = document.querySelector('select[name="role"]');
                    const section = document.getElementById('admin-code-section');
                    const toggle = () => {
                        if (!roleSelect || !section) return;
                        section.style.display = roleSelect.value === 'admin' ? 'block' : 'none';
                    };
                    if (roleSelect) {
                        roleSelect.addEventListener('change', toggle);
                        toggle();
                    }
                })();
            </script>

            <label style="display: flex; align-items: flex-start; gap: 0.5rem; font-weight: normal; margin-top: 1rem; cursor: pointer;">

                <input type="checkbox" name="cndp_consent" value="1" required style="width: auto; margin-top: 0.25rem;">
                <span style="font-size: 0.9rem; line-height: 1.4;">J'accepte le traitement de mes données conformément à la <a href="privacy_policy.php" target="_blank" style="color: var(--primary); text-decoration: underline;">Charte de Confidentialité (Loi 09-08)</a>.</span>
            </label>
            <h1></h1>
            <button type="submit" class="button button-primary">Register</button>
        </form>

        <p class="auth-footer">Already registered? <a href="login.php">Login here</a>.</p>
    </div>
</section>
