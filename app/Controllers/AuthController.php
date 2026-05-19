<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

final class AuthController extends Controller
{
    private User $users;

    public function __construct()
    {
        $this->users = new User();
    }

    public function showLogin(): void
    {
        $this->render('auth/login', ['title' => 'Connexion'], 'auth');
    }

    public function login(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $user = $this->users->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            session_regenerate_id(true);
            $_SESSION['user'] = $user;
            $this->flash('Connexion reussie.');
            $this->redirect('/');
        }
        $this->render('auth/login', ['title' => 'Connexion', 'error' => 'Identifiants invalides.'], 'auth');
    }

    public function showRegister(): void
    {
        $this->render('auth/register', ['title' => 'Inscription'], 'auth');
    }

    public function register(): void
    {
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $cne = trim($_POST['cne'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!$nom || !$prenom || !$cne || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            $this->render('auth/register', ['title' => 'Inscription', 'error' => 'Verifiez les champs. Mot de passe: 8 caracteres minimum.'], 'auth');
            return;
        }
        if ($this->users->findByEmail($email)) {
            $this->render('auth/register', ['title' => 'Inscription', 'error' => 'Email deja utilise.'], 'auth');
            return;
        }

        $id = $this->users->create([
            'nom' => $nom,
            'prenom' => $prenom,
            'cne' => $cne,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role' => 'etudiant',
        ]);
        $_SESSION['user'] = ['id' => $id, 'nom' => $nom, 'prenom' => $prenom, 'cne' => $cne, 'email' => $email, 'role' => 'etudiant'];
        $this->flash('Compte cree.');
        $this->redirect('/');
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        session_start();
        $this->flash('Au revoir.');
        $this->redirect('/login');
    }
}

