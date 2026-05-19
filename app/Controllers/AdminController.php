<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Middleware;
use App\Models\Emprunt;
use App\Models\Livre;

final class AdminController extends Controller
{
    public function dashboard(): void
    {
        Middleware::requireAdmin();
        $livres = new Livre();
        $emprunts = new Emprunt();
        $this->render('admin/dashboard', [
            'title' => 'Dashboard admin',
            'stats' => [
                'livres' => $livres->countAll(),
                'disponibles' => $livres->countDisponibles(),
            ] + $emprunts->stats(),
        ]);
    }
}

