<?php
require_once __DIR__ . "/../Model/AdminModel.php";
session_start();

// 1. Only a logged-in admin can open this page
if (empty($_SESSION["loged_in"]) || $_SESSION["role"] !== "admin") {
    header("Location: Login.php");
    exit();
}

// 2. Role names shown on the page
$roleNames = [
    "admin"   => "Admin",
    "student" => "Student",
    "health"  => "Health-Conscious User",
    "cook"    => "Home Cooking Enthusiast"
];

// 3. Get the data from the database
$db = new AdminModel();

$adminName    = $_SESSION["name"];
$totalUsers   = $db->countUsers();
$totalRecipes = $db->countRecipes();
$activeUsers  = $db->countActiveUsers();
$recentUsers  = $db->getRecentUsers(5);
?>