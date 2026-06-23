<section class="section">
    <div class="section-header">
        <div>
            <h2>My Profile</h2>
            <p>Manage your account information, update your password, and review your activity.</p>
        </div>
        <div class="profile-qr">
            <h3>Quick profile QR</h3>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=<?= urlencode((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/profile.php') ?>" alt="Profile QR code">
            <a href="download_qr.php" class="button button-secondary" style="margin-top: 1rem; display: inline-block;">Download QR</a>
        </div>
    </div>

    <div class="grid-grid">
        <article class="form-card profile-card">
            <h3>Account details</h3>
            <div class="profile-photo">
                <?php $img = !empty($currentUser['image']) ? 'uploads/' . sanitize($currentUser['image']) : 'images/Default_User.png'; ?>
                <img src="<?= $img ?>" alt="Profile photo" class="profile-avatar">
            </div>
            <form method="post" action="profile.php" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="update_profile">
                <label>
                    Full Name
                    <input type="text" name="name" value="<?= sanitize($currentUser['name'] ?? '') ?>" required>
                </label>
                <label>
                    Email
                    <input type="email" name="email" value="<?= sanitize($currentUser['email'] ?? '') ?>" required>
                </label>
                <label>
                    Profile photo (optional)
                    <input type="file" name="image" accept="image/*">
                </label>
                <h1></h1>
                <button type="submit" class="button button-primary">Save account</button>
            </form>
        </article>

        <article class="form-card">
            <h3>Change password</h3>
            <form method="post" action="profile.php">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="change_password">
                <label>
                    Current password
                    <input type="password" name="current_password" required>
                </label>
                <label>
                    New password
                    <input type="password" name="new_password" required>
                </label>
                <label>
                    Confirm new password
                    <input type="password" name="confirm_password" required>
                </label>
                <h1></h1>
                <button type="submit" class="button button-primary">Update password</button>
            </form>
        </article>

        <article class="form-card profile-card" style="grid-column: 1 / -1; margin-top: 1.5rem;">
            <h3>Privacy Controls (CNDP Law 09-08)</h3>
            <p style="font-size: 0.95rem; color: var(--muted); margin-bottom: 1.5rem;">
                In accordance with the national CNDP regulations on the protection of personal data, you have full control over your data :
            </p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.25rem;">
                <div style="border: 1px solid var(--border); padding: 1.25rem; border-radius: 0.75rem; display: flex; flex-direction: column; justify-content: space-between; background: var(--surface);">
                    <div>
                        <h4 style="margin: 0 0 0.5rem 0; color: var(--primary); font-size: 1.05rem;">Right of Access & Portability</h4>
                        <p style="font-size: 0.85rem; color: var(--muted); margin: 0 0 1.25rem 0;">Download a complete and structured copy in JSON format of all your personal data and saved publications on the platform.</p>
                    </div>
                    <form method="post" action="profile.php">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="export_data">
                        <button type="submit" class="button button-secondary" style="width: 100%;">Export my data</button>
                    </form>
                </div>
                
                <div style="border: 1px solid var(--border); padding: 1.25rem; border-radius: 0.75rem; display: flex; flex-direction: column; justify-content: space-between; background: var(--surface);">
                    <div>
                        <h4 style="margin: 0 0 0.5rem 0; color: var(--primary); font-size: 1.05rem;">Right to Object</h4>
                        <p style="font-size: 0.85rem; color: var(--muted); margin: 0 0 1.25rem 0;">Withdraw your consent. Your session will be closed, your account disabled, and your data will no longer be processed.</p>
                    </div>
                    <form method="post" action="profile.php" onsubmit="return confirm('Are you sure you want to withdraw your consent? Your session will be closed and your account disabled.');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="withdraw_consent">
                        <button type="submit" class="button button-secondary" style="width: 100%;">Withdraw my consent</button>
                    </form>
                </div>

                <div style="border: 1px solid var(--border); padding: 1.25rem; border-radius: 0.75rem; display: flex; flex-direction: column; justify-content: space-between; background: var(--surface);">
                    <div>
                        <h4 style="margin: 0 0 0.5rem 0; color: var(--primary); font-size: 1.05rem;">Right to Erasure</h4>
                        <p style="font-size: 0.85rem; color: var(--muted); margin: 0 0 1.25rem 0;">Delete your account permanently, all your lost/found item publications, and your images from our servers (Right to be forgotten).</p>
                    </div>
                    <form method="post" action="profile.php" onsubmit="return confirm('WARNING: This action cannot be undone. All your personal data and uploaded files will be permanently deleted from our servers.');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete_account">
                        <button type="submit" class="button button-primary" style="width: 100%; background: var(--primary); border: none;">Delete my account</button>
                    </form>
                </div>
            </div>
            <div style="margin-top: 1.5rem; text-align: center; font-size: 0.85rem; color: var(--muted);">
                For more information about the protection of your data, read our <a href="privacy_policy.php" target="_blank" style="color: var(--primary); text-decoration: underline;">Privacy Charter</a>.
            </div>

        </article>
    </div>

    <section class="section">
        <div class="section-header">
            <h2>Your Activity</h2>
            <p>Review your lost and found reports, plus claim requests.</p>
        </div>

        <div class="grid-grid">
            <article class="item-card">
                <div class="item-card-body">
                    <h3>Lost reports</h3>
                    <?php if (empty($lostItems)): ?>
                        <p class="empty-state">No lost reports yet. Add one to improve your chances of recovery.</p>
                    <?php else: ?>
                        <ul>
                            <?php foreach ($lostItems as $lost): ?>
                                <li><a href="item.php?id=<?= sanitize($lost['id']) ?>&type=lost"><?= sanitize($lost['title']) ?></a> — <?= sanitize($lost['status']) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </article>

            <article class="item-card">
                <div class="item-card-body">
                    <h3>Found reports</h3>
                    <?php if (empty($foundItems)): ?>
                        <p class="empty-state">No found reports yet. Share details when you find an item.</p>
                    <?php else: ?>
                        <ul>
                            <?php foreach ($foundItems as $found): ?>
                                <li><a href="item.php?id=<?= sanitize($found['id']) ?>&type=found"><?= sanitize($found['title']) ?></a> — <?= sanitize($found['status']) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </article>

            <article class="item-card">
                <div class="item-card-body">
                    <h3>Claim requests</h3>
                    <?php if (empty($claims)): ?>
                        <p class="empty-state">No claim requests yet.</p>
                    <?php else: ?>
                        <ul>
                            <?php foreach ($claims as $claim): ?>
                                <li>
                                    <strong><?= sanitize($claim['item_title']) ?></strong>
                                    (<?= sanitize($claim['status']) ?>)
                                    <?php if ($claim['status'] !== 'pending'): ?>
                                        <span class="meta">Reviewed by <?= sanitize($claim['admin_name'] ?? 'N/A') ?></span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </article>
        </div>
    </section>
</section>
