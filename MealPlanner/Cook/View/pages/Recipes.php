<?php
include "../../Controller/RecipesController.php";
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Recipes | Recipe Book &amp; Meal Planner</title>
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
<?php if ($flash): ?>
<p class="project-notice <?=htmlspecialchars($flash['type'])?> compact">
<?=htmlspecialchars($flash['message'])?>
</p>
<?php endif; ?>
<div class="welcome">
<div>
<h1>Welcome back, Chef!</h1>
<p>Manage recipes, search ingredients, and keep your favorites.</p>
</div>
<a class="add-button" href="RecipeDetail.php?id=new">+ Add New Recipe</a>
</div>
<div class="recipe-box">
<h2>👨‍🍳 My Recipe Box</h2>
<form class="filter-bar" id="recipeFilter" method="get" action="Recipes.php">
<input id="recipeQuery" type="search" name="q" placeholder="Search recipe or ingredient..." value="<?=htmlspecialchars($query)?>" autocomplete="off">
<select id="recipeCategory" name="category">
<?php foreach(['All','Breakfast','Lunch','Dinner','Snacks'] as $c): ?>
<option value="<?=htmlspecialchars($c)?>" <?=$category===$c?'selected':''?>>
<?=htmlspecialchars($c==='All'?'All categories':$c)?>
</option>
<?php endforeach; ?>
</select>
<?php if ($favoritesOnly): ?>
<input type="hidden" name="show" value="favorites">
<?php endif; ?>
<button class="small-button" type="submit">Search</button>
<a class="small-button" href="Recipes.php?show=favorites">💚 Favorites</a>
<a class="small-button" href="Recipes.php">All recipes</a>
</form>
<div class="recipe-grid" id="recipeGrid">
<?php foreach($recipes as $r): ?>
<div class="recipe-card">
<div class="card-image" style="background-color:<?=htmlspecialchars($r['color'])?>">
<?php if ($r['image'] !== ''): ?>
<img src="../<?=htmlspecialchars($r['image'])?>" alt="<?=htmlspecialchars($r['title'])?>">
<?php else: ?>
<span class="emoji">
<?=htmlspecialchars($r['emoji'])?>
</span>
<?php endif; ?>
<form method="post" class="favorite-form">

<input type="hidden" name="action" value="recipe-favorite">
<input type="hidden" name="id" value="<?=htmlspecialchars($r['id'])?>">
<button type="submit" class="heart" aria-label="Toggle favorite">
<?=((int)$r['favorite']?'♥':'♡')?>
</button>
</form>
</div>
<h3>
<?=htmlspecialchars($r['title'])?>
</h3>
<p class="recipe-meta">
<span>🕒 <?=htmlspecialchars($r['cooking_time'])?> mins</span>
<span>🍴 <?=htmlspecialchars($r['category'])?>
</span>
<span>⭐ <?=((float)$r['rating']>0?htmlspecialchars($r['rating']).'/5':'Not rated')?>
</span>
</p>
<a class="view-btn" href="RecipeDetail.php?id=<?=htmlspecialchars($r['id'])?>">View Recipe</a>
</div>
<?php endforeach; ?>
</div>
<p class="empty-state" id="recipeEmpty" <?= $recipes ? 'hidden' : '' ?>>No recipes found. Try a different search or category.</p>
</div>
</div>
<script src="../js/recipe-search.js"></script>
</body>
</html>
