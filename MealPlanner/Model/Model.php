<?php
/** Shared PDO base for small, readable data models. */
class Model
{
    protected PDO $db;
    public function __construct(PDO $db) { $this->db = $db; }
    protected function one(string $sql, array $params = []): ?array
    {
        $stmt = $this->db->prepare($sql); $stmt->execute($params);
        $row = $stmt->fetch(PDO::FETCH_ASSOC); return $row ?: null;
    }
    protected function all(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql); $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
