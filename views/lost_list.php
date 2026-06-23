<section class="section">
    <div class="section-header">
        <h2>Lost Items</h2>
        <p>Search or browse all reports of lost objects.</p>
    </div>

    <form class="search-form" method="get" action="lost.php">
        <input type="search" name="q" value="<?= sanitize($search ?? '') ?>" placeholder="Search lost items...">
        <button type="submit" class="button button-primary">Search</button>
    </form>

    <?php if (empty($lostItems)): ?>
        <div class="empty-state">No lost items found yet.</div>
    <?php else: ?>
        <div class="grid-grid">
            <?php foreach ($lostItems as $item): ?>
                <?php $item['type'] = 'lost'; include __DIR__ . '/partials/item_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
