<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Livre;

final class HomeController extends Controller
{
    public function index(): void
    {
        $livres = new Livre();
        $this->render('home/index', [
            'title' => 'Accueil - LibrUCA',
            'recentLivres' => array_slice($livres->findAllWithDetails(), 0, 6),
            'stats' => [
                'total_livres' => $livres->countAll(),
                'livres_dispos' => $livres->countDisponibles(),
            ],
        ]);
    }
}

