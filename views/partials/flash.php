<?php $messages = getFlashMessages(); ?>
<?php if (!empty($messages)): ?>
    <div class="flash-wrapper">
        <?php foreach ($messages as $message): ?>
            <div class="alert alert-<?= sanitize($message['type']) ?>">
                <?= sanitize($message['message']) ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
