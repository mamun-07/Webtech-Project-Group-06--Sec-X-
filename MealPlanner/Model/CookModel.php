<?php
class CookModel extends Model
{
    public function getRecipes(int $userId, string $query = '', string $category = 'All', bool $favoritesOnly = false, string $diet = ''): array
    {
        $sql = 'SELECT r.*, (f.recipe_id IS NOT NULL) AS favorite FROM recipes r LEFT JOIN favorites f ON f.recipe_id=r.id AND f.user_id=? WHERE 1=1';
        $params = [$userId];
        if ($query !== '') { $sql .= " AND CONCAT_WS(' ',r.title,r.description,r.ingredients) LIKE ?"; $params[] = '%'.$this->like($query).'%'; }
        if ($category !== 'All') { $sql .= ' AND r.category=?'; $params[] = $category; }
        if ($favoritesOnly) $sql .= ' AND f.recipe_id IS NOT NULL';
        if ($diet !== '') { $sql .= ' AND r.diet_tags LIKE ?'; $params[] = '%"'.$this->like($diet).'"%'; }
        $sql .= ' ORDER BY r.title'; return $this->all($sql, $params);
    }
    private function like(string $value): string { return str_replace(['\\','%','_'], ['\\\\','\\%','\\_'], trim($value)); }
    public function getAllRecipes(): array
    { return $this->all('SELECT r.id,r.title,r.category,r.cooking_time,r.created_at,u.name AS creator FROM recipes r LEFT JOIN users u ON u.id=r.created_by ORDER BY r.created_at DESC'); }
    public function getRecipe(int $id, int $userId = 0): ?array
    {
        $row = $this->one('SELECT r.*, (f.recipe_id IS NOT NULL) AS favorite FROM recipes r LEFT JOIN favorites f ON f.recipe_id=r.id AND f.user_id=? WHERE r.id=?', [$userId, $id]);
        if ($row) { $row['ingredients_list'] = json_decode($row['ingredients'], true) ?: []; $row['steps_list'] = json_decode($row['steps'], true) ?: []; $row['diet_list'] = json_decode($row['diet_tags'] ?? '[]', true) ?: []; }
        return $row;
    }
    public function saveRecipe(array $data, int $userId, int $recipeId = 0): bool
    {
        $ingredients = json_encode($data['ingredients'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $steps = json_encode($data['steps'], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $dietTags = json_encode($data['diet_tags'] ?? [], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        if ($recipeId > 0) {
            $stmt = $this->db->prepare('UPDATE recipes SET title=?,cooking_time=?,category=?,cuisine=?,description=?,servings=?,diet_tags=?,ingredients=?,steps=? WHERE id=? AND created_by=?');
            $stmt->execute([$data['title'],$data['time'],$data['category'],$data['cuisine'],$data['description'],$data['servings'],$dietTags,$ingredients,$steps,$recipeId,$userId]); return $stmt->rowCount() > 0 || $this->ownsRecipe($recipeId, $userId);
        }
        $stmt = $this->db->prepare('INSERT INTO recipes (title,cooking_time,category,cuisine,rating,servings,image,emoji,color,diet_tags,description,ingredients,steps,created_by) VALUES (?,?,?,?,0,?,?,?,?,?,?,?,?,?)');
        return $stmt->execute([$data['title'],$data['time'],$data['category'],$data['cuisine'],$data['servings'],'','🍽️','#e8f4e8',$dietTags,$data['description'],$ingredients,$steps,$userId]);
    }
    public function ownsRecipe(int $recipeId, int $userId): bool
    { return (bool)$this->one('SELECT id FROM recipes WHERE id=? AND created_by=?', [$recipeId,$userId]); }
    public function deleteOwnRecipe(int $recipeId, int $userId): bool
    { $s=$this->db->prepare('DELETE FROM recipes WHERE id=? AND created_by=?'); $s->execute([$recipeId,$userId]); return $s->rowCount()===1; }
    public function deleteAnyRecipe(int $recipeId): bool
    { $s=$this->db->prepare('DELETE FROM recipes WHERE id=?'); $s->execute([$recipeId]); return $s->rowCount()===1; }
    public function toggleFavorite(int $recipeId, int $userId): bool
    {
        if ($this->one('SELECT recipe_id FROM favorites WHERE user_id=? AND recipe_id=?',[$userId,$recipeId])) $s=$this->db->prepare('DELETE FROM favorites WHERE user_id=? AND recipe_id=?');
        else $s=$this->db->prepare('INSERT INTO favorites (user_id,recipe_id) VALUES (?,?)');
        return $s->execute([$userId,$recipeId]);
    }
    public function listForStudent(): array { return $this->all('SELECT id,title FROM recipes ORDER BY title'); }
    public function searchForAjax(int $userId, string $query, string $category, bool $favoritesOnly): array
    {
        $rows = $this->getRecipes($userId, $query, $category, $favoritesOnly);
        $results = [];
        foreach ($rows as $row) {
            $results[] = [
                'id' => (int)$row['id'], 'title' => $row['title'], 'cooking_time' => (int)$row['cooking_time'],
                'category' => $row['category'], 'rating' => $row['rating'], 'image' => $row['image'],
                'emoji' => $row['emoji'], 'color' => $row['color'], 'favorite' => (int)$row['favorite'],
            ];
        }
        return $results;
    }
}
