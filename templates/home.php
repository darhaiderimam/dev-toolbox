<section class="card">
    <h1>Dev Toolbox</h1>
    <p class="muted">A multi-page PHP utility site: converters, password helpers, Markdown preview, a quick quiz, GD image resizing, and a Pomodoro timer. Docker Compose + PHPUnit + GitHub Actions included.</p>
    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
</section>

<section class="tools" style="margin-top:1rem">
    <?php
    $cards = [
        ['/converter', 'Converter', 'Base64, URL, HTML entities, JSON, hashes and slugs.'],
        ['/password', 'Password tool', 'Generate strong passwords and score strength.'],
        ['/markdown', 'Markdown', 'Convert a Markdown subset to safe HTML.'],
        ['/quiz', 'Dev quiz', 'Five quick questions with instant grading.'],
        ['/image', 'Image resizer', 'Resize uploads with PHP GD.'],
        ['/pomodoro', 'Pomodoro', 'Focus / break timer in the browser.'],
    ];
    foreach ($cards as [$href, $name, $blurb]):
    ?>
        <a class="card tool-card" href="<?= $href ?>">
            <h3><?= $name ?></h3>
            <p class="muted" style="margin:0"><?= $blurb ?></p>
        </a>
    <?php endforeach; ?>
</section>
