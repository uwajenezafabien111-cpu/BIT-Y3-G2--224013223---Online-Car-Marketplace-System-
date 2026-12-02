<?php
require_once __DIR__ . '/../../core/Model.php';

class Car extends Model
{
   public function allWithSeller(): array
{
    return $this->db->query(
        'SELECT c.*, u.username AS seller_name
         FROM cars c
         JOIN users u ON u.user_id = c.seller_id
         ORDER BY c.car_id DESC' // <--- FIXED
    )->fetchAll();
}

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT c.*, u.username AS seller_name, u.email AS seller_email
             FROM cars c JOIN users u ON u.user_id = c.seller_id
             WHERE c.car_id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

      public function bySeller(int $sellerId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM cars WHERE seller_id = ? ORDER BY car_id DESC' // <--- FIXED
        );
        $stmt->execute([$sellerId]);
        return $stmt->fetchAll();
    }

    public function create(int $sellerId, array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO cars (seller_id, make, model, year, price, mileage, status, image)
             VALUES (?,?,?,?,?,?,?,?)'
        );
        $stmt->execute([
            $sellerId, $d['make'], $d['model'], $d['year'],
            $d['price'], $d['mileage'], $d['status'], $d['image'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $d): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE cars SET make=?, model=?, year=?, price=?, mileage=?, status=?, image=? WHERE car_id=?'
        );
        return $stmt->execute([
            $d['make'], $d['model'], $d['year'], $d['price'],
            $d['mileage'], $d['status'], $d['image'] ?? null, $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM cars WHERE car_id=?');
        return $stmt->execute([$id]);
    }

    public function count(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM cars')->fetchColumn();
    }

    /** Live search used by the JSON API. */
    public function search(array $f): array
    {
        $sql = 'SELECT c.car_id, c.make, c.model, c.year, c.price, c.mileage, c.status, c.image
                FROM cars c WHERE 1=1';
        $params = [];

        if (!empty($f['make']))  { $sql .= ' AND c.make LIKE ?';  $params[] = '%' . $f['make'] . '%'; }
        if (!empty($f['model'])) { $sql .= ' AND c.model LIKE ?'; $params[] = '%' . $f['model'] . '%'; }
        if (!empty($f['year']))  { $sql .= ' AND c.year = ?';     $params[] = (int)$f['year']; }
        if (!empty($f['min_price'])) { $sql .= ' AND c.price >= ?'; $params[] = (float)$f['min_price']; }
        if (!empty($f['max_price'])) { $sql .= ' AND c.price <= ?'; $params[] = (float)$f['max_price']; }

        $sql .= ' ORDER BY c.car_id DESC LIMIT 60';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}