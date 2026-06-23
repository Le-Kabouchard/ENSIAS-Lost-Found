<section class="section">
    <div class="detail-grid">
        <div class="detail-card">
            <?php if (!empty($item['image'])): ?>
                <img class="detail-image" src="uploads/<?= sanitize($item['image']) ?>" alt="<?= sanitize($item['title']) ?>">
            <?php else: ?>
                <div class="placeholder placeholder-large">No image available</div>
            <?php endif; ?>
        </div>
        <div class="detail-card detail-body">
            <h2><?= sanitize($item['title']) ?></h2>
            <p class="meta">Category: <?= sanitize($item['category']) ?> • Location: <?= sanitize($item['location']) ?></p>
            <p class="meta">Reported by: <?= sanitize($item['reporter_name']) ?> on <?= sanitize(date('F j, Y', strtotime($item['created_at']))) ?></p>
            <p><?= nl2br(sanitize($item['description'])) ?></p>

            <?php if ($itemType === 'lost'): ?>
                <p class="match-note">This lost report is compared with found reports to help identify the owner.</p>
            <?php else: ?>
                <p class="match-note">This found report is compared with lost reports to help return the item to its owner.</p>
            <?php endif; ?>

            <?php if (isLoggedIn() && ($currentUser['id'] ?? null) === $item['user_id']): ?>
                <div class="item-actions">
                    <a class="button button-primary" href="<?= $itemType === 'lost' ? 'edit_lost.php?id=' . sanitize($item['id']) : 'edit_found.php?id=' . sanitize($item['id']) ?>">Edit</a>
                    <form class="inline-form" method="post" action="<?= $itemType === 'lost' ? 'delete_lost.php?id=' . sanitize($item['id']) : 'delete_found.php?id=' . sanitize($item['id']) ?>" onsubmit="return confirm('Are you sure you want to delete this report?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="button button-secondary">Delete</button>
                    </form>
                </div>
            <?php endif; ?>

            <?php if ($itemType === 'found'): ?>
                <div class="item-status">
                    <span class="badge">Status: <?= sanitize($item['status']) ?></span>
                </div>

                <?php if (isLoggedIn() && ($currentUser['id'] ?? null) !== $item['user_id']): ?>
                    <?php if ($item['status'] === 'open'): ?>
                        <?php if ($hasPendingClaim): ?>
                            <div class="alert alert-success">You already have a pending claim for this item.</div>
                        <?php else: ?>
                            <a class="button button-primary" href="claim_found.php?id=<?= sanitize($item['id']) ?>">Claim this item</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-success">This item has already been claimed or returned.</div>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if ($itemType === 'found' && !empty($claims) && isLoggedIn() && (($currentUser['role'] ?? '') === 'admin' || $currentUser['id'] === $item['user_id'] || $hasPendingClaim)): ?>
    <section class="section">
        <div class="section-header">
            <h2>Claim requests</h2>
            <p>Review recent claim requests for this item.</p>
        </div>

        <div class="grid-grid">
            <?php foreach ($claims as $claim): ?>
                <article class="item-card">
                    <div class="item-card-body">
                        <span class="badge"><?= sanitize($claim['status']) ?></span>
                        <h3><?= sanitize($claim['claimer_name']) ?></h3>
                        <p><?= nl2br(sanitize($claim['note'])) ?></p>
                        <p class="meta">Submitted on <?= sanitize(date('F j, Y', strtotime($claim['created_at']))) ?></p>
                        <?php if (!empty($claim['admin_name'])): ?>
                            <p class="meta">Reviewed by <?= sanitize($claim['admin_name']) ?></p>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<section class="section">
    <div class="section-header">
        <h2>Top Matches</h2>
        <?php if (empty($matches)): ?>
            <p>No strong matches were found for this item yet.</p>
        <?php else: ?>
            <p>These items score above 50% and may be a match.</p>
        <?php endif; ?>
    </div>

    <?php if (!empty($matches)): ?>
        <div class="grid-grid">
            <?php foreach ($matches as $match): ?>
                <article class="item-card">
                    <div class="item-card-image">
                        <?php if (!empty($match['image'])): ?>
                            <img src="uploads/<?= sanitize($match['image']) ?>" alt="<?= sanitize($match['title']) ?>">
                        <?php else: ?>
                            <div class="placeholder">No image</div>
                        <?php endif; ?>
                    </div>
                    <div class="item-card-body">
                        <span class="badge">Score <?= sanitize($match['match_score']) ?>%</span>
                        <h3><?= sanitize($match['title']) ?></h3>
                        <p class="meta">Category: <?= sanitize($match['category']) ?></p>
                        <p><?= sanitize(substr($match['description'], 0, 100)) ?><?= strlen($match['description']) > 100 ? '...' : '' ?></p>
                        <p class="meta">Reporter: <?= sanitize($match['reporter_name']) ?></p>
                        <a class="button button-secondary" href="item.php?id=<?= sanitize($match['id']) ?>&type=<?= $itemType === 'found' ? 'lost' : 'found' ?>">View item</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
