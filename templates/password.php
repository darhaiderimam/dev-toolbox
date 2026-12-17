<section class="grid two">
    <div class="card">
        <h1>Generate</h1>
        <form method="post" action="/password">
            <input type="hidden" name="action" value="generate">
            <div class="field">
                <label for="length">Length</label>
                <input id="length" type="number" name="length" min="4" max="128" value="<?= (int) $length ?>">
            </div>
            <div class="chips" style="margin-bottom:1rem">
                <label class="chip"><input type="checkbox" name="upper" value="1" <?= !empty($flags['upper']) ? 'checked' : '' ?>> Uppercase</label>
                <label class="chip"><input type="checkbox" name="lower" value="1" <?= !empty($flags['lower']) ? 'checked' : '' ?>> Lowercase</label>
                <label class="chip"><input type="checkbox" name="digits" value="1" <?= !empty($flags['digits']) ? 'checked' : '' ?>> Digits</label>
                <label class="chip"><input type="checkbox" name="symbols" value="1" <?= !empty($flags['symbols']) ? 'checked' : '' ?>> Symbols</label>
            </div>
            <button class="btn" type="submit">Generate password</button>
        </form>
    </div>

    <div class="card">
        <h1>Analyze</h1>
        <form method="post" action="/password">
            <input type="hidden" name="action" value="analyze">
            <div class="field">
                <label for="candidate">Password</label>
                <input id="candidate" type="text" name="candidate" value="<?= htmlspecialchars((string) ($generated ?? ''), ENT_QUOTES, 'UTF-8') ?>" autocomplete="off">
            </div>
            <button class="btn secondary" type="submit">Score strength</button>
        </form>
    </div>
</section>

<?php if ($generated !== null || $analysis !== null): ?>
    <section class="card" style="margin-top:1rem">
        <?php if ($generated !== null && $generated !== ''): ?>
            <div class="field">
                <label>Result</label>
                <input type="text" readonly value="<?= htmlspecialchars($generated, ENT_QUOTES, 'UTF-8') ?>">
            </div>
        <?php endif; ?>
        <?php if ($analysis !== null): ?>
            <p><strong>Score:</strong> <?= (int) $analysis['score'] ?> / 100 · <strong><?= htmlspecialchars($analysis['label'], ENT_QUOTES, 'UTF-8') ?></strong></p>
            <?php if ($analysis['tips'] !== []): ?>
                <ul class="muted">
                    <?php foreach ($analysis['tips'] as $tip): ?>
                        <li><?= htmlspecialchars($tip, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        <?php endif; ?>
    </section>
<?php endif; ?>
