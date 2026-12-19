<?php
class UserModel extends Model
{
    public function register(string $name, string $username, string $email, string $role, string $password): bool
    {
        if ($this->one('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1', [$username, $email])) return false;
        $stmt = $this->db->prepare('INSERT INTO users (name, username, email, role, password_hash) VALUES (?, ?, ?, ?, ?)');
        return $stmt->execute([$name, $username, $email, $role, password_hash($password, PASSWORD_DEFAULT)]);
    }
    public function login(string $identity, string $password): ?array
    {
        $user = $this->one('SELECT id,name,username,email,role,password_hash,is_active FROM users WHERE username = ? OR email = ? LIMIT 1', [$identity, $identity]);
        if (!$user || !(int)$user['is_active'] || !password_verify($password, $user['password_hash'])) return null;
        unset($user['password_hash']); return $user;
    }
    public function adminExists(): bool
    { return (int)$this->db->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn() > 0; }
    public function findById(int $id): ?array
    { return $this->one('SELECT id,name,username,email,role,is_active FROM users WHERE id = ?', [$id]); }
}
