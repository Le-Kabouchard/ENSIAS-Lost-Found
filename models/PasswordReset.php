<?php

class PasswordReset extends BaseModel
{
    public function createToken(string $email): ?string
    {
        $token = bin2hex(random_bytes(16));
        $tokenHash = password_hash($token, PASSWORD_DEFAULT);
        $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

        $statement = $this->pdo->prepare(
            'INSERT INTO password_resets (email, token_hash, expires_at, used, created_at)
             VALUES (:email, :token_hash, :expires_at, 0, NOW())'
        );

        if ($statement->execute([
            'email' => $email,
            'token_hash' => $tokenHash,
            'expires_at' => $expiresAt,
        ])) {
            return $token;
        }

        return null;
    }

    public function findByToken(string $token): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT * FROM password_resets WHERE used = 0 AND expires_at > NOW()'
        );
        $statement->execute();
        $rows = $statement->fetchAll();

        foreach ($rows as $row) {
            if (password_verify($token, $row['token_hash'])) {
                return $row;
            }
        }

        return null;
    }

    public function markUsed(int $id): bool
    {
        $statement = $this->pdo->prepare('UPDATE password_resets SET used = 1 WHERE id = :id');
        return $statement->execute(['id' => $id]);
    }
}
