<h1>Connexion</h1>
<form method="post" action="<?= APP_BASE ?>/login">
    <label>Email <input type="email" name="email" required></label>
    <label>Mot de passe <input type="password" name="password" required></label>
    <button class="btn" type="submit">Se connecter</button>
</form>
<p class="muted">Admin: admin@libruca.test / password</p>
<p><a href="<?= APP_BASE ?>/register">Creer un compte etudiant</a></p>

