<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Very small base model providing common CRUD operations for a table.
 */
abstract class Model
{
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function find(int $id): ?array
    {
        return Database::one(
            sprintf('SELECT * FROM `%s` WHERE `%s` = ? LIMIT 1', $this->table, $this->primaryKey),
            [$id]
        );
    }

    public function findBy(string $column, mixed $value): ?array
    {
        return Database::one(
            sprintf('SELECT * FROM `%s` WHERE `%s` = ? LIMIT 1', $this->table, $column),
            [$value]
        );
    }

    public function all(string $orderBy = 'id DESC'): array
    {
        return Database::all(sprintf('SELECT * FROM `%s` ORDER BY %s', $this->table, $orderBy));
    }

    public function create(array $data): int
    {
        return Database::insert($this->table, $data);
    }

    public function update(int $id, array $data): int
    {
        return Database::update(
            $this->table,
            $data,
            sprintf('`%s` = :__id', $this->primaryKey),
            ['__id' => $id]
        );
    }

    public function delete(int $id): int
    {
        return Database::delete(
            $this->table,
            sprintf('`%s` = ?', $this->primaryKey),
            [$id]
        );
    }

    public function count(string $where = '', array $params = []): int
    {
        $sql = sprintf('SELECT COUNT(*) FROM `%s`', $this->table);
        if ($where !== '') {
            $sql .= ' WHERE ' . $where;
        }
        return (int) Database::scalar($sql, $params);
    }
}
