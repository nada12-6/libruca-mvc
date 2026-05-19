<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Middleware;
use App\Models\Auteur;
use App\Models\Livre;

final class LivreController extends Controller
{
    private Livre $livres;

    public function __construct()
    {
        $this->livres = new Livre();
    }

    public function index(): void
    {
        $q = trim($_GET['q'] ?? '') ?: null;
        $categorie = isset($_GET['categorie']) && $_GET['categorie'] !== '' ? (int)$_GET['categorie'] : null;
        $this->render('livres/index', [
            'title' => 'Catalogue',
            'livres' => $this->livres->findAllWithDetails($q, $categorie),
            'categories' => $this->livres->categories(),
            'q' => $q,
            'categorie' => $categorie,
        ]);
    }

    public function show(string $id): void
    {
        $livre = $this->livres->findWithAuteurs((int)$id);
        if (!$livre) {
            $this->flash('Livre introuvable.', 'error');
            $this->redirect('/livres');
        }
        $this->render('livres/show', ['title' => $livre['titre'], 'livre' => $livre]);
    }

    public function create(): void
    {
        Middleware::requireAdmin();
        $this->form('livres/create', ['title' => 'Ajouter un livre']);
    }

    public function store(): void
    {
        Middleware::requireAdmin();
        $id = $this->livres->create($this->payload());
        $this->livres->attachAuteurs($id, $_POST['auteurs'] ?? []);
        $this->flash('Livre ajoute.');
        $this->redirect('/livres');
    }

    public function edit(string $id): void
    {
        Middleware::requireAdmin();
        $this->form('livres/edit', ['title' => 'Modifier', 'livre' => $this->livres->find((int)$id)]);
    }

    public function update(string $id): void
    {
        Middleware::requireAdmin();
        $this->livres->update((int)$id, $this->payload());
        $this->livres->attachAuteurs((int)$id, $_POST['auteurs'] ?? []);
        $this->flash('Livre modifie.');
        $this->redirect('/livres/' . $id);
    }

    public function destroy(string $id): void
    {
        Middleware::requireAdmin();
        $this->livres->delete((int)$id);
        $this->flash('Livre supprime.');
        $this->redirect('/livres');
    }

    public function apiIndex(): void
    {
        $this->json($this->livres->findAllWithDetails());
    }

    public function apiShow(string $id): void
    {
        $this->json($this->livres->findWithAuteurs((int)$id) ?? ['error' => 'Introuvable'], 200);
    }

    private function form(string $view, array $data): void
    {
        $auteurs = (new Auteur())->findAll();
        $data['auteurs'] = $auteurs;
        $data['categories'] = $this->livres->categories();
        $this->render($view, $data);
    }

    private function payload(): array
    {
        return [
            'titre' => trim($_POST['titre'] ?? ''),
            'isbn' => trim($_POST['isbn'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'categorie_id' => (int)($_POST['categorie_id'] ?? 1),
            'annee_publication' => (int)($_POST['annee_publication'] ?? date('Y')),
            'exemplaires_total' => (int)($_POST['exemplaires_total'] ?? 1),
            'exemplaires_disponibles' => (int)($_POST['exemplaires_disponibles'] ?? 1),
        ];
    }
}

