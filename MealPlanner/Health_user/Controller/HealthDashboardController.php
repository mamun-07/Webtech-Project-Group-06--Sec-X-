<?php
require_once __DIR__ . "/../Model/HealthModel.php";
session_start();

if (empty($_SESSION["loged_in"]) || $_SESSION["role"] !== "health")
{
    header("Location: ../../../Admin/View/pages/Login.php");
    exit();
}

$db = new HealthModel();
$userId = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $date = $_POST["entry_date"] ?? "";
    $meal = $_POST["meal"] ?? "";
    $food = trim($_POST["food"] ?? "");
    $values = [];
    $valid = preg_match("/^\d{4}-\d{2}-\d{2}$/", $date) && in_array($meal, ["Breakfast", "Lunch", "Dinner", "Snack"]) && $food != "" && strlen($food) <= 150;
    foreach (["calories", "protein", "carbs", "fat"] as $key)
    {
        $values[$key] = $_POST[$key] ?? "";
        $valid = $valid && is_numeric($values[$key]) && $values[$key] >= 0 && $values[$key] <= 100000;
    }
    $type = "error";
    $message = "Enter a date, meal, food name and positive numbers.";
    if ($valid && $db->addLog($userId, $date, $meal, $food, $values["calories"], $values["protein"], $values["carbs"], $values["fat"]))
    {
        $type = "success";
        $message = "Entry saved.";
    }

    $_SESSION["flash"] = ["type" => $type, "message" => $message];
    header("Location: Health.php");
    exit();
}

$goals = $db->getGoals($userId);
$logs = $db->getLogs($userId);
$todayTotals = $db->getTotals($userId, date("Y-m-d"));
$progressMetrics = [["Calories", "calories", "calories_goal", "kcal"], ["Protein", "protein", "protein_goal", "g"], ["Carbohydrates", "carbs", "carbs_goal", "g"], ["Fat", "fat", "fat_goal", "g"]];

$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
?>
