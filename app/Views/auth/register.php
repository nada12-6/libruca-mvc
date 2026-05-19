<h1>Inscription</h1>
<form method="post" action="<?= APP_BASE ?>/register">
    <label>Nom <input name="nom" required></label>
    <label>Prenom <input name="prenom" required></label>
    <label>CNE <input name="cne" required></label>
    <label>Email <input type="email" name="email" required></label>
    <label>Mot de passe <input type="password" name="password" required minlength="8"></label>
    <button class="btn" type="submit">S'inscrire</button>
</form>
<p><a href="<?= APP_BASE ?>/login">Deja inscrit ? Connexion</a></p>

