<h1>Mes emprunts</h1>
<table>
    <tr><th>Livre</th><th>Emprunt</th><th>Retour prevu</th><th>Statut</th><th></th></tr>
    <?php foreach ($emprunts as $e): ?>
        <tr>
            <td><?= htmlspecialchars($e['titre']) ?></td>
            <td><?= htmlspecialchars($e['date_emprunt']) ?></td>
            <td><?= htmlspecialchars($e['date_retour_prevue']) ?></td>
            <td><?= htmlspecialchars($e['statut']) ?></td>
            <td><?php if ($e['statut'] === 'actif'): ?><form method="post" action="<?= APP_BASE ?>/retourner/<?= (int)$e['id'] ?>"><button>Retourner</button></form><?php endif; ?></td>
        </tr>
    <?php endforeach; ?>
</table>

