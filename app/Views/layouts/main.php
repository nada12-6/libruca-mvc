<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'LibrUCA') ?></title>
    <link rel="stylesheet" href="<?= APP_BASE ?>/assets/app.css">
</head>
<body>
<nav class="topbar">
    <a class="brand" href="<?= APP_BASE ?>/">LibrUCA</a>
    <a href="<?= APP_BASE ?>/livres">Catalogue</a>
    <?php if (!empty($_SESSION['user'])): ?>
        <a href="<?= APP_BASE ?>/mes-emprunts">Mes emprunts</a>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="<?= APP_BASE ?>/admin">Admin</a>
            <a href="<?= APP_BASE ?>/livres/create">Ajouter livre</a>
        <?php endif; ?>
        <a href="<?= APP_BASE ?>/logout">Deconnexion</a>
    <?php else: ?>
        <a href="<?= APP_BASE ?>/login">Connexion</a>
        <a href="<?= APP_BASE ?>/register">Inscription</a>
    <?php endif; ?>
</nav>
<main class="container">
    <?php if (!empty($_SESSION['flash'])): $f = $_SESSION['flash']; unset($_SESSION['flash']); ?>
        <div class="flash <?= htmlspecialchars($f['type']) ?>"><?= htmlspecialchars($f['message']) ?></div>
    <?php endif; ?>
    <?= $content ?>
</main>
</body>
</html>

