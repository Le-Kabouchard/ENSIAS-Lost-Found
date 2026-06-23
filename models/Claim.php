<?php

class Claim extends BaseModel
{
    public function create(array $data): bool
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO claims (found_item_id, user_id, note, status, created_at)
             VALUES (:found_item_id, :user_id, :note, :status, NOW())'
        );

        return $statement->execute([
            'found_item_id' => $data['found_item_id'],
            'user_id' => $data['user_id'],
            'note' => $data['note'],
            'status' => $data['status'] ?? 'pending',
        ]);
    }

    public function findPending(): array
    {
        $statement = $this->pdo->query(
            'SELECT c.*, fi.title AS item_title, fi.location AS item_location, u.name AS claimer_name, u.email AS claimer_email
             FROM claims c
             JOIN found_items fi ON c.found_item_id = fi.id
             JOIN users u ON c.user_id = u.id
             WHERE c.status = \'pending\'
             ORDER BY c.created_at DESC'
        );

        return $statement->fetchAll();
    }

    public function findByFoundItem(int $foundItemId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT c.*, u.name AS claimer_name, u.email AS claimer_email, a.name AS admin_name
             FROM claims c
             JOIN users u ON c.user_id = u.id
             LEFT JOIN users a ON c.admin_id = a.id
             WHERE c.found_item_id = :found_item_id
             ORDER BY c.created_at DESC'
        );
        $statement->execute(['found_item_id' => $foundItemId]);

        return $statement->fetchAll();
    }

    public function findByUser(int $userId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT c.*, fi.title AS item_title, fi.location AS item_location, fi.status AS item_status, a.name AS admin_name
             FROM claims c
             JOIN found_items fi ON c.found_item_id = fi.id
             LEFT JOIN users a ON c.admin_id = a.id
             WHERE c.user_id = :user_id
             ORDER BY c.created_at DESC'
        );
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }

    public function userHasPendingClaim(int $foundItemId, int $userId): bool
    {
        $statement = $this->pdo->prepare(
            'SELECT COUNT(*) FROM claims WHERE found_item_id = :found_item_id AND user_id = :user_id AND status = \'pending\''
        );
        $statement->execute([
            'found_item_id' => $foundItemId,
            'user_id' => $userId,
        ]);

        return (int) $statement->fetchColumn() > 0;
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM claims WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function approve(int $id, int $adminId): bool
    {
        try {
            $this->pdo->beginTransaction();

            $statement = $this->pdo->prepare(
                'UPDATE claims SET status = \'approved\', admin_id = :admin_id, reviewed_at = NOW() WHERE id = :id'
            );
            $statement->execute(['admin_id' => $adminId, 'id' => $id]);

            $claim = $this->findById($id);
            if (!$claim) {
                $this->pdo->rollBack();
                return false;
            }

            $updateItem = $this->pdo->prepare('UPDATE found_items SET status = \'claimed\' WHERE id = :found_item_id');
            $updateItem->execute(['found_item_id' => $claim['found_item_id']]);

            $this->pdo->commit();
            return true;
        } catch (Exception $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            return false;
        }
    }

    public function reject(int $id, int $adminId): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE claims SET status = \'rejected\', admin_id = :admin_id, reviewed_at = NOW() WHERE id = :id'
        );

        return $statement->execute(['admin_id' => $adminId, 'id' => $id]);
    }
}
