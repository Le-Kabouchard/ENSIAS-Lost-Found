<?php

class LostItem extends BaseModel
{
    public function create(array $data): bool
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO lost_items (title, description, category, date_lost, location, image, user_id, created_at)
             VALUES (:title, :description, :category, :date_lost, :location, :image, :user_id, NOW())'
        );

        return $statement->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'category' => $data['category'],
            'date_lost' => $data['date_lost'],
            'location' => $data['location'],
            'image' => $data['image'],
            'user_id' => $data['user_id'],
        ]);
    }

    public function getAll(?string $search = null): array
    {
        $sql = 'SELECT li.*, u.name AS reporter_name FROM lost_items li JOIN users u ON li.user_id = u.id';

        if ($search) {
            $sql .= ' WHERE li.title LIKE :search OR li.description LIKE :search OR li.category LIKE :search OR li.location LIKE :search';
            $statement = $this->pdo->prepare($sql);
            $statement->execute(['search' => '%' . $search . '%']);
        } else {
            $sql .= ' ORDER BY li.created_at DESC';
            $statement = $this->pdo->query($sql);
        }

        return $statement->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT li.*, u.name AS reporter_name FROM lost_items li JOIN users u ON li.user_id = u.id WHERE li.id = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);

        return $statement->fetch() ?: null;
    }

    public function update(array $data): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE lost_items SET title = :title, description = :description, category = :category, date_lost = :date_lost,
             location = :location, image = :image WHERE id = :id'
        );

        return $statement->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'category' => $data['category'],
            'date_lost' => $data['date_lost'],
            'location' => $data['location'],
            'image' => $data['image'],
            'id' => $data['id'],
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM lost_items WHERE id = :id');
        return $statement->execute(['id' => $id]);
    }
}
