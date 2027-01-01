<?php
require_once __DIR__ . "/../Model/CookModel.php";
session_start();
header("Content-Type: application/json");

if (empty($_SESSION["loged_in"]) || $_SESSION["role"] !== "cook")
{
    http_response_code(403);
    echo json_encode(["message" => "Please log in first."]);
    exit();
}

$db = new CookModel();
$rows = $db->getRecipes($_SESSION["user_id"], trim($_GET["q"] ?? ""), $_GET["category"] ?? "All", ($_GET["show"] ?? "") == "favorites");
echo json_encode(["recipes" => $rows]);
?>
