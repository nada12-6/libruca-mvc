<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Middleware;
use App\Models\Emprunt;

final class EmpruntController extends Controller
{
    private Emprunt $emprunts;

    public function __construct()
    {
        $this->emprunts = new Emprunt();
    }

    public function store(string $id): void
    {
        Middleware::requireAuth();
        $ok = $this->emprunts->borrow((int)$this->user()['id'], (int)$id);
        $this->flash($ok ? 'Livre emprunte.' : 'Emprunt impossible.', $ok ? 'success' : 'error');
        $this->redirect('/livres/' . $id);
    }

    public function returnBook(string $id): void
    {
        Middleware::requireAuth();
        $this->emprunts->returnBook((int)$id, (int)$this->user()['id']);
        $this->flash('Retour enregistre.');
        $this->redirect('/mes-emprunts');
    }

    public function mine(): void
    {
        Middleware::requireAuth();
        $this->render('emprunts/mes-emprunts', [
            'title' => 'Mes emprunts',
            'emprunts' => $this->emprunts->mine((int)$this->user()['id']),
        ]);
    }
}

