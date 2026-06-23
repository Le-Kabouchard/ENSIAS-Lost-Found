<section class="section">
    <div class="section-header">
        <h2>Edit Lost Item</h2>
        <p>Update your lost item report and save the changes.</p>
    </div>

    <form class="form-card" method="post" action="edit_lost.php?id=<?= sanitize($item['id']) ?>" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <label>
            Title
            <input type="text" name="title" value="<?= sanitize($item['title']) ?>" required>
        </label>
        <label>
            Category
            <select name="category" required>
                <?php foreach (['electronics', 'bags', 'documents', 'jewelry', 'clothing', 'accessories', 'other'] as $categoryOption): ?>
                    <option value="<?= $categoryOption ?>" <?= $item['category'] === $categoryOption ? 'selected' : '' ?>><?= ucfirst($categoryOption) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Date Lost
            <input type="date" name="date_lost" value="<?= sanitize($item['date_lost']) ?>" required>
        </label>
        <label>
            Location
            <input type="text" name="location" value="<?= sanitize($item['location']) ?>" required>
        </label>
        <label>
            Description
            <textarea name="description" rows="5" required><?= sanitize($item['description']) ?></textarea>
        </label>
        <label>
            Current Image
            <?php if (!empty($item['image'])): ?>
                <img class="detail-image" src="uploads/<?= sanitize($item['image']) ?>" alt="current image">
            <?php else: ?>
                <div class="placeholder">No image uploaded</div>
            <?php endif; ?>
        </label>
        <label>
            Replace Image (optional)
            <input type="file" name="image" accept="image/*">
        </label>
        <button type="submit" class="button button-primary">Save Changes</button>
    </form>
</section>
