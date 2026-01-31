<?php
/**
 * Classe de base pour tous les modèles
 * Edusphere - Plateforme E-Learning
 */

namespace App\Models;

use Database;

abstract class Model {
    protected Database $db;
    protected string $table;
    protected string $primaryKey = 'id';

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function find(string $id): ?array {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }

    public function all(): array {
        $sql = "SELECT * FROM {$this->table}";
        return $this->db->fetchAll($sql);
    }

    public function where(string $column, $value, string $operator = '='): array {
        $sql = "SELECT * FROM {$this->table} WHERE {$column} {$operator} :value";
        return $this->db->fetchAll($sql, ['value' => $value]);
    }

    public function findWhere(array $conditions): ?array {
        $whereClauses = [];
        $params = [];
        foreach ($conditions as $column => $value) {
            $whereClauses[] = "{$column} = :{$column}";
            $params[$column] = $value;
        }
        $sql = "SELECT * FROM {$this->table} WHERE " . implode(' AND ', $whereClauses) . " LIMIT 1";
        return $this->db->fetchOne($sql, $params);
    }

    public function create(array $data): string {
        $data['id'] = $this->generateUUID();
        $this->db->insert($this->table, $data);
        return $data['id'];
    }

    public function update(string $id, array $data): bool {
        $rows = $this->db->update($this->table, $data, "{$this->primaryKey} = :id", ['id' => $id]);
        return $rows > 0;
    }

    public function delete(string $id): bool {
        $rows = $this->db->delete($this->table, "{$this->primaryKey} = :id", ['id' => $id]);
        return $rows > 0;
    }

    public function count(array $conditions = []): int {
        if (empty($conditions)) {
            $sql = "SELECT COUNT(*) as count FROM {$this->table}";
            $result = $this->db->fetchOne($sql);
        } else {
            $whereClauses = [];
            $params = [];
            foreach ($conditions as $column => $value) {
                $whereClauses[] = "{$column} = :{$column}";
                $params[$column] = $value;
            }
            $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE " . implode(' AND ', $whereClauses);
            $result = $this->db->fetchOne($sql, $params);
        }
        return (int) ($result['count'] ?? 0);
    }

    protected function generateUUID(): string {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }

    public function paginate(int $page = 1, int $perPage = 10, array $conditions = [], string $orderBy = 'created_at DESC'): array {
        $offset = ($page - 1) * $perPage;
        
        if (empty($conditions)) {
            $sql = "SELECT * FROM {$this->table} ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}";
            $items = $this->db->fetchAll($sql);
            $total = $this->count();
        } else {
            $whereClauses = [];
            $params = [];
            foreach ($conditions as $column => $value) {
                $whereClauses[] = "{$column} = :{$column}";
                $params[$column] = $value;
            }
            $whereStr = implode(' AND ', $whereClauses);
            $sql = "SELECT * FROM {$this->table} WHERE {$whereStr} ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}";
            $items = $this->db->fetchAll($sql, $params);
            $total = $this->count($conditions);
        }

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => ceil($total / $perPage)
        ];
    }
}
