<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'LibrUCA') ?></title>
    <link rel="stylesheet" href="<?= APP_BASE ?>/assets/app.css">
</head>
<body class="auth">
<main class="auth-card">
    <a class="brand" href="<?= APP_BASE ?>/">LibrUCA</a>
    <?php if (!empty($error)): ?><div class="flash error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?= $content ?>
</main>
</body>
</html>

