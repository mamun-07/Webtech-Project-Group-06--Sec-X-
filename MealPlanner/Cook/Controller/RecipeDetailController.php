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

function lines($text)
{
    return array_values(array_filter(array_map("trim", explode("\n", $text)), "strlen"));
}

$isNew = ($_GET["id"] ?? "") == "new";
$recipeId = (int) ($_GET["id"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $action = $_POST["action"] ?? "";
    $id = (int) ($_POST["id"] ?? $_POST["recipe_id"] ?? 0);
    $back = "RecipeDetail.php?id=" . $id;
    if ($action == "recipe-favorite")
    {
        $db->toggleFavorite($id, $userId);
        header("Location: " . $back);
        exit();
    }

    $type = "error";
    if ($action == "recipe-delete")
    {
        $db->deleteRecipe($id, $userId);
        $type = "success";
        $message = "Recipe deleted.";
        $back = "Recipes.php";
    }
    elseif ($action == "recipe-save")
    {
        $title = trim($_POST["title"] ?? "");
        $time = (int) ($_POST["time"] ?? 0);
        $category = $_POST["category"] ?? "";
        $cuisine = trim($_POST["cuisine"] ?? "");
        $servings = (int) ($_POST["servings"] ?? 0);
        $description = trim($_POST["description"] ?? "");
        $ingredients = [];
        foreach (lines($_POST["ingredients"] ?? "") as $line)
        {
            $part = array_map("trim", explode("|", $line));
            $ingredients[] = ["name" => $part[0], "amount" => $part[1] ?? "", "unit" => $part[2] ?? ""];
        }
        $steps = lines($_POST["steps"] ?? "");

        if ($title == "" || strlen($title) > 150 || $description == "" || !$ingredients || !$steps)
        {
            $message = "Fill in name, description, ingredients and steps.";
        }
        elseif ($time < 1 || $time > 720 || $servings < 1 || $servings > 50)
        {
            $message = "Cooking time or servings is not valid.";
        }
        elseif (!in_array($category, ["Breakfast", "Lunch", "Dinner", "Snacks"]))
        {
            $message = "Select a category.";
        }
        else
        {
            $ingredients = json_encode($ingredients);
            $steps = json_encode($steps);
            if ($id > 0)
            {
                $db->updateRecipe($id, $title, $time, $category, $cuisine, $servings, $description, $ingredients, $steps, $userId);
            }
            else
            {
                $db->addRecipe($title, $time, $category, $cuisine, $servings, $description, $ingredients, $steps, $userId);
                $back = "Recipes.php";
            }
            $type = "success";
            $message = "Recipe saved.";
        }
        if ($type == "error" && $id == 0)
        {
            $back = "RecipeDetail.php?id=new";
        }
    }
    else
    {
        $message = "Unknown action.";
    }

    $_SESSION["flash"] = ["type" => $type, "message" => $message];
    header("Location: " . $back);
    exit();
}

$recipe = $isNew ? null : $db->getRecipe($recipeId, $userId);
$isOwner = $recipe && $recipe["created_by"] == $userId;
$ingredientList = $recipe ? (json_decode($recipe["ingredients"], true) ?: []) : [];
$stepList = $recipe ? (json_decode($recipe["steps"], true) ?: []) : [];
$ingredientText = implode("\n", array_map(fn($i) => $i["name"] . " | " . ($i["amount"] ?? "") . " | " . ($i["unit"] ?? ""), $ingredientList));
$stepText = implode("\n", $stepList);

$flash = $_SESSION["flash"] ?? null;
unset($_SESSION["flash"]);
?>
