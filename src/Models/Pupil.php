<?php
namespace App\Models;

use App\Config\Database;

final class Pupil
{
    public static function all(string $search = ''): array
    {
        $sql = 'SELECT p.*, pa.full_name AS parent_name
                FROM pupils p JOIN parents pa ON pa.parent_id = p.parent_id';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE p.full_name LIKE :search_name OR p.class_name LIKE :search_class OR pa.full_name LIKE :search_parent';
            $term = '%' . $search . '%';
            $params['search_name'] = $term;
            $params['search_class'] = $term;
            $params['search_parent'] = $term;
        }
        $sql .= ' ORDER BY p.full_name';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM pupils WHERE pupil_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO pupils (full_name, dob, class_name, parent_id)
             VALUES (:full_name, :dob, :class_name, :parent_id)'
        );
        $stmt->execute($data);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE pupils SET full_name=:full_name, dob=:dob, class_name=:class_name, parent_id=:parent_id
             WHERE pupil_id=:id'
        );
        $stmt->execute($data + ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM pupils WHERE pupil_id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function count(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM pupils')->fetchColumn();
    }
}
