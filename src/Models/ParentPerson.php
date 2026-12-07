<?php
namespace App\Models;

use App\Config\Database;

final class ParentPerson
{
    public static function all(string $search = ''): array
    {
        $sql = 'SELECT * FROM parents';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE full_name LIKE :search_name OR phone LIKE :search_phone OR email LIKE :search_email';
            $term = '%' . $search . '%';
            $params['search_name'] = $term;
            $params['search_phone'] = $term;
            $params['search_email'] = $term;
        }
        $sql .= ' ORDER BY full_name';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM parents WHERE parent_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO parents (full_name, phone, email) VALUES (:full_name, :phone, :email)'
        );
        $stmt->execute($data);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE parents SET full_name=:full_name, phone=:phone, email=:email WHERE parent_id=:id'
        );
        $stmt->execute($data + ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM parents WHERE parent_id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function count(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM parents')->fetchColumn();
    }
}
