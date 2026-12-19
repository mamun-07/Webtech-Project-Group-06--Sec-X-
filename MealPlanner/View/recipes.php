<?php if (!defined('APP_ENTRY')) { http_response_code(403); exit('Open this page through index.php'); } ?>
<?php
$model = new CookModel($db); $query = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$category = $_GET['category'] ?? 'All'; if (!in_array($category,['All','Breakfast','Lunch','Dinner','Snacks'],true)) $category='All';
$favoritesOnly = ($_GET['show'] ?? '') === 'favorites';
$recipes = $model->getRecipes((int)$_SESSION['user_id'], $query, $category, $favoritesOnly);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>My Recipes | Recipe Book &amp; Meal Planner</title>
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
<?php if ($flash): ?>
<p class="project-notice <?=h($flash['type'])?> compact">
<?=h($flash['message'])?>
</p>
<?php endif; ?>
<div class="welcome">
<div>
<h1>Welcome back, Chef!</h1>
<p>Manage recipes, search ingredients, and keep your favorites.</p>
</div>
<a class="add-button" href="index.php?page=recipe-detail&amp;id=new">+ Add New Recipe</a>
</div>
<div class="recipe-box">
<h2>👨‍🍳 My Recipe Box</h2>
<form class="filter-bar" id="recipeFilter" method="get" action="index.php">
<input type="hidden" name="page" value="recipes">
<input id="recipeQuery" type="search" name="q" placeholder="Search recipe or ingredient..." value="<?=h($query)?>" autocomplete="off">
<select id="recipeCategory" name="category">
<?php foreach(['All','Breakfast','Lunch','Dinner','Snacks'] as $c): ?>
<option value="<?=h($c)?>" <?=$category===$c?'selected':''?>>
<?=h($c==='All'?'All categories':$c)?>
</option>
<?php endforeach; ?>
</select>
<?php if ($favoritesOnly): ?>
<input type="hidden" name="show" value="favorites">
<?php endif; ?>
<button class="small-button" type="submit">Search</button>
<a class="small-button" href="index.php?page=recipes&amp;show=favorites">💚 Favorites</a>
<a class="small-button" href="index.php?page=recipes">All recipes</a>
</form>
<div class="recipe-grid" id="recipeGrid" data-csrf="<?=h(csrf_token())?>">
<?php foreach($recipes as $r): ?>
<div class="recipe-card">
<div class="card-image" style="background-color:<?=h($r['color'])?>">
<?php if ($r['image'] !== ''): ?>
<img src="<?=h($r['image'])?>" alt="<?=h($r['title'])?>">
<?php else: ?>
<span class="emoji">
<?=h($r['emoji'])?>
</span>
<?php endif; ?>
<form method="post" class="favorite-form">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="recipe-favorite">
<input type="hidden" name="id" value="<?=h($r['id'])?>">
<button type="submit" class="heart" aria-label="Toggle favorite">
<?=((int)$r['favorite']?'♥':'♡')?>
</button>
</form>
</div>
<h3>
<?=h($r['title'])?>
</h3>
<p class="recipe-meta">
<span>🕒 <?=h($r['cooking_time'])?> mins</span>
<span>🍴 <?=h($r['category'])?>
</span>
<span>⭐ <?=((float)$r['rating']>0?h($r['rating']).'/5':'Not rated')?>
</span>
</p>
<a class="view-btn" href="index.php?page=recipe-detail&amp;id=<?=h($r['id'])?>">View Recipe</a>
</div>
<?php endforeach; ?>
</div>
<p class="empty-state" id="recipeEmpty" <?= $recipes ? 'hidden' : '' ?>>No recipes found. Try a different search or category.</p>
</div>
</div>
<script src="js/recipe-search.js"></script>
</body>
</html>
