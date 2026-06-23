<section class="section">
    <div class="section-header">
        <h2>Report Found Item</h2>
        <p>Share details of an item you found so the owner can be contacted.</p>
    </div>

    <form class="form-card" method="post" action="report_found.php" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <label>
            Title
            <input type="text" name="title" value="<?= sanitize(old('title')) ?>" required>
        </label>
        <label>
            Category
            <select name="category" required>
                <?php foreach (['electronics', 'bags', 'documents', 'jewelry', 'clothing', 'accessories', 'other'] as $categoryOption): ?>
                    <option value="<?= $categoryOption ?>" <?= old('category') === $categoryOption ? 'selected' : '' ?>><?= ucfirst($categoryOption) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Date Found
            <input type="date" name="date_found" value="<?= sanitize(old('date_found')) ?>" required>
        </label>
        <label>
            Location
            <input type="text" name="location" value="<?= sanitize(old('location')) ?>" required>
        </label>
        <label>
            Description
            <textarea name="description" rows="5" required><?= sanitize(old('description')) ?></textarea>
        </label>
        <label>
            Image (optional)
            <input type="file" name="image" accept="image/*">
        </label>
        <button type="submit" class="button button-primary">Submit Report</button>
    </form>
</section>
