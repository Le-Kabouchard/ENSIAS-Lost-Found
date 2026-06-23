<section class="section">
    <div class="section-header">
        <h2>Report Lost Item</h2>
        <p>Tell the community about a lost item so a match can be found.</p>
    </div>

    <form class="form-card" method="post" action="report_lost.php" enctype="multipart/form-data">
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
            Date Lost
            <input type="date" name="date_lost" value="<?= sanitize(old('date_lost')) ?>" required>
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
