<?php
namespace App\Models;

use App\Core\Model;
use DateTimeImmutable;

final class Emprunt extends Model
{
    protected string $table = 'emprunts';

    public function borrow(int $userId, int $livreId): bool
    {
        $active = $this->queryOne('SELECT id FROM emprunts WHERE user_id = :u AND livre_id = :l AND statut = "actif"', ['u' => $userId, 'l' => $livreId]);
        if ($active) {
            return false;
        }
        $livre = $this->queryOne('SELECT exemplaires_disponibles FROM livres WHERE id = :id', ['id' => $livreId]);
        if (!$livre || (int)$livre['exemplaires_disponibles'] < 1) {
            return false;
        }
        $now = new DateTimeImmutable();
        $this->create([
            'user_id' => $userId,
            'livre_id' => $livreId,
            'date_emprunt' => $now->format('Y-m-d'),
            'date_retour_prevue' => $now->modify('+14 days')->format('Y-m-d'),
            'statut' => 'actif',
        ]);
        $this->execute('UPDATE livres SET exemplaires_disponibles = exemplaires_disponibles - 1 WHERE id = :id', ['id' => $livreId]);
        return true;
    }

    public function returnBook(int $empruntId, int $userId): bool
    {
        $emprunt = $this->queryOne('SELECT * FROM emprunts WHERE id = :id AND user_id = :user AND statut = "actif"', ['id' => $empruntId, 'user' => $userId]);
        if (!$emprunt) {
            return false;
        }
        $this->update($empruntId, ['date_retour_effective' => date('Y-m-d'), 'statut' => 'retourne']);
        $this->execute('UPDATE livres SET exemplaires_disponibles = exemplaires_disponibles + 1 WHERE id = :id', ['id' => $emprunt['livre_id']]);
        return true;
    }

    public function mine(int $userId): array
    {
        return $this->query('SELECT e.*, l.titre FROM emprunts e JOIN livres l ON l.id = e.livre_id WHERE e.user_id = :id ORDER BY e.id DESC', ['id' => $userId]);
    }

    public function stats(): array
    {
        return [
            'actifs' => (int)$this->queryOne('SELECT COUNT(*) n FROM emprunts WHERE statut = "actif"')['n'],
            'retards' => (int)$this->queryOne('SELECT COUNT(*) n FROM emprunts WHERE statut = "actif" AND date_retour_prevue < CURDATE()')['n'],
            'top' => $this->query('SELECT l.titre, COUNT(*) total FROM emprunts e JOIN livres l ON l.id = e.livre_id GROUP BY l.id ORDER BY total DESC LIMIT 5'),
        ];
    }
}

