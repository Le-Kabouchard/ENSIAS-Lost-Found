<section class="section">
    <div class="section-header">
        <h2>Found Items</h2>
        <p>Search or browse all reports of found objects.</p>
    </div>

    <form class="search-form" method="get" action="found.php">
        <input type="search" name="q" value="<?= sanitize($search ?? '') ?>" placeholder="Search found items...">
        <button type="submit" class="button button-primary">Search</button>
    </form>

    <?php if (empty($foundItems)): ?>
        <div class="empty-state">No found items have been reported yet.</div>
    <?php else: ?>
        <div class="grid-grid">
            <?php foreach ($foundItems as $item): ?>
                <?php $item['type'] = 'found'; include __DIR__ . '/partials/item_card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
