<section class="card">
    <h1>Image resizer</h1>
    <p class="muted">Upload a JPG, PNG, WEBP or GIF. PHP GD resizes it on the server.</p>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if (!empty($message)): ?>
        <div class="ok"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
        <?php if (!empty($meta)): ?>
            <p class="muted">Output size: <?= (int) $meta['width'] ?> × <?= (int) $meta['height'] ?> px</p>
        <?php endif; ?>
        <?php if (!empty($download)): ?>
            <a class="btn" href="<?= htmlspecialchars($download, ENT_QUOTES, 'UTF-8') ?>">Download resized image</a>
        <?php endif; ?>
    <?php endif; ?>

    <form method="post" action="/image" enctype="multipart/form-data" style="margin-top:1rem">
        <div class="field">
            <label for="image">Image file</label>
            <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" required>
        </div>
        <div class="grid two">
            <div class="field">
                <label for="width">Max width</label>
                <input id="width" type="number" name="width" min="1" max="4000" value="800">
            </div>
            <div class="field">
                <label for="height">Max height</label>
                <input id="height" type="number" name="height" min="1" max="4000" value="600">
            </div>
        </div>
        <div class="field">
            <label><input type="checkbox" name="keep_ratio" value="1" checked> Keep aspect ratio (never upscale)</label>
        </div>
        <button class="btn" type="submit">Resize</button>
    </form>
</section>
