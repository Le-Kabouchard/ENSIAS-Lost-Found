<section class="section">
    <div class="section-header">
        <div>
            <h2>Claim Found Item</h2>
            <p>Submit a request to claim this found item. The owner or an administrator will review it.</p>
        </div>
    </div>

    <article class="item-card">
        <div class="item-card-body">
            <h3><?= sanitize($item['title']) ?></h3>
            <p class="meta">Location: <?= sanitize($item['location']) ?> • Category: <?= sanitize($item['category']) ?></p>
            <p><?= nl2br(sanitize($item['description'])) ?></p>
        </div>
    </article>

    <form class="form-card" method="post" action="claim_found.php?id=<?= sanitize($item['id']) ?>">
        <?= csrf_field() ?>
        <label>
            Why should this item be returned to you?
            <textarea name="note" rows="5" required><?= sanitize(old('note')) ?></textarea>
        </label>
        <button type="submit" class="button button-primary">Submit Claim</button>
    </form>
</section>
