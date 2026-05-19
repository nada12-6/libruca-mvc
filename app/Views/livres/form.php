<?php $isEdit = !empty($livre['id']); ?>
<form class="panel" method="post" action="<?= APP_BASE ?><?= $isEdit ? '/livres/' . (int)$livre['id'] . '/update' : '/livres' ?>">
    <label>Titre <input name="titre" value="<?= htmlspecialchars($livre['titre'] ?? '') ?>" required></label>
    <label>ISBN <input name="isbn" value="<?= htmlspecialchars($livre['isbn'] ?? '') ?>"></label>
    <label>Description <textarea name="description"><?= htmlspecialchars($livre['description'] ?? '') ?></textarea></label>
    <label>Categorie
        <select name="categorie_id"><?php foreach ($categories as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= (int)($livre['categorie_id'] ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nom']) ?></option><?php endforeach; ?></select>
    </label>
    <label>Auteurs
        <select name="auteurs[]" multiple><?php foreach ($auteurs as $a): ?><option value="<?= (int)$a['id'] ?>"><?= htmlspecialchars($a['prenom'] . ' ' . $a['nom']) ?></option><?php endforeach; ?></select>
    </label>
    <label>Annee <input type="number" name="annee_publication" value="<?= htmlspecialchars((string)($livre['annee_publication'] ?? date('Y'))) ?>"></label>
    <label>Total <input type="number" name="exemplaires_total" value="<?= htmlspecialchars((string)($livre['exemplaires_total'] ?? 1)) ?>"></label>
    <label>Disponibles <input type="number" name="exemplaires_disponibles" value="<?= htmlspecialchars((string)($livre['exemplaires_disponibles'] ?? 1)) ?>"></label>
    <button class="btn">Enregistrer</button>
</form>

