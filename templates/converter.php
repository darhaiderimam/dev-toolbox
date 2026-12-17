<section class="card">
    <h1>Converter</h1>
    <p class="muted">Encode, decode, hash and tidy common developer strings.</p>
    <form method="post" action="/converter">
        <div class="field">
            <label for="mode">Mode</label>
            <select id="mode" name="mode">
                <?php foreach ($modes as $item): ?>
                    <option value="<?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?>" <?= $mode === $item ? 'selected' : '' ?>><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="input">Input</label>
            <textarea id="input" name="input" required><?= htmlspecialchars($input, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>
        <button class="btn" type="submit">Convert</button>
    </form>

    <?php if ($result !== null): ?>
        <?php if (!$result['ok']): ?>
            <div class="error" style="margin-top:1rem"><?= htmlspecialchars($result['error'] ?? 'Conversion failed.', ENT_QUOTES, 'UTF-8') ?></div>
        <?php else: ?>
            <div class="field" style="margin-top:1rem">
                <label for="output">Output</label>
                <textarea id="output" readonly><?= htmlspecialchars($result['output'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>
