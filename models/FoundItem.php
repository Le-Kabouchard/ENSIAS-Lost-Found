<?php

class FoundItem extends BaseModel
{
    public function create(array $data): bool
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO found_items (title, description, category, date_found, location, image, user_id, created_at)
             VALUES (:title, :description, :category, :date_found, :location, :image, :user_id, NOW())'
        );

        return $statement->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'category' => $data['category'],
            'date_found' => $data['date_found'],
            'location' => $data['location'],
            'image' => $data['image'],
            'user_id' => $data['user_id'],
        ]);
    }

    public function getAll(?string $search = null): array
    {
        $sql = 'SELECT fi.*, u.name AS reporter_name FROM found_items fi JOIN users u ON fi.user_id = u.id';

        if ($search) {
            $sql .= ' WHERE fi.title LIKE :s1 OR fi.description LIKE :s2 OR fi.category LIKE :s3 OR fi.location LIKE :s4';
            $statement = $this->pdo->prepare($sql);
            $param = '%' . $search . '%';
            $statement->execute([
                's1' => $param,
                's2' => $param,
                's3' => $param,
                's4' => $param,
            ]);
        } else {
            $sql .= ' ORDER BY fi.created_at DESC';
            $statement = $this->pdo->query($sql);
        }

        return $statement->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT fi.*, u.name AS reporter_name FROM found_items fi JOIN users u ON fi.user_id = u.id WHERE fi.id = :id LIMIT 1'
        );
        $statement->execute(['id' => $id]);

        return $statement->fetch() ?: null;
    }

    public function update(array $data): bool
    {
        $statement = $this->pdo->prepare(
            'UPDATE found_items SET title = :title, description = :description, category = :category, date_found = :date_found,
             location = :location, image = :image WHERE id = :id'
        );

        return $statement->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'category' => $data['category'],
            'date_found' => $data['date_found'],
            'location' => $data['location'],
            'image' => $data['image'],
            'id' => $data['id'],
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM found_items WHERE id = :id');
        return $statement->execute(['id' => $id]);
    }
}
