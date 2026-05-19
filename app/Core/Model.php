<?php
namespace App\Core;

use PDO;

abstract class Model
{
    protected string $table;
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        return $this->query("SELECT * FROM {$this->table} ORDER BY id DESC");
    }

    public function find(int $id): ?array
    {
        return $this->queryOne("SELECT * FROM {$this->table} WHERE id = :id", ['id' => $id]);
    }

    public function create(array $data): int
    {
        $cols = array_keys($data);
        $sql = "INSERT INTO {$this->table} (" . implode(', ', $cols) . ") VALUES (:" . implode(', :', $cols) . ")";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sets = array_map(fn($col) => "$col = :$col", array_keys($data));
        $data['id'] = $id;
        $stmt = $this->db->prepare("UPDATE {$this->table} SET " . implode(', ', $sets) . " WHERE id = :id");
        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        return $this->execute("DELETE FROM {$this->table} WHERE id = :id", ['id' => $id]) > 0;
    }

    protected function query(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    protected function queryOne(string $sql, array $params = []): ?array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    protected function execute(string $sql, array $params = []): int
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }
}

