<article class="item-card">
    <div class="item-card-image">
        <?php if (!empty($item['image'])): ?>
            <img src="uploads/<?= sanitize($item['image']) ?>" alt="<?= sanitize($item['title']) ?>">
        <?php else: ?>
            <div class="placeholder">No image</div>
        <?php endif; ?>
    </div>
    <div class="item-card-body">
        <h3><?= sanitize($item['title']) ?></h3>
        <p class="meta">Category: <?= sanitize($item['category']) ?> • Location: <?= sanitize($item['location']) ?></p>
        <p><?= sanitize(substr($item['description'], 0, 120)) ?><?= strlen($item['description']) > 120 ? '...' : '' ?></p>
        <p class="meta">Reported by: <?= sanitize($item['reporter_name']) ?></p>
        <div class="item-card-actions">
            <a class="button button-secondary" href="item.php?id=<?= sanitize($item['id']) ?>&type=<?= sanitize($item['type'] ?? '') ?>">View details</a>
            <?php if ($item['type'] === 'found'): ?>
                <?php if ($item['status'] !== 'open'): ?>
                    <button class="button button-disabled" disabled><?= sanitize(ucfirst($item['status'])) ?></button>
                <?php elseif (!isLoggedIn()): ?>
                    <a class="button button-primary" href="login.php">Log in to claim</a>
                <?php elseif (($currentUser['id'] ?? null) === $item['user_id']): ?>
                    <button class="button button-disabled" disabled>Your report</button>
                <?php else: ?>
                    <a class="button button-primary" href="claim_found.php?id=<?= sanitize($item['id']) ?>">Claim</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</article>
