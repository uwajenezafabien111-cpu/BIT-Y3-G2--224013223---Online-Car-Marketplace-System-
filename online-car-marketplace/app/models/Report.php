<?php
require_once __DIR__ . '/../../core/Model.php';

class Report extends Model
{
    public function create(int $carId, int $reportedBy, string $reason): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO reports (car_id, reported_by, reason, status) VALUES (?,?,?,?)'
        );
        $stmt->execute([$carId, $reportedBy, $reason, 'pending']);
        return (int)$this->db->lastInsertId();
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT r.*, c.make, c.model, c.year, u.username AS reporter
             FROM reports r
             JOIN cars c ON c.car_id = r.car_id
             JOIN users u ON u.user_id = r.reported_by
             ORDER BY r.created_at DESC'
        )->fetchAll();
    }

    public function findByCar(int $carId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM reports WHERE car_id=? ORDER BY created_at DESC');
        $stmt->execute([$carId]);
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE reports SET status=? WHERE report_id=?');
        return $stmt->execute([$status, $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM reports WHERE report_id=?');
        return $stmt->execute([$id]);
    }

    public function count(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM reports')->fetchColumn();
    }

    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM reports WHERE status=?');
        $stmt->execute([$status]);
        return (int)$stmt->fetchColumn();
    }
}