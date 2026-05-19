<h1>Dashboard admin</h1>
<section class="stats">
    <div><strong><?= (int)$stats['livres'] ?></strong><span>Livres</span></div>
    <div><strong><?= (int)$stats['disponibles'] ?></strong><span>Disponibles</span></div>
    <div><strong><?= (int)$stats['actifs'] ?></strong><span>Emprunts actifs</span></div>
    <div><strong><?= (int)$stats['retards'] ?></strong><span>Retards</span></div>
</section>
<h2>Top livres</h2>
<ul><?php foreach ($stats['top'] as $row): ?><li><?= htmlspecialchars($row['titre']) ?>: <?= (int)$row['total'] ?> emprunt(s)</li><?php endforeach; ?></ul>

