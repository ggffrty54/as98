<?php
require_once __DIR__ . '/../../core/Database.php';

final class User
{
    public static function create(
        string $name,
        string $email,
        string $passwordHash
    ): int {
        $stmt = Database::connection()->prepare(
            'INSERT INTO users (name, email, password_hash)
             VALUES (:name, :email, :password_hash)'
        );
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password_hash' => $passwordHash,
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, name, email, password_hash
             FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user === false ? null : $user;
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, name, email, created_at
             FROM users WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user === false ? null : $user;
    }

    public static function updatePasswordHash(
        int $id,
        string $passwordHash
    ): void {
        $stmt = Database::connection()->prepare(
            'UPDATE users SET password_hash = :hash WHERE id = :id'
        );
        $stmt->execute(['hash' => $passwordHash, 'id' => $id]);
    }
    
    public static function updateName(int $id, string $name): bool
    {
        $stmt = Database::connection()->prepare(
            'UPDATE users SET name = :name WHERE id = :id'
        );
        return $stmt->execute([
            'name' => $name,
            'id' => $id,
        ]);
    }

}
