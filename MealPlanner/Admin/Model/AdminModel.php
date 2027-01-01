<?php
// MODEL: everything the Admin needs (users and recipes)
require_once __DIR__ . "/../../db.php";

class AdminModel extends Database
{
    // 1. Count all users
    public function countUsers()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM users");
        $row = $result->fetch_assoc();
        return $row["total"];
    }

    // 2. Count the active users (is_active = 1)
    public function countActiveUsers()
    {
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM users WHERE is_active = 1");
        $row = $result->fetch_assoc();
        return $row["total"];
    }

    // 3. Get all users, the newest first
    public function getUsers()
    {
        $result = $this->conn->query("SELECT id, name, username, email, role, is_active FROM users ORDER BY id DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // 4. Get the newest users (for the dashboard)
    public function getRecentUsers($limit)
    {
        $stmt = $this->conn->prepare("SELECT name, role, is_active FROM users ORDER BY id DESC LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // 5. Suspend (0) or activate (1) a user
    public function setActive($id, $active)
    {
        $stmt = $this->conn->prepare("UPDATE users SET is_active = ? WHERE id = ?");
        $stmt->bind_param("ii", $active, $id);
        return $stmt->execute();
    }

    // 6. Delete a user
    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // 7. Is the recipes table there? (The Cook teammate makes it.)
    private function recipesTableExists()
    {
        $result = $this->conn->query("SHOW TABLES LIKE 'recipes'");
        return $result->num_rows > 0;
    }

    // 8. Count the recipes (0 if the table does not exist yet)
    public function countRecipes()
    {
        if (!$this->recipesTableExists()) {
            return 0;
        }
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM recipes");
        if ($result === false) {
            return 0;
        }
        $row = $result->fetch_assoc();
        return $row["total"];
    }

    // 9. Get all recipes with the name of the user who made them
    public function getRecipes()
    {
        if (!$this->recipesTableExists()) {
            return [];
        }
        $result = $this->conn->query("SELECT r.id, r.title, r.category, u.name AS creator
                                      FROM recipes r
                                      LEFT JOIN users u ON u.id = r.created_by
                                      ORDER BY r.id DESC");
        if ($result === false) {
            return [];   // the table has other column names, so show an empty list
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // 10. Delete a recipe
    public function deleteRecipe($id)
    {
        if (!$this->recipesTableExists()) 
            {
                return false;
            }
            
        $stmt = $this->conn->prepare("DELETE FROM recipes WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>