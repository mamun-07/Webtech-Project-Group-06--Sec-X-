<?php
class StudentModel extends Model
{
    public function getPlan(int $userId): array
    { return $this->all("SELECT p.id,p.plan_day,p.meal_time,p.recipe_id,r.title FROM meal_plan p JOIN recipes r ON r.id=p.recipe_id WHERE p.user_id=? AND p.plan_type='active' ORDER BY FIELD(p.plan_day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'),FIELD(p.meal_time,'Breakfast','Lunch','Dinner','Snack')",[$userId]); }
    public function getPlanItem(int $id,int $userId): ?array
    { return $this->one("SELECT id,recipe_id,plan_day,meal_time FROM meal_plan WHERE id=? AND user_id=? AND plan_type='active'",[$id,$userId]); }
    public function updatePlan(int $id,int $userId,int $recipeId,string $day,string $meal): bool
    { $s=$this->db->prepare("UPDATE meal_plan SET recipe_id=?,plan_day=?,meal_time=? WHERE id=? AND user_id=? AND plan_type='active'"); $s->execute([$recipeId,$day,$meal,$id,$userId]); return $s->rowCount()>0 || (bool)$this->getPlanItem($id,$userId); }
    public function addPlan(int $userId,int $recipeId,string $day,string $meal): bool
    { $s=$this->db->prepare("INSERT INTO meal_plan(user_id,recipe_id,plan_day,meal_time) VALUES(?,?,?,?)"); return $s->execute([$userId,$recipeId,$day,$meal]); }
    public function deletePlan(int $id,int $userId): bool
    { $s=$this->db->prepare("DELETE FROM meal_plan WHERE id=? AND user_id=? AND plan_type='active'"); $s->execute([$id,$userId]); return $s->rowCount()===1; }
    public function getShoppingItems(int $userId): array
    { return $this->all('SELECT id,item_name,quantity,unit,is_checked FROM shopping_items WHERE user_id=? ORDER BY created_at DESC,id DESC',[$userId]); }
    public function addShoppingItem(int $userId,string $name,float $quantity,string $unit): bool
    { $s=$this->db->prepare('INSERT INTO shopping_items(user_id,item_name,quantity,unit) VALUES(?,?,?,?)'); return $s->execute([$userId,$name,$quantity,$unit]); }
    public function toggleShoppingItem(int $id,int $userId): bool
    { $s=$this->db->prepare('UPDATE shopping_items SET is_checked=1-is_checked WHERE id=? AND user_id=?'); $s->execute([$id,$userId]); return $s->rowCount()===1; }
    public function deleteShoppingItem(int $id,int $userId): bool
    { $s=$this->db->prepare('DELETE FROM shopping_items WHERE id=? AND user_id=?'); $s->execute([$id,$userId]); return $s->rowCount()===1; }
    public function clearCompletedShopping(int $userId): bool
    { $s=$this->db->prepare('DELETE FROM shopping_items WHERE user_id=? AND is_checked=1'); return $s->execute([$userId]); }
    public function clearShopping(int $userId): bool
    { $s=$this->db->prepare('DELETE FROM shopping_items WHERE user_id=?'); return $s->execute([$userId]); }
    public function getTemplates(int $userId): array
    { return $this->all("SELECT template_name,COUNT(*) AS items FROM meal_plan WHERE user_id=? AND plan_type='template' GROUP BY template_name ORDER BY template_name",[$userId]); }
    public function saveTemplate(int $userId,string $name): bool
    {
        $count=(int)$this->one("SELECT COUNT(*) AS n FROM meal_plan WHERE user_id=? AND plan_type='active'",[$userId])['n']; if (!$count) return false;
        try { $this->db->beginTransaction(); $this->db->prepare("DELETE FROM meal_plan WHERE user_id=? AND plan_type='template' AND template_name=?")->execute([$userId,$name]);
            $s=$this->db->prepare("INSERT INTO meal_plan(user_id,recipe_id,plan_day,meal_time,plan_type,template_name) SELECT user_id,recipe_id,plan_day,meal_time,'template',? FROM meal_plan WHERE user_id=? AND plan_type='active'");
            $s->execute([$name,$userId]); $this->db->commit(); return true;
        } catch(Throwable $e){ if($this->db->inTransaction())$this->db->rollBack(); throw $e; }
    }
    public function loadTemplate(int $userId,string $name): bool
    {
        try { $this->db->beginTransaction(); $s=$this->db->prepare("SELECT recipe_id,plan_day,meal_time FROM meal_plan WHERE user_id=? AND plan_type='template' AND template_name=?"); $s->execute([$userId,$name]); $rows=$s->fetchAll(PDO::FETCH_ASSOC); if(!$rows){$this->db->rollBack();return false;}
            $this->db->prepare("DELETE FROM meal_plan WHERE user_id=? AND plan_type='active'")->execute([$userId]); $i=$this->db->prepare("INSERT INTO meal_plan(user_id,recipe_id,plan_day,meal_time,plan_type) VALUES(?,?,?,?, 'active')"); foreach($rows as $r)$i->execute([$userId,$r['recipe_id'],$r['plan_day'],$r['meal_time']]); $this->db->commit(); return true;
        } catch(Throwable $e){ if($this->db->inTransaction())$this->db->rollBack(); throw $e; }
    }
    public function clearWeek(int $userId): bool
    { $s=$this->db->prepare("DELETE FROM meal_plan WHERE user_id=? AND plan_type='active'"); return $s->execute([$userId]); }
}
