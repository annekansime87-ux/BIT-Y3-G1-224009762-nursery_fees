<?php
namespace App\Models;

use App\Config\Database;

final class Fee
{
    public static function all(string $search = '', string $status = ''): array
    {
        $sql = 'SELECT f.*, p.full_name AS pupil_name, p.class_name
                FROM fees f JOIN pupils p ON p.pupil_id = f.pupil_id WHERE 1=1';
        $params = [];
        if ($search !== '') {
            $sql .= ' AND (p.full_name LIKE :search_name OR f.term LIKE :search_term)';
            $params['search_name'] = '%' . $search . '%';
            $params['search_term'] = '%' . $search . '%';
        }
        if ($status !== '') {
            $sql .= ' AND f.status = :status';
            $params['status'] = $status;
        }
        $sql .= ' ORDER BY f.fee_id DESC';
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM fees WHERE fee_id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function findForReceipt(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT f.*, p.full_name AS pupil_name, p.class_name,
                    parent.full_name AS parent_name, parent.phone AS parent_phone,
                    parent.email AS parent_email
             FROM fees f
             JOIN pupils p ON p.pupil_id = f.pupil_id
             JOIN parents parent ON parent.parent_id = p.parent_id
             WHERE f.fee_id = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO fees (pupil_id, term, amount_due, amount_paid, status)
             VALUES (:pupil_id, :term, :amount_due, :amount_paid, :status)'
        );
        $stmt->execute($data);
        return (int) Database::connection()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = Database::connection()->prepare(
            'UPDATE fees SET pupil_id=:pupil_id, term=:term, amount_due=:amount_due,
             amount_paid=:amount_paid, status=:status WHERE fee_id=:id'
        );
        $stmt->execute($data + ['id' => $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connection()->prepare('DELETE FROM fees WHERE fee_id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function count(): int
    {
        return (int) Database::connection()->query('SELECT COUNT(*) FROM fees')->fetchColumn();
    }

    public static function totals(): array
    {
        return Database::connection()->query(
            "SELECT COALESCE(SUM(amount_due),0) AS due,
                    COALESCE(SUM(amount_paid),0) AS paid,
                    SUM(status='Paid') AS paid_records,
                    SUM(status='Pending') AS pending_records
             FROM fees"
        )->fetch();
    }
}
