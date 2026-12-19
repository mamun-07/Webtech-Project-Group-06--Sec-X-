<?php
class HealthModel extends Model
{
    public function getGoals(int $userId): array
    {
        $r=$this->one('SELECT calories_goal,protein_goal,carbs_goal,fat_goal,preferences FROM health_goals WHERE user_id=?',[$userId]);
        if(!$r)return ['calories_goal'=>2000,'protein_goal'=>100,'carbs_goal'=>250,'fat_goal'=>70,'preferences'=>['Vegetarian']];
        $r['preferences']=json_decode($r['preferences'],true)?:[]; return $r;
    }
    public function saveGoals(int $userId,array $goals,array $preferences): bool
    {
        $json=json_encode($preferences,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
        $s=$this->db->prepare('INSERT INTO health_goals(user_id,calories_goal,protein_goal,carbs_goal,fat_goal,preferences) VALUES(?,?,?,?,?,?) ON DUPLICATE KEY UPDATE calories_goal=VALUES(calories_goal),protein_goal=VALUES(protein_goal),carbs_goal=VALUES(carbs_goal),fat_goal=VALUES(fat_goal),preferences=VALUES(preferences)');
        return $s->execute([$userId,$goals['calories'],$goals['protein'],$goals['carbs'],$goals['fat'],$json]);
    }
    public function getLogs(int $userId): array
    { return $this->all('SELECT id,entry_date,meal,food_name,calories,protein,carbs,fat FROM nutrition_log WHERE user_id=? ORDER BY entry_date DESC,id DESC LIMIT 100',[$userId]); }
    public function addLog(int $userId,array $entry): bool
    { $s=$this->db->prepare('INSERT INTO nutrition_log(user_id,entry_date,meal,food_name,calories,protein,carbs,fat) VALUES(?,?,?,?,?,?,?,?)'); return $s->execute([$userId,$entry['date'],$entry['meal'],$entry['food'],$entry['calories'],$entry['protein'],$entry['carbs'],$entry['fat']]); }
    public function deleteLog(int $id,int $userId): bool
    { $s=$this->db->prepare('DELETE FROM nutrition_log WHERE id=? AND user_id=?'); $s->execute([$id,$userId]); return $s->rowCount()===1; }
    public function getTodayTotals(int $userId,string $date): array
    { $row=$this->one('SELECT COALESCE(SUM(calories),0) calories,COALESCE(SUM(protein),0) protein,COALESCE(SUM(carbs),0) carbs,COALESCE(SUM(fat),0) fat FROM nutrition_log WHERE user_id=? AND entry_date=?',[$userId,$date]); return $row ?: ['calories'=>0,'protein'=>0,'carbs'=>0,'fat'=>0]; }
    public function recommendedRecipes(int $userId,string $diet=''): array
    { return (new CookModel($this->db))->getRecipes($userId,'','All',false,$diet); }
}
