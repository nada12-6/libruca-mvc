<div class="page-head">
    <h1>Catalogue</h1>
    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?><a class="btn" href="<?= APP_BASE ?>/livres/create">Ajouter</a><?php endif; ?>
</div>
<form class="filters" method="get">
    <input name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Titre, ISBN, auteur">
    <select name="categorie">
        <option value="">Toutes categories</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= (int)$cat['id'] ?>" <?= (int)($categorie ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nom']) ?></option>
        <?php endforeach; ?>
    </select>
    <button>Filtrer</button>
</form>
<div class="grid">
<?php foreach ($livres as $livre): ?>
    <article class="card">
        <h3><?= htmlspecialchars($livre['titre']) ?></h3>
        <p><?= htmlspecialchars($livre['auteurs'] ?? '') ?></p>
        <p class="muted"><?= htmlspecialchars($livre['categorie'] ?? '') ?> · <?= (int)$livre['exemplaires_disponibles'] ?> disponible(s)</p>
        <a href="<?= APP_BASE ?>/livres/<?= (int)$livre['id'] ?>">Ouvrir</a>
    </article>
<?php endforeach; ?>
</div>

