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

$options = ["Vegetarian", "Vegan", "Low-Carb", "Gluten-Free", "Dairy-Free"];

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $calories = $_POST["calories"] ?? "";
    $protein = $_POST["protein"] ?? "";
    $carbs = $_POST["carbs"] ?? "";
    $fat = $_POST["fat"] ?? "";
    $preferences = array_values(array_intersect($options, (array) ($_POST["preferences"] ?? [])));
    if (isset($_POST["reset"]))
    {
        [$calories, $protein, $carbs, $fat, $preferences] = [2000, 100, 250, 70, []];
    }
    $type = "error";
    $message = "All goals must be numbers greater than 0.";
    $valid = true;
    foreach ([$calories, $protein, $carbs, $fat] as $value)
    {
        $valid = $valid && is_numeric($value) && $value >= 1 && $value <= 100000;
    }
    if ($valid && $db->saveGoals($userId, $calories, $protein, $carbs, $fat, json_encode($preferences)))
    {
        $type = "success";
        $message = "Goals saved.";
    }

    $_SESSION["flash"] = ["type" => $type, "message" => $message];
    header("Location: HealthGoals.php");
    exit();
}

$goals = $db->getGoals($userId);

$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
?>
