<section class="card">
    <h1>Dev quiz</h1>
    <p class="muted">Five short questions. Submit to see your score and explanations.</p>

    <?php if ($result !== null): ?>
        <div class="ok">Score: <?= (int) $result['score'] ?> / <?= (int) $result['total'] ?></div>
    <?php endif; ?>

    <form method="post" action="/quiz">
        <?php foreach ($questions as $index => $question): ?>
            <fieldset class="field" style="border:1px solid var(--line);border-radius:12px;padding:1rem">
                <legend><strong><?= $index + 1 ?>. <?= htmlspecialchars($question['question'], ENT_QUOTES, 'UTF-8') ?></strong></legend>
                <?php foreach ($question['options'] as $optIndex => $option): ?>
                    <label style="font-weight:500;margin:0.4rem 0">
                        <input type="radio" name="answers[<?= htmlspecialchars($question['id'], ENT_QUOTES, 'UTF-8') ?>]" value="<?= (int) $optIndex ?>" required>
                        <?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>
                    </label>
                <?php endforeach; ?>
                <?php if ($result !== null): ?>
                    <?php
                    $detail = null;
                    foreach ($result['details'] as $row) {
                        if ($row['id'] === $question['id']) {
                            $detail = $row;
                            break;
                        }
                    }
                    ?>
                    <?php if ($detail): ?>
                        <div class="<?= $detail['correct'] ? 'ok' : 'error' ?>" style="margin-top:0.75rem">
                            <?= $detail['correct'] ? 'Correct.' : 'Not quite.' ?>
                            <?= htmlspecialchars($detail['explanation'], ENT_QUOTES, 'UTF-8') ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </fieldset>
        <?php endforeach; ?>
        <button class="btn" type="submit">Grade quiz</button>
    </form>
</section>
