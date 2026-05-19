<section class="hero">
    <h1>Bibliotheque universitaire LibrUCA</h1>
    <p>Catalogue MVC PHP avec gestion des livres, comptes et emprunts.</p>
    <a class="btn" href="<?= APP_BASE ?>/livres">Voir le catalogue</a>
</section>
<section class="stats">
    <div><strong><?= (int)$stats['total_livres'] ?></strong><span>Livres</span></div>
    <div><strong><?= (int)$stats['livres_dispos'] ?></strong><span>Disponibles</span></div>
</section>
<h2>Nouveautes</h2>
<div class="grid">
<?php foreach ($recentLivres as $livre): ?>
    <article class="card">
        <h3><?= htmlspecialchars($livre['titre']) ?></h3>
        <p><?= htmlspecialchars($livre['auteurs'] ?? 'Auteur inconnu') ?></p>
        <p class="muted"><?= htmlspecialchars($livre['categorie'] ?? '') ?></p>
        <a href="<?= APP_BASE ?>/livres/<?= (int)$livre['id'] ?>">Details</a>
    </article>
<?php endforeach; ?>
</div>

