<?php if (!defined('APP_ENTRY')) { http_response_code(403); exit('Open this page through index.php'); } ?>
<?php $recipeId=(int)($_GET['id']??0); $recipe=$recipeId>0?(new CookModel($db))->getRecipe($recipeId,(int)$_SESSION['user_id']):null; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Recipe Review | Recipe Book</title>
<link rel="stylesheet" href="css/admin.css">
<link rel="stylesheet" href="css/project.css">
</head>
<body>
<div class="topbar">
<div class="inner">
<a class="brand" href="index.php?page=admin">
<img src="images/logo.png" alt="logo">Recipe Book &amp; Meal Planner</a>
<div class="links">
<a href="index.php?page=admin">Dashboard</a>
<a class="selected" href="index.php?page=management">Management</a>
</div>
<div class="account">
<span class="name">
<?=h($_SESSION['name'])?>
</span>
<form class="inline-form" method="post">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="logout">
<button class="logout app-logout" type="submit">Logout</button>
</form>
</div>
</div>
</div>
<div class="page">
<p>
<a href="index.php?page=management#recipes">← Back to management</a>
</p>
<?php if(!$recipe): ?>
<h1>Recipe not found</h1>
<?php else: ?>
<h1>
<?=h($recipe['title'])?>
</h1>
<p>
<?=h($recipe['description'])?>
</p>
<p>
<strong>Category:</strong> <?=h($recipe['category'])?> · <strong>Time:</strong> <?=h($recipe['cooking_time'])?> min · <strong>Cuisine:</strong> <?=h($recipe['cuisine'])?> · <strong>Servings:</strong> <?=h($recipe['servings'])?>
</p>
<?php if($recipe['image']): ?>
<img style="max-width:420px;border-radius:12px" src="<?=h($recipe['image'])?>" alt="<?=h($recipe['title'])?>">
<?php endif; ?>
<h2>Ingredients</h2>
<ul>
<?php foreach($recipe['ingredients_list'] as $item): ?>
<li>
<?=h($item['name'])?> — <?=h($item['amount']??'')?> <?=h($item['unit']??'')?>
</li>
<?php endforeach; ?>
</ul>
<h2>Cooking Instructions</h2>
<ol>
<?php foreach($recipe['steps_list'] as $step): ?>
<li>
<?=h($step)?>
</li>
<?php endforeach; ?>
</ol>
<?php endif; ?>
</div>
</body>
</html>
