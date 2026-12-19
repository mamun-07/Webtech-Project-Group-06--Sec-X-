<?php
class AdminModel extends Model
{
    public function getStats(): array
    {
        $result = [];
        foreach (['users','recipes','meal_plan','nutrition_log'] as $table) {
            // Table names are fixed constants in this list, never user input.
            $result[$table] = (int)$this->db->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
        }
        $result['active'] = (int)$this->db->query('SELECT COUNT(*) FROM users WHERE is_active = 1')->fetchColumn();
        $result['users'] = (int)$result['users']; $result['recipes'] = (int)$result['recipes'];
        return $result;
    }
    public function getUsers(): array
    { return $this->all('SELECT id,name,username,email,role,is_active,created_at FROM users ORDER BY created_at DESC'); }
    public function changeStatus(int $id, int $active, int $currentUserId): bool
    {
        if ($id === $currentUserId) return false;
        try {
            $this->db->beginTransaction();
            $user = $this->one('SELECT id,role,is_active FROM users WHERE id = ? FOR UPDATE', [$id]);
            if (!$user) { $this->db->rollBack(); return false; }
            if ($user['role'] === 'admin' && !$active && (int)$user['is_active'] && (int)$this->db->query("SELECT COUNT(*) FROM users WHERE role='admin' AND is_active=1")->fetchColumn() <= 1) {
                $this->db->rollBack(); return false;
            }
            $stmt = $this->db->prepare('UPDATE users SET is_active = ? WHERE id = ?');
            $stmt->execute([$active ? 1 : 0, $id]); $this->db->commit(); return true;
        } catch (Throwable $e) { if ($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
    }
    public function deleteUser(int $id, int $currentUserId): bool
    {
        if ($id === $currentUserId) return false;
        try {
            $this->db->beginTransaction();
            $user = $this->one('SELECT id,role,is_active FROM users WHERE id = ? FOR UPDATE', [$id]);
            if (!$user) { $this->db->rollBack(); return false; }
            if ($user['role'] === 'admin' && (int)$user['is_active'] && (int)$this->db->query("SELECT COUNT(*) FROM users WHERE role='admin' AND is_active=1")->fetchColumn() <= 1) {
                $this->db->rollBack(); return false;
            }
            $stmt = $this->db->prepare('DELETE FROM users WHERE id = ?'); $stmt->execute([$id]);
            $this->db->commit(); return $stmt->rowCount() === 1;
        } catch (Throwable $e) { if ($this->db->inTransaction()) $this->db->rollBack(); throw $e; }
    }
}
