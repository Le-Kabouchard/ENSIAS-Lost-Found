<section class="section">
    <div class="section-header">
        <div>
            <h2>Admin Dashboard</h2>
            <p>Review pending claims and manage site activity.</p>
        </div>
    </div>

    <div class="grid-grid">
        <article class="card">
            <h3>Open claims</h3>
            <p><?= count($pendingClaims) ?> pending claim(s)</p>
        </article>
        <article class="card">
            <h3>Total users</h3>
            <p><?= count($users) ?> users</p>
        </article>
    </div>

    <section class="section">
        <div class="section-header">
            <h2>Pending claims</h2>
            <p>Approve or reject claims after reviewing the request details.</p>
        </div>

        <?php if (empty($pendingClaims)): ?>
            <div class="empty-state">No pending claims at the moment.</div>
        <?php else: ?>
            <div class="grid-grid">
                <?php foreach ($pendingClaims as $claim): ?>
                    <article class="item-card">
                        <div class="item-card-body">
                            <span class="badge">Pending</span>
                            <h3><?= sanitize($claim['item_title']) ?></h3>
                            <p class="meta">Claimed by <?= sanitize($claim['claimer_name']) ?> (<?= sanitize($claim['claimer_email']) ?>)</p>
                            <p><?= nl2br(sanitize($claim['note'])) ?></p>
                            <p class="meta">Reported from: <?= sanitize($claim['item_location']) ?></p>
                            <div class="item-actions">
                                <form method="post" action="admin_dashboard.php">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="claim_id" value="<?= sanitize($claim['id']) ?>">
                                    <button type="submit" name="action" value="approve" class="button button-primary">Approve</button>
                                </form>
                                <form method="post" action="admin_dashboard.php">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="claim_id" value="<?= sanitize($claim['id']) ?>">
                                    <button type="submit" name="action" value="reject" class="button button-secondary">Reject</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="section">
        <div class="section-header">
            <h2>Users</h2>
            <p>Registered users and their roles.</p>
        </div>

        <?php if (empty($users)): ?>
            <div class="empty-state">No users found.</div>
        <?php else: ?>
            <div class="item-card">
                <div class="item-card-body">
                    <ul>
                        <?php foreach ($users as $user): ?>
                            <li><?= sanitize($user['name']) ?> — <?= sanitize($user['role']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </section>
</section>
