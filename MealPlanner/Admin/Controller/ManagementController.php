<?php
require_once __DIR__ . "/../Model/AdminModel.php";
session_start();

// 1. Only a logged-in admin can open this page
if (empty($_SESSION["loged_in"]) || $_SESSION["role"] !== "admin") {
    header("Location: Login.php");
    exit();
}

$db   = new AdminModel();
$myId = $_SESSION["user_id"];

// 2. Run only when a button is clicked
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Grab the data from the form
    $action   = $_POST["action"] ?? "";
    $userId   = $_POST["user_id"] ?? "";
    $recipeId = $_POST["recipe_id"] ?? "";
    $message  = "Something went wrong";

    // 4. Check the data, then do the work
    if ($action == "remove") {
        if (!ctype_digit($recipeId)) {
            $message = "Invalid recipe";
        } elseif ($db->deleteRecipe($recipeId)) {
            $message = "Recipe removed.";
        }
    } elseif (!ctype_digit($userId)) {
        $message = "Invalid user";
    } elseif ($userId == $myId) {
        $message = "You cannot change your own account";
    } elseif ($action == "suspend" && $db->setActive($userId, 0)) {
        $message = "User suspended.";
    } elseif ($action == "activate" && $db->setActive($userId, 1)) {
        $message = "User activated.";
    } elseif ($action == "delete" && $db->deleteUser($userId)) {
        $message = "User deleted.";
    }

    // 5. Save the message and reload the page
    $_SESSION["message"] = $message;
    header("Location: Management.php");
    exit();
}

// 6. Show the message only once
$message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);

// 7. Get the data for the page
$roleNames = [
    "admin"   => "Admin",
    "student" => "Student",
    "health"  => "Health-Conscious User",
    "cook"    => "Home Cooking Enthusiast"
];

$adminName = $_SESSION["name"];
$users     = $db->getUsers();
$recipes   = $db->getRecipes();
?>