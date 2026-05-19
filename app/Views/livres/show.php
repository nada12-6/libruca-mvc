<article class="panel">
    <h1><?= htmlspecialchars($livre['titre']) ?></h1>
    <p class="muted">ISBN <?= htmlspecialchars($livre['isbn']) ?> · <?= htmlspecialchars($livre['categorie'] ?? '') ?> · <?= (int)$livre['annee_publication'] ?></p>
    <p><?= nl2br(htmlspecialchars($livre['description'] ?? '')) ?></p>
    <h3>Auteurs</h3>
    <ul>
        <?php foreach ($livre['auteurs'] as $auteur): ?><li><?= htmlspecialchars($auteur['prenom'] . ' ' . $auteur['nom']) ?></li><?php endforeach; ?>
    </ul>
    <p><strong><?= (int)$livre['exemplaires_disponibles'] ?></strong> exemplaire(s) disponible(s)</p>
    <?php if (!empty($_SESSION['user']) && (int)$livre['exemplaires_disponibles'] > 0): ?>
        <form method="post" action="<?= APP_BASE ?>/emprunter/<?= (int)$livre['id'] ?>"><button class="btn">Emprunter</button></form>
    <?php endif; ?>
    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
        <p><a href="<?= APP_BASE ?>/livres/<?= (int)$livre['id'] ?>/edit">Modifier</a></p>
    <?php endif; ?>
</article>

