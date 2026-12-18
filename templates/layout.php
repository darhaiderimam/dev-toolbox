<?php
/** @var string $content */
/** @var string $title */
/** @var string $current */
$links = [
    'home' => ['/', 'Home'],
    'converter' => ['/converter', 'Converter'],
    'password' => ['/password', 'Password'],
    'markdown' => ['/markdown', 'Markdown'],
    'quiz' => ['/quiz', 'Quiz'],
    'image' => ['/image', 'Image'],
    'pomodoro' => ['/pomodoro', 'Pomodoro'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(($title ?? 'Dev Toolbox') . ' · Dev Toolbox', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<div class="wrap">
    <nav class="nav">
        <a class="brand" href="/">Dev Toolbox</a>
        <div class="nav-links">
            <?php foreach ($links as $key => [$href, $label]): ?>
                <a href="<?= $href ?>" class="<?= ($current ?? '') === $key ? 'active' : '' ?>"><?= $label ?></a>
            <?php endforeach; ?>
        </div>
    </nav>
    <?= $content ?>
</div>
</body>
</html>
