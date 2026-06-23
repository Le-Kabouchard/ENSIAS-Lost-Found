<?php

class ItemController extends BaseModel
{
    public function getLostItems(?string $search = null): array
    {
        $lostModel = new LostItem($this->pdo);
        return $lostModel->getAll($search);
    }

    public function getFoundItems(?string $search = null): array
    {
        $foundModel = new FoundItem($this->pdo);
        return $foundModel->getAll($search);
    }

    public function getLostItemById(int $id): ?array
    {
        $lostModel = new LostItem($this->pdo);
        return $lostModel->findById($id);
    }

    public function getFoundItemById(int $id): ?array
    {
        $foundModel = new FoundItem($this->pdo);
        return $foundModel->findById($id);
    }

    public function getUserLostItems(int $userId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT li.*, u.name AS reporter_name FROM lost_items li JOIN users u ON li.user_id = u.id WHERE li.user_id = :user_id ORDER BY li.created_at DESC'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function getUserFoundItems(int $userId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT fi.*, u.name AS reporter_name FROM found_items fi JOIN users u ON fi.user_id = u.id WHERE fi.user_id = :user_id ORDER BY fi.created_at DESC'
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }

    public function getTopMatchesForUser(int $userId): array
    {
        $matches = [];

        foreach ($this->getUserLostItems($userId) as $lost) {
            foreach (ItemMatch::findMatchesForLost($this->pdo, $lost) as $match) {
                $matches[] = [
                    'source_type' => 'lost',
                    'source_title' => $lost['title'],
                    'match_type' => 'found',
                    'match' => $match,
                ];
            }
        }

        foreach ($this->getUserFoundItems($userId) as $found) {
            foreach (ItemMatch::findMatchesForFound($this->pdo, $found) as $match) {
                $matches[] = [
                    'source_type' => 'found',
                    'source_title' => $found['title'],
                    'match_type' => 'lost',
                    'match' => $match,
                ];
            }
        }

        usort($matches, fn ($a, $b) => $b['match']['match_score'] <=> $a['match']['match_score']);

        return array_slice($matches, 0, 5);
    }

    public function createLost(array $data, array $file): bool
    {
        $imageUpload = $this->uploadImage($file);

        if ($imageUpload === false) {
            return false;
        }

        $data['image'] = $imageUpload ?? '';
        $data['user_id'] = $_SESSION['user_id'] ?? null;

        if (empty($data['user_id'])) {
            flash('error', 'You must be logged in to report a lost item.');
            return false;
        }

        return (new LostItem($this->pdo))->create($data);
    }

    public function createFound(array $data, array $file): bool
    {
        $imageUpload = $this->uploadImage($file);

        if ($imageUpload === false) {
            return false;
        }

        $data['image'] = $imageUpload ?? '';
        $data['user_id'] = $_SESSION['user_id'] ?? null;

        if (empty($data['user_id'])) {
            flash('error', 'You must be logged in to report a found item.');
            return false;
        }

        return (new FoundItem($this->pdo))->create($data);
    }

    public function updateLost(int $id, array $data, array $file): bool
    {
        $existing = (new LostItem($this->pdo))->findById($id);

        if (!$existing || $existing['user_id'] !== ($_SESSION['user_id'] ?? null)) {
            flash('error', 'You are not authorized to update this report.');
            return false;
        }

        $imageUpload = $this->uploadImage($file);
        if ($imageUpload === false) {
            return false;
        }

        $data['image'] = $imageUpload ?? $existing['image'];
        $data['id'] = $id;

        if (!empty($imageUpload) && !empty($existing['image'])) {
            $this->deleteImage($existing['image']);
        }

        return (new LostItem($this->pdo))->update($data);
    }

    public function updateFound(int $id, array $data, array $file): bool
    {
        $existing = (new FoundItem($this->pdo))->findById($id);

        if (!$existing || $existing['user_id'] !== ($_SESSION['user_id'] ?? null)) {
            flash('error', 'You are not authorized to update this report.');
            return false;
        }

        $imageUpload = $this->uploadImage($file);
        if ($imageUpload === false) {
            return false;
        }

        $data['image'] = $imageUpload ?? $existing['image'];
        $data['id'] = $id;

        if (!empty($imageUpload) && !empty($existing['image'])) {
            $this->deleteImage($existing['image']);
        }

        return (new FoundItem($this->pdo))->update($data);
    }

    public function deleteLost(int $id): bool
    {
        $existing = (new LostItem($this->pdo))->findById($id);

        if (!$existing || $existing['user_id'] !== ($_SESSION['user_id'] ?? null)) {
            flash('error', 'You are not authorized to delete this report.');
            return false;
        }

        if (!empty($existing['image'])) {
            $this->deleteImage($existing['image']);
        }

        return (new LostItem($this->pdo))->delete($id);
    }

    public function deleteFound(int $id): bool
    {
        $existing = (new FoundItem($this->pdo))->findById($id);

        if (!$existing || $existing['user_id'] !== ($_SESSION['user_id'] ?? null)) {
            flash('error', 'You are not authorized to delete this report.');
            return false;
        }

        if (!empty($existing['image'])) {
            $this->deleteImage($existing['image']);
        }

        return (new FoundItem($this->pdo))->delete($id);
    }

    private function uploadImage(array $file)
    {
        if (empty($file['name']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            flash('error', 'Unable to upload image.');
            return false;
        }

        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowed, true)) {
            flash('error', 'Only JPG, PNG and GIF image types are allowed.');
            return false;
        }

        $filename = uniqid('upload_', true) . '.' . $extension;
        $destination = __DIR__ . '/../public/uploads/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            flash('error', 'Unable to upload image.');
            return false;
        }

        return $filename;
    }

    private function deleteImage(string $filename): void
    {
        $path = __DIR__ . '/../public/uploads/' . $filename;
        if (file_exists($path)) {
            unlink($path);
        }
    }

    public function getMatches(array $item, string $type): array
    {
        if ($type === 'lost') {
            return ItemMatch::findMatchesForLost($this->pdo, $item);
        }

        return ItemMatch::findMatchesForFound($this->pdo, $item);
    }
}
