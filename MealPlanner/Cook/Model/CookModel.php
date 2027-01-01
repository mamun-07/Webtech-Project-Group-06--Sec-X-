<?php
require_once __DIR__ . "/../../db.php";

class CookModel extends Database
{
    public function __construct()
    {
        parent::__construct();
        $this->conn->set_charset("utf8mb4");
    }

    public function getRecipes($userId, $search, $category, $onlyFav)
    {
        $like = "%" . $search . "%";
        $sql = "SELECT r.*, f.recipe_id IS NOT NULL AS favorite FROM recipes r
                LEFT JOIN favorites f ON f.recipe_id = r.id AND f.user_id = ?
                WHERE (r.title LIKE ? OR r.ingredients LIKE ?) AND (? = 'All' OR r.category = ?)";
        if ($onlyFav)
        {
            $sql .= " AND f.recipe_id IS NOT NULL";
        }
        $stmt = $this->conn->prepare($sql . " ORDER BY r.title");
        $stmt->bind_param("issss", $userId, $like, $like, $category, $category);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getRecipe($id, $userId)
    {
        $stmt = $this->conn->prepare("SELECT r.*, f.recipe_id IS NOT NULL AS favorite FROM recipes r LEFT JOIN favorites f ON f.recipe_id = r.id AND f.user_id = ? WHERE r.id = ?");
        $stmt->bind_param("ii", $userId, $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function addRecipe($title, $time, $category, $cuisine, $servings, $description, $ingredients, $steps, $userId)
    {
        $stmt = $this->conn->prepare("INSERT INTO recipes (title, cooking_time, category, cuisine, servings, description, ingredients, steps, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sississsi", $title, $time, $category, $cuisine, $servings, $description, $ingredients, $steps, $userId);
        return $stmt->execute();
    }

    public function updateRecipe($id, $title, $time, $category, $cuisine, $servings, $description, $ingredients, $steps, $userId)
    {
        $stmt = $this->conn->prepare("UPDATE recipes SET title = ?, cooking_time = ?, category = ?, cuisine = ?, servings = ?, description = ?, ingredients = ?, steps = ? WHERE id = ? AND created_by = ?");
        $stmt->bind_param("sississsii", $title, $time, $category, $cuisine, $servings, $description, $ingredients, $steps, $id, $userId);
        return $stmt->execute();
    }

    public function deleteRecipe($id, $userId)
    {
        $stmt = $this->conn->prepare("DELETE FROM recipes WHERE id = ? AND created_by = ?");
        $stmt->bind_param("ii", $id, $userId);
        return $stmt->execute();
    }

    public function toggleFavorite($id, $userId)
    {
        $recipe = $this->getRecipe($id, $userId);
        if (!$recipe)
        {
            return false;
        }
        $sql = $recipe["favorite"] ? "DELETE FROM favorites WHERE user_id = ? AND recipe_id = ?" : "INSERT INTO favorites (user_id, recipe_id) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $userId, $id);
        return $stmt->execute();
    }
}
?>
