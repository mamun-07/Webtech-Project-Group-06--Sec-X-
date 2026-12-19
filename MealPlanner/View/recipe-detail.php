<?php if (!defined('APP_ENTRY')) { http_response_code(403); exit('Open this page through index.php'); } ?>
<?php
$model = new CookModel($db); $isNew = (($_GET['id'] ?? '') === 'new');
$recipeId = $isNew ? 0 : (int)($_GET['id'] ?? 0);
$recipe = $recipeId > 0 ? $model->getRecipe($recipeId, (int)$_SESSION['user_id']) : null;
$isOwner = $recipe && (int)($recipe['created_by'] ?? 0) === (int)$_SESSION['user_id'];
$canEdit = $isNew || $isOwner;
$baseServings = $recipe ? max(1,(int)$recipe['servings']) : 2;
$servings = max(1,min(50,(int)($_GET['servings'] ?? $baseServings)));
function recipeTextArea($recipe, $key) {
    if (!$recipe) return '';
    if ($key === 'ingredients') {
        $lines=[]; foreach ($recipe['ingredients_list'] as $item) $lines[]=$item['name'].' | '.($item['amount']??'').' | '.($item['unit']??'');
        return implode("\n",$lines);
    }
    return implode("\n",$recipe['steps_list']);
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>
<?=h($recipe['title'] ?? ($isNew?'New Recipe':'Recipe'))?> | Recipe Book</title>
<link rel="stylesheet" href="css/recipes.css">
<link rel="stylesheet" href="css/project.css">
</head>
<body>
<div class="topbar">
<a class="brand" href="index.php?page=recipes">
<img src="images/logo.png" alt="Recipe Book logo">
<span>Recipe Book &amp;<br>Meal Planner</span>
</a>
<div class="nav-links">
<a class="nav-link" href="index.php?page=recipes">🏠 Home</a>
<a class="nav-link active" href="index.php?page=recipes">📖 My Recipes</a>
<a class="nav-link" href="index.php?page=recipes&amp;show=favorites">💚 Favorites</a>
</div>
<div class="account-area">
<span class="user-name">👤 <?=h($_SESSION['name'])?>
</span>
<form class="inline-form" method="post">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="logout">
<button class="logout-button app-logout" type="submit">Logout</button>
</form>
</div>
</div>
<div class="page">
<p class="breadcrumb">
<a href="index.php?page=recipes">🏠 Home</a> / <a href="index.php?page=recipes">My Recipes</a> / <strong>
<?=h($recipe['title'] ?? ($isNew?'New recipe':'Recipe'))?>
</strong>
</p>
<a class="back-btn" href="index.php?page=recipes">← Back to Recipes</a>
<?php if ($flash): ?>
<p class="project-notice <?=h($flash['type'])?> compact">
<?=h($flash['message'])?>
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
<form class="recipe-form" method="post" action="index.php?page=recipe-detail&amp;id=new">
<?php csrf_field(); ?>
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
<?=h($c)?>
</option>
<?php endforeach; ?>
</select>
</div>
<div class="form-field">
<label>Cuisine</label>
<input name="cuisine" maxlength="80">
</div>
<div class="field"><label for="diet_tags">Dietary labels</label><select id="diet_tags" name="diet_tags[]" multiple size="5"><?php foreach(['Vegetarian','Vegan','Low-Carb','Gluten-Free','Dairy-Free'] as $tag): ?><option value="<?=h($tag)?>"><?=h($tag)?></option><?php endforeach; ?></select><small>Select only labels that accurately describe this recipe.</small></div>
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
<a class="cancel-action" href="index.php?page=recipes">Cancel</a>
</div>
</form>
</div>
</div>
<?php else: ?>
<h1 class="page-title">
<?=h($recipe['title'])?>
</h1>
<div class="summary-card">
<div class="summary-image" style="background-color:<?=h($recipe['color'])?>">
<?php if ($recipe['image'] !== ''): ?>
<img src="<?=h($recipe['image'])?>" alt="<?=h($recipe['title'])?>">
<?php else: ?>
<span class="emoji">
<?=h($recipe['emoji'])?>
</span>
<?php endif; ?>
</div>
<div class="summary-info">
<p class="description">
<?=h($recipe['description'])?>
</p>
<div class="facts">
<div class="fact">
<span class="fact-icon">🕒</span>
<div>
<small>Cooking Time</small>
<strong>
<?=h($recipe['cooking_time'])?> minutes</strong>
</div>
</div>
<div class="fact">
<span class="fact-icon">📁</span>
<div>
<small>Category</small>
<strong>
<?=h($recipe['category'])?>
</strong>
</div>
</div>
<div class="fact">
<span class="fact-icon">🍴</span>
<div>
<small>Cuisine</small>
<strong>
<?=h($recipe['cuisine'] ?: 'Not specified')?>
</strong>
</div>
</div>
<div class="fact">
<span class="fact-icon">⭐</span>
<div>
<strong>
<?=((float)$recipe['rating']>0?h($recipe['rating']).'/5':'Not rated')?>
</strong>
</div>
</div>
</div>
<div class="action-line">
<form method="post">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="recipe-favorite">
<input type="hidden" name="id" value="<?=h($recipeId)?>">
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
<form method="get" class="serving-row">
<input type="hidden" name="page" value="recipe-detail">
<input type="hidden" name="id" value="<?=h($recipeId)?>">
<label for="servings">Serving size:</label>
<select id="servings" name="servings" onchange="this.form.submit()">
<?php for($i=1;$i<=20;$i++): ?>
<option value="<?=$i?>" <?=$servings===$i?'selected':''?>>
<?=$i?> people</option>
<?php endfor; ?>
</select>
</form>
<table class="ingredient-table">
<tbody>
<?php foreach($recipe['ingredients_list'] as $item): $amount=$item['amount']??''; if (is_numeric($amount)) $amount=round((float)$amount*$servings/$baseServings,2); ?>
<tr>
<td>
<?=h($item['name'])?>
</td>
<td>
<?=h($amount)?> <?=h($item['unit']??'')?>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<div class="steps-side">
<h2>📋 Cooking Instructions</h2>
<?php foreach($recipe['steps_list'] as $n=>$step): ?>
<p>
<strong>
<?=($n+1)?>.</strong> <?=h($step)?>
</p>
<?php endforeach; ?>
</div>
</div>
<?php if ($isOwner): ?>
<div class="action-line">
<a class="edit-action" href="#edit-recipe">✏️ Edit Recipe</a>
<form method="post" onsubmit="return confirm('Delete this recipe?')">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="recipe-delete">
<input type="hidden" name="id" value="<?=h($recipeId)?>">
<button class="delete-action" type="submit">🗑 Delete Recipe</button>
</form>
</div>
<div id="edit-recipe" class="form-panel recipe-form">
<h2>Edit Recipe</h2>
<form method="post">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="recipe-save">
<input type="hidden" name="recipe_id" value="<?=h($recipeId)?>">
<div class="form-grid">
<div class="form-field">
<label>Recipe name</label>
<input name="title" maxlength="150" value="<?=h($recipe['title'])?>" required>
</div>
<div class="form-field">
<label>Cooking time (minutes)</label>
<input type="number" name="time" min="1" max="720" value="<?=h($recipe['cooking_time'])?>" required>
</div>
<div class="form-field">
<label>Category</label>
<select name="category">
<?php foreach(['Breakfast','Lunch','Dinner','Snacks'] as $c): ?>
<option value="<?=h($c)?>" <?=$recipe['category']===$c?'selected':''?>>
<?=h($c)?>
</option>
<?php endforeach; ?>
</select>
</div>
<div class="form-field">
<label>Cuisine</label>
<input name="cuisine" maxlength="80" value="<?=h($recipe['cuisine'])?>">
</div>
<div class="field"><label for="edit_diet_tags">Dietary labels</label><select id="edit_diet_tags" name="diet_tags[]" multiple size="5"><?php foreach(['Vegetarian','Vegan','Low-Carb','Gluten-Free','Dairy-Free'] as $tag): ?><option value="<?=h($tag)?>" <?=in_array($tag,$recipe['diet_list'],true)?'selected':''?>><?=h($tag)?></option><?php endforeach; ?></select><small>Select only labels that accurately describe this recipe.</small></div>
<div class="form-field">
<label>Servings</label>
<input type="number" name="servings" min="1" max="50" value="<?=h($recipe['servings'])?>" required>
</div>
</div>
<div class="form-field">
<label>Short description</label>
<textarea name="description" rows="3" required>
<?=h($recipe['description'])?>
</textarea>
</div>
<div class="form-field">
<label>Ingredients (name | amount | unit; one per line)</label>
<textarea name="ingredients" rows="8" required>
<?=h(recipeTextArea($recipe,'ingredients'))?>
</textarea>
</div>
<div class="form-field">
<label>Cooking instructions (one step per line)</label>
<textarea name="steps" rows="8" required>
<?=h(recipeTextArea($recipe,'steps'))?>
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
