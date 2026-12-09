<?php
require_once __DIR__ . '/../../core/Model.php';

class Enquiry extends Model
{
    public function create(int $carId, int $buyerId, string $name, string $phone, string $message): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO enquiries (car_id, buyer_id, buyer_name, buyer_phone, message)
             VALUES (?,?,?,?,?)'
        );
        $stmt->execute([$carId, $buyerId, $name, $phone, $message]);
        return (int)$this->db->lastInsertId();
    }

    public function bySeller(int $sellerId): array
    {
        $stmt = $this->db->prepare(
            'SELECT e.*, c.make, c.model, c.year
             FROM enquiries e
             JOIN cars c ON c.car_id = e.car_id
             WHERE c.seller_id = ?
             ORDER BY e.created_at DESC'
        );
        $stmt->execute([$sellerId]);
        return $stmt->fetchAll();
    }

    public function byBuyer(int $buyerId): array
    {
        $stmt = $this->db->prepare(
            'SELECT e.*, c.make, c.model, c.year
             FROM enquiries e
             JOIN cars c ON c.car_id = e.car_id
             WHERE e.buyer_id = ?
             ORDER BY e.created_at DESC'
        );
        $stmt->execute([$buyerId]);
        return $stmt->fetchAll();
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT e.*, c.make, c.model, c.year, u.username AS buyer_username
             FROM enquiries e
             JOIN cars c ON c.car_id = e.car_id
             JOIN users u ON u.user_id = e.buyer_id
             ORDER BY e.created_at DESC'
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM enquiries WHERE enquiry_id=?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function update(int $id, string $name, string $phone, string $message): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE enquiries SET buyer_name=?, buyer_phone=?, message=? WHERE enquiry_id=?'
        );
        return $stmt->execute([$name, $phone, $message, $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM enquiries WHERE enquiry_id=?');
        return $stmt->execute([$id]);
    }

    public function count(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM enquiries')->fetchColumn();
    }
}