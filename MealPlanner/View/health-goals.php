<?php if (!defined('APP_ENTRY')) { http_response_code(403); exit('Open this page through index.php'); } ?>
<?php $goals=(new HealthModel($db))->getGoals((int)$_SESSION['user_id']); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Health Goals | Recipe Book &amp; Meal Planner</title>
<link rel="stylesheet" href="css/health.css">
<link rel="stylesheet" href="css/project.css">
</head>
<body>
<div class="topbar">
<div class="topbar-inner">
<a class="brand" href="index.php?page=health">
<img src="images/logo.png" alt="Recipe Book logo">
<span>Recipe Book &amp; Meal Planner</span>
</a>
<div class="nav-links">
<a class="nav-link" href="index.php?page=health">Dashboard</a>
<a class="nav-link active" href="index.php?page=health-goals">Health Goals</a>
</div>
<div class="account-area">
<span class="user-name">
<?=h($_SESSION['name'])?>
</span>
<form class="inline-form" method="post">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="logout">
<button class="logout-button app-logout" type="submit">Logout</button>
</form>
</div>
</div>
</div>
<div class="page-wrap">
<?php if($flash): ?>
<p class="project-notice <?=h($flash['type'])?> compact">
<?=h($flash['message'])?>
</p>
<?php endif; ?>
<div class="page-heading">
<h1>Health Goals &amp; Preferences</h1>
<p>Save your own daily target values and dietary preferences.</p>
</div>
<p class="goal-note">These fields store user-entered information only. This project does not calculate nutrition values or provide medical recommendations.</p>
<form method="post" action="index.php?page=health-goals">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="health-save-goals">
<div class="panel">
<div class="panel-heading">
<h2>Daily Nutrition Goals</h2>
</div>
<div class="panel-body goal-grid">
<div class="goal">
<label for="calories">🔥 Daily Calorie Goal (kcal)</label>
<input type="number" id="calories" name="calories" min="1" step="0.01" value="<?=h($goals['calories_goal'])?>" required>
</div>
<div class="goal">
<label for="protein">💪 Protein Goal (g)</label>
<input type="number" id="protein" name="protein" min="1" step="0.01" value="<?=h($goals['protein_goal'])?>" required>
</div>
<div class="goal">
<label for="carbs">🌾 Carbohydrates Goal (g)</label>
<input type="number" id="carbs" name="carbs" min="1" step="0.01" value="<?=h($goals['carbs_goal'])?>" required>
</div>
<div class="goal">
<label for="fat">💧 Fat Goal (g)</label>
<input type="number" id="fat" name="fat" min="1" step="0.01" value="<?=h($goals['fat_goal'])?>" required>
</div>
</div>
</div>
<div class="panel">
<div class="panel-heading">
<h2>Dietary Preferences</h2>
</div>
<div class="panel-body diet-grid">
<?php foreach(['Vegetarian','Vegan','Low-Carb','Gluten-Free','Dairy-Free'] as $diet): ?>
<label class="diet">
<input type="checkbox" name="preferences[]" value="<?=h($diet)?>" <?=in_array($diet,$goals['preferences'],true)?'checked':''?>> <?=h($diet)?>
</label>
<?php endforeach; ?>
</div>
</div>
<div class="button-row">
<button class="save-button" type="submit">Save Goals</button>
<button class="reset-button" type="submit" name="reset" value="1">Reset to starter values</button>
</div>
</form>
</div>
</body>
</html>
