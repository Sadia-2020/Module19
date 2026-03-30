<?php

declare(strict_types=1);

$blog = $blog ?? null;
?>

<div class="form-group">
    <label for="title">Title</label>
    <input id="title" type="text" name="title" value="<?= e(old('title', $blog['title'] ?? '')) ?>" required>
</div>

<div class="form-group">
    <label for="short_description">Short Description</label>
    <textarea id="short_description" name="short_description" required><?= e(old('short_description', $blog['short_description'] ?? '')) ?></textarea>
</div>

<div class="form-group">
    <label for="long_description">Long Description</label>
    <textarea id="long_description" name="long_description" required><?= e(old('long_description', $blog['long_description'] ?? '')) ?></textarea>
</div>

<div class="form-group">
    <label for="image">Image <?= $blog ? '(Leave empty to keep current image)' : '' ?></label>
    <input id="image" type="file" name="image" accept="image/*" <?= $blog ? '' : 'required' ?>>
</div>

<div class="form-group">
    <label for="is_publish">Publish Status</label>
    <select id="is_publish" name="is_publish" required>
        <?php $selectedPublish = old('is_publish', (string) ($blog['is_publish'] ?? '0')); ?>
        <option value="1" <?= $selectedPublish === '1' ? 'selected' : '' ?>>Published</option>
        <option value="0" <?= $selectedPublish === '0' ? 'selected' : '' ?>>Unpublished</option>
    </select>
</div>
