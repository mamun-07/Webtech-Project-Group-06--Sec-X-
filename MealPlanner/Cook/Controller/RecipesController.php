<?php
require_once __DIR__ . "/../Model/CookModel.php";
session_start();

if (empty($_SESSION["loged_in"]) || $_SESSION["role"] !== "cook")
{
    header("Location: ../../../Admin/View/pages/Login.php");
    exit();
}

$db = new CookModel();
$userId = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $action = $_POST["action"] ?? "";
    $id = (int) ($_POST["id"] ?? 0);
    $back = "Recipes.php";
    if ($action == "recipe-favorite")
    {
        $db->toggleFavorite($id, $userId);
        header("Location: " . $back);
        exit();
    }
}

$query = trim($_GET["q"] ?? "");
$category = $_GET["category"] ?? "All";
$favoritesOnly = ($_GET["show"] ?? "") == "favorites";
$recipes = $db->getRecipes($userId, $query, $category, $favoritesOnly);

$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
?>
