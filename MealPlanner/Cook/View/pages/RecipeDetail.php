<?php
include "../../Controller/RecipeDetailController.php";
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>
<?=htmlspecialchars($recipe['title'] ?? ($isNew?'New Recipe':'Recipe'))?> | Recipe Book</title>
<link rel="stylesheet" href="../css/recipes.css">
</head>
<body>
<div class="topbar">
<a class="brand" href="Recipes.php">
<img src="../../../logo.png" alt="Recipe Book logo">
<span>Recipe Book &amp;<br>Meal Planner</span>
</a>
<div class="nav-links">
<a class="nav-link" href="Recipes.php">🏠 Home</a>
<a class="nav-link active" href="Recipes.php">📖 My Recipes</a>
<a class="nav-link" href="Recipes.php?show=favorites">💚 Favorites</a>
</div>
<div class="account-area">
<span class="user-name">👤 <?=htmlspecialchars($_SESSION['name'])?>
</span>
<form class="inline-form" method="post" action="../../../Admin/View/pages/Logout.php">


<button class="logout-button app-logout" type="submit">Logout</button>
</form>
</div>
</div>
<div class="page">
<p class="breadcrumb">
<a href="Recipes.php">🏠 Home</a> / <a href="Recipes.php">My Recipes</a> / <strong>
<?=htmlspecialchars($recipe['title'] ?? ($isNew?'New recipe':'Recipe'))?>
</strong>
</p>
<a class="back-btn" href="Recipes.php">← Back to Recipes</a>
<?php if ($flash): ?>
<p class="project-notice <?=htmlspecialchars($flash['type'])?> compact">
<?=htmlspecialchars($flash['message'])?>
</p>
<?php endif; ?>
<?php if (!$recipe && !$isNew): ?>
<h1>Recipe not found</h1>
<p class="empty-state">This recipe may have been deleted.</p>
<?php elseif ($isNew): ?>
<h1 class="page-title">Add a Recipe</h1>
<div class="tabs-box">
<div class="tab-content">
<h2>Recipe information</h2>
<form class="recipe-form" method="post" action="">

<input type="hidden" name="action" value="recipe-save">
<input type="hidden" name="recipe_id" value="0">
<div class="form-grid">
<div class="form-field">
<label>Recipe name</label>
<input name="title" maxlength="150" required>
</div>
<div class="form-field">
<label>Cooking time (minutes)</label>
<input type="number" name="time" min="1" max="720" value="30" required>
</div>
<div class="form-field">
<label>Category</label>
<select name="category">
<?php foreach(['Breakfast','Lunch','Dinner','Snacks'] as $c): ?>
<option>
<?=htmlspecialchars($c)?>
</option>
<?php endforeach; ?>
</select>
</div>
<div class="form-field">
<label>Cuisine</label>
<input name="cuisine" maxlength="80">
</div>
<div class="form-field">
<label>Servings</label>
<input type="number" name="servings" min="1" max="50" value="2" required>
</div>
</div>
<div class="form-field">
<label>Short description</label>
<textarea name="description" rows="3" required>
</textarea>
</div>
<div class="form-field">
<label>Ingredients (one per line: name | amount | unit)</label>
<textarea name="ingredients" rows="7" placeholder="Rice | 200 | g&#10;Salt | 1 | tsp" required>
</textarea>
</div>
<div class="form-field">
<label>Cooking instructions (one step per line)</label>
<textarea name="steps" rows="6" required>
</textarea>
</div>
<div class="action-line">
<button class="edit-action" type="submit">💾 Save Recipe</button>
<a class="cancel-action" href="Recipes.php">Cancel</a>
</div>
</form>
</div>
</div>
<?php else: ?>
<h1 class="page-title">
<?=htmlspecialchars($recipe['title'])?>
</h1>
<div class="summary-card">
<div class="summary-image" style="background-color:<?=htmlspecialchars($recipe['color'])?>">
<?php if ($recipe['image'] !== ''): ?>
<img src="../<?=htmlspecialchars($recipe['image'])?>" alt="<?=htmlspecialchars($recipe['title'])?>">
<?php else: ?>
<span class="emoji">
<?=htmlspecialchars($recipe['emoji'])?>
</span>
<?php endif; ?>
</div>
<div class="summary-info">
<p class="description">
<?=htmlspecialchars($recipe['description'])?>
</p>
<div class="facts">
<div class="fact">
<span class="fact-icon">🕒</span>
<div>
<small>Cooking Time</small>
<strong>
<?=htmlspecialchars($recipe['cooking_time'])?> minutes</strong>
</div>
</div>
<div class="fact">
<span class="fact-icon">📁</span>
<div>
<small>Category</small>
<strong>
<?=htmlspecialchars($recipe['category'])?>
</strong>
</div>
</div>
<div class="fact">
<span class="fact-icon">🍴</span>
<div>
<small>Cuisine</small>
<strong>
<?=htmlspecialchars($recipe['cuisine'] ?: 'Not specified')?>
</strong>
</div>
</div>
<div class="fact">
<span class="fact-icon">⭐</span>
<div>
<strong>
<?=((float)$recipe['rating']>0?htmlspecialchars($recipe['rating']).'/5':'Not rated')?>
</strong>
</div>
</div>
</div>
<div class="action-line">
<form method="post">

<input type="hidden" name="action" value="recipe-favorite">
<input type="hidden" name="id" value="<?=htmlspecialchars($recipeId)?>">
<button class="small-button" type="submit">
<?=((int)$recipe['favorite']?'♥ Remove favorite':'♡ Add to favorites')?>
</button>
</form>
<?php if ($isOwner): ?>
<span class="owner-note">You created this recipe and can edit or delete it.</span>
<?php else: ?>
<span class="owner-note">Only the recipe owner can edit or delete this recipe.</span>
<?php endif; ?>
</div>
</div>
</div>
<div class="tabs-box">
<div class="tab-content">
<div class="two-columns">
<div class="ingredients-side">
<h2>🧺 Ingredients</h2>
<p class="serving-row">For <?=htmlspecialchars($recipe["servings"])?> people</p>
<table class="ingredient-table">
<tbody>
<?php foreach($ingredientList as $item): $amount=$item['amount']??''; ?>
<tr>
<td>
<?=htmlspecialchars($item['name'])?>
</td>
<td>
<?=htmlspecialchars($amount)?> <?=htmlspecialchars($item['unit']??'')?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<div class="steps-side">
<h2>📋 Cooking Instructions</h2>
<?php foreach($stepList as $n=>$step): ?>
<p>
<strong>
<?=($n+1)?>.</strong> <?=htmlspecialchars($step)?>
</p>
<?php endforeach; ?>
</div>
</div>
<?php if ($isOwner): ?>
<div class="action-line">
<a class="edit-action" href="#edit-recipe">✏️ Edit Recipe</a>
<form method="post" onsubmit="return confirm('Delete this recipe?')">

<input type="hidden" name="action" value="recipe-delete">
<input type="hidden" name="id" value="<?=htmlspecialchars($recipeId)?>">
<button class="delete-action" type="submit">🗑 Delete Recipe</button>
</form>
</div>
<div id="edit-recipe" class="form-panel recipe-form">
<h2>Edit Recipe</h2>
<form method="post">

<input type="hidden" name="action" value="recipe-save">
<input type="hidden" name="recipe_id" value="<?=htmlspecialchars($recipeId)?>">
<div class="form-grid">
<div class="form-field">
<label>Recipe name</label>
<input name="title" maxlength="150" value="<?=htmlspecialchars($recipe['title'])?>" required>
</div>
<div class="form-field">
<label>Cooking time (minutes)</label>
<input type="number" name="time" min="1" max="720" value="<?=htmlspecialchars($recipe['cooking_time'])?>" required>
</div>
<div class="form-field">
<label>Category</label>
<select name="category">
<?php foreach(['Breakfast','Lunch','Dinner','Snacks'] as $c): ?>
<option value="<?=htmlspecialchars($c)?>" <?=$recipe['category']===$c?'selected':''?>>
<?=htmlspecialchars($c)?>
</option>
<?php endforeach; ?>
</select>
</div>
<div class="form-field">
<label>Cuisine</label>
<input name="cuisine" maxlength="80" value="<?=htmlspecialchars($recipe['cuisine'])?>">
</div>
<div class="form-field">
<label>Servings</label>
<input type="number" name="servings" min="1" max="50" value="<?=htmlspecialchars($recipe['servings'])?>" required>
</div>
</div>
<div class="form-field">
<label>Short description</label>
<textarea name="description" rows="3" required>
<?=htmlspecialchars($recipe['description'])?>
</textarea>
</div>
<div class="form-field">
<label>Ingredients (name | amount | unit; one per line)</label>
<textarea name="ingredients" rows="8" required>
<?=htmlspecialchars($ingredientText)?>
</textarea>
</div>
<div class="form-field">
<label>Cooking instructions (one step per line)</label>
<textarea name="steps" rows="8" required>
<?=htmlspecialchars($stepText)?>
</textarea>
</div>
<button class="edit-action" type="submit">💾 Save Recipe</button>
</form>
</div>
<?php endif; ?>
</div>
</div>
<?php endif; ?>
</div>
</body>
</html>
