<section class="hero">
    <div class="hero-copy">
        <h1>ENSIAS Lost & Found</h1>
        <p>Report lost or found objects, search items, and match lost items with found reports seamlessly.</p>
        <div class="hero-actions">
            <a class="button button-primary" href="report_lost.php">Report Lost</a>
            <a class="button button-secondary" href="report_found.php">Report Found</a>
        </div>
    </div>
    <div class="hero-stats">
        <div class="card">
            <h2><?= count($lostItems) ?></h2>
            <p>Lost reports</p>
        </div>
        <div class="card">
            <h2><?= count($foundItems) ?></h2>
            <p>Found reports</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-header">
        <h2>Latest Reports</h2>
        <p>Browse the newest lost and found listings from ENSIAS.</p>
    </div>
    <div class="grid-grid">
        <?php foreach ($latestItems as $item): ?>
            <?php $itemType = $item['type']; ?>
            <article class="item-card">
                <div class="item-card-image">
                    <?php if (!empty($item['image'])): ?>
                        <img src="uploads/<?= sanitize($item['image']) ?>" alt="<?= sanitize($item['title']) ?>">
                    <?php else: ?>
                        <div class="placeholder">No image</div>
                    <?php endif; ?>
                </div>
                <div class="item-card-body">
                    <span class="badge"><?= ucfirst($itemType) ?></span>
                    <h3><?= sanitize($item['title']) ?></h3>
                    <p><?= sanitize(substr($item['description'], 0, 110)) ?><?= strlen($item['description']) > 110 ? '...' : '' ?></p>
                    <p class="meta">Reporting: <?= sanitize($item['reporter_name']) ?> • Category: <?= sanitize($item['category']) ?></p>
                        <a class="button button-secondary" href="item.php?id=<?= sanitize($item['id']) ?>&type=<?= sanitize($itemType) ?>">View details</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
