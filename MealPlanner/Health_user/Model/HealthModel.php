<?php
require_once __DIR__ . "/../../db.php";

class HealthModel extends Database
{
    public function __construct()
    {
        parent::__construct();
        $this->conn->set_charset("utf8mb4");
    }

    public function getGoals($userId)
    {
        $stmt = $this->conn->prepare("SELECT * FROM health_goals WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $goals = $stmt->get_result()->fetch_assoc();
        if (!$goals)
        {
            return ["calories_goal" => 2000, "protein_goal" => 100, "carbs_goal" => 250, "fat_goal" => 70, "preferences" => []];
        }
        $goals["preferences"] = json_decode($goals["preferences"], true) ?: [];
        return $goals;
    }

    public function saveGoals($userId, $calories, $protein, $carbs, $fat, $preferences)
    {
        $stmt = $this->conn->prepare("REPLACE INTO health_goals (user_id, calories_goal, protein_goal, carbs_goal, fat_goal, preferences) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("idddds", $userId, $calories, $protein, $carbs, $fat, $preferences);
        return $stmt->execute();
    }

    public function addLog($userId, $date, $meal, $food, $calories, $protein, $carbs, $fat)
    {
        $stmt = $this->conn->prepare("INSERT INTO nutrition_log (user_id, entry_date, meal, food_name, calories, protein, carbs, fat) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssdddd", $userId, $date, $meal, $food, $calories, $protein, $carbs, $fat);
        return $stmt->execute();
    }

    public function getLogs($userId)
    {
        $stmt = $this->conn->prepare("SELECT * FROM nutrition_log WHERE user_id = ? ORDER BY entry_date DESC, id DESC");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getTotals($userId, $date)
    {
        $stmt = $this->conn->prepare("SELECT IFNULL(SUM(calories), 0) AS calories, IFNULL(SUM(protein), 0) AS protein, IFNULL(SUM(carbs), 0) AS carbs, IFNULL(SUM(fat), 0) AS fat FROM nutrition_log WHERE user_id = ? AND entry_date = ?");
        $stmt->bind_param("is", $userId, $date);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
?>
