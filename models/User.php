<?php

class User extends BaseModel
{
    public static function findByEmail(PDO $pdo, string $email): ?array
    {
        $statement = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);
        return $statement->fetch() ?: null;
    }

    public static function findById(PDO $pdo, int $id): ?array
    {
        $statement = $pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public static function emailExists(PDO $pdo, string $email): bool
    {
        return (bool) self::findByEmail($pdo, $email);
    }

    public static function create(PDO $pdo, string $name, string $email, string $passwordHash, string $role): bool
    {
        $statement = $pdo->prepare(
            'INSERT INTO users (name, email, password, role, cndp_consent, created_at) VALUES (:name, :email, :password, :role, 1, NOW())'
        );

        return $statement->execute([
            'name' => $name,
            'email' => $email,
            'password' => $passwordHash,
            'role' => $role,
        ]);
    }

    public static function updateProfile(PDO $pdo, int $id, string $name, string $email, ?string $image = null): bool
    {
        $statement = $pdo->prepare('UPDATE users SET name = :name, email = :email, image = :image WHERE id = :id');
        return $statement->execute([
            'name' => $name,
            'email' => $email,
            'image' => $image,
            'id' => $id,
        ]);
    }

    public static function emailExistsForOther(PDO $pdo, string $email, int $excludeId): bool
    {
        $statement = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = :email AND id != :id');
        $statement->execute(['email' => $email, 'id' => $excludeId]);
        return (int) $statement->fetchColumn() > 0;
    }

    public static function updatePassword(PDO $pdo, int $id, string $passwordHash): bool
    {
        $statement = $pdo->prepare('UPDATE users SET password = :password WHERE id = :id');
        return $statement->execute([
            'password' => $passwordHash,
            'id' => $id,
        ]);
    }

    public static function findAll(PDO $pdo): array
    {
        $statement = $pdo->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC');
        return $statement->fetchAll();
    }
}
