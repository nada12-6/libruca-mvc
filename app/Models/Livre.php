<?php
namespace App\Models;

use App\Core\Model;

final class Livre extends Model
{
    protected string $table = 'livres';

    public function findAllWithDetails(?string $q = null, ?int $categorieId = null): array
    {
        $where = [];
        $params = [];
        if ($q) {
            $where[] = '(l.titre LIKE :q OR l.isbn LIKE :q OR a.nom LIKE :q)';
            $params['q'] = '%' . $q . '%';
        }
        if ($categorieId) {
            $where[] = 'l.categorie_id = :categorie_id';
            $params['categorie_id'] = $categorieId;
        }
        $sql = "SELECT l.*, c.nom AS categorie,
                GROUP_CONCAT(CONCAT(a.prenom, ' ', a.nom) SEPARATOR ', ') AS auteurs
                FROM livres l
                LEFT JOIN categories c ON c.id = l.categorie_id
                LEFT JOIN livre_auteur la ON la.livre_id = l.id
                LEFT JOIN auteurs a ON a.id = la.auteur_id";
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' GROUP BY l.id ORDER BY l.created_at DESC';
        return $this->query($sql, $params);
    }

    public function findWithAuteurs(int $id): ?array
    {
        $livre = $this->queryOne('SELECT l.*, c.nom AS categorie FROM livres l LEFT JOIN categories c ON c.id = l.categorie_id WHERE l.id = :id', ['id' => $id]);
        if (!$livre) {
            return null;
        }
        $livre['auteurs'] = $this->query('SELECT a.* FROM auteurs a JOIN livre_auteur la ON la.auteur_id = a.id WHERE la.livre_id = :id', ['id' => $id]);
        return $livre;
    }

    public function categories(): array
    {
        return $this->query('SELECT * FROM categories ORDER BY nom');
    }

    public function attachAuteurs(int $livreId, array $auteurs): void
    {
        $this->execute('DELETE FROM livre_auteur WHERE livre_id = :id', ['id' => $livreId]);
        foreach ($auteurs as $auteurId) {
            $this->execute('INSERT INTO livre_auteur (livre_id, auteur_id) VALUES (:livre, :auteur)', [
                'livre' => $livreId,
                'auteur' => (int)$auteurId,
            ]);
        }
    }

    public function countAll(): int
    {
        return (int)$this->queryOne('SELECT COUNT(*) AS n FROM livres')['n'];
    }

    public function countDisponibles(): int
    {
        return (int)$this->queryOne('SELECT COUNT(*) AS n FROM livres WHERE exemplaires_disponibles > 0')['n'];
    }
}

