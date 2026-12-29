<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

final class User extends Model
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        return $this->findBy('email', $email);
    }

    public function createUser(string $name, string $email, string $password, string $role = 'editor'): int
    {
        return $this->create([
            'name'          => $name,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role'          => $role,
            'is_active'     => 1,
        ]);
    }

    public function updatePassword(int $id, string $password): void
    {
        $this->update($id, [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'reset_token'   => null,
            'reset_expires' => null,
        ]);
    }

    public function setResetToken(int $id, string $token, string $expires): void
    {
        $this->update($id, ['reset_token' => hash('sha256', $token), 'reset_expires' => $expires]);
    }

    public function findByResetToken(string $token): ?array
    {
        return Database::one(
            'SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1',
            [hash('sha256', $token)]
        );
    }

    public function admins(): array
    {
        return Database::all("SELECT * FROM users ORDER BY role ASC, name ASC");
    }
}
