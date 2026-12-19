<?php if (!defined('APP_ENTRY')) { http_response_code(403); exit('Open this page through index.php'); } ?>
<?php
$healthModel = new HealthModel($db); $healthUserId=(int)$_SESSION['user_id']; $logs = $healthModel->getLogs($healthUserId); $goals = $healthModel->getGoals($healthUserId);
$dietOptions=['Vegetarian','Vegan','Low-Carb','Gluten-Free','Dairy-Free']; $dietParam=isset($_GET['diet'])&&is_string($_GET['diet'])?$_GET['diet']:($goals['preferences'][0]??''); $diet=$dietParam==='all'?'':(in_array($dietParam,$dietOptions,true)?$dietParam:''); $recommended=$healthModel->recommendedRecipes($healthUserId,$diet); $todayTotals=$healthModel->getTodayTotals($healthUserId,date('Y-m-d'));
$progressMetrics=[['Calories','calories','calories_goal','kcal'],['Protein','protein','protein_goal','g'],['Carbohydrates','carbs','carbs_goal','g'],['Fat','fat','fat_goal','g']];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Health Dashboard | Recipe Book &amp; Meal Planner</title>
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
<a class="nav-link active" href="index.php?page=health">Dashboard</a>
<a class="nav-link" href="index.php?page=health-goals">Health Goals</a>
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
<h1>Your Nutrition Dashboard</h1>
<p>Record and review the meal and nutrition values you enter.</p>
</div>
<div class="goal-note">
<strong>Your saved daily goals:</strong> <?=h($goals['calories_goal'])?> kcal · <?=h($goals['protein_goal'])?> g protein · <?=h($goals['carbs_goal'])?> g carbs · <?=h($goals['fat_goal'])?> g fat. These are personal values you entered, not recommendations or calculated targets.</div>
<section class="panel" aria-labelledby="recipe-recommendations">
<div class="panel-heading"><h2 id="recipe-recommendations">Recipe ideas</h2></div>
<div class="panel-body">
<p>Browse recipes using your chosen dietary label. Labels describe recipe ingredients and are not medical advice.</p>
<form class="filter-bar" method="get" action="index.php"><input type="hidden" name="page" value="health"><label for="dietFilter">Diet filter</label><select id="dietFilter" name="diet"><option value="all" <?=$diet===''?'selected':''?>>All recipes</option><?php foreach($dietOptions as $option): ?><option value="<?=h($option)?>" <?=$diet===$option?'selected':''?>><?=h($option)?></option><?php endforeach; ?></select><button class="small-button" type="submit">Filter</button></form>
<div class="health-recipe-grid">
<?php foreach(array_slice($recommended,0,6) as $recipe): ?><article class="health-recipe-card"><div class="card-image" style="background-color:<?=h($recipe['color']??'#e8f4e8')?>"><?php if(!empty($recipe['image'])):?><img src="<?=h($recipe['image'])?>" alt="<?=h($recipe['title'])?>"><?php else:?><span class="emoji"><?=h($recipe['emoji']??'🍽️')?></span><?php endif;?></div><h3><?=h($recipe['title'])?></h3><p><?=h($recipe['description'])?></p><p class="recipe-meta"><?=h($recipe['category'])?> · <?=h($recipe['cooking_time'])?> min · <?=h($recipe['cuisine'])?></p></article><?php endforeach; ?>
</div>
<?php if(!$recommended): ?><p class="empty-state">No recipes match this label yet.</p><?php endif; ?>
</div></section>
<section class="panel" aria-labelledby="daily-progress-heading">
<div class="panel-heading"><h2 id="daily-progress-heading">Today’s nutrition totals</h2></div>
<div class="panel-body health-progress-grid">
<?php foreach($progressMetrics as [$label,$key,$goalKey,$unit]): $goal=(float)$goals[$goalKey]; $current=(float)$todayTotals[$key]; $percent=$goal>0?min(100,($current/$goal)*100):0; ?>
<div class="health-progress-item"><div class="health-progress-label"><strong><?=h($label)?></strong><span><?=h(round($current,1))?> / <?=h(round($goal,1))?> <?=h($unit)?></span></div><progress max="100" value="<?=h(round($percent,1))?>"><?=h(round($percent,1))?>%</progress></div>
<?php endforeach; ?>
<p class="muted">Totals use entries you recorded for <?=h(date('F j, Y'))?> and compare them with your saved goals; this is not medical advice.</p>
</div></section>
<div class="panel">
<div class="panel-heading">
<h2>Add a Manual Meal Entry</h2>
</div>
<div class="panel-body">
<form class="health-form" method="post">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="health-add-log">
<div class="form-row">
<div>
<label for="entry_date">Date</label>
<input id="entry_date" type="date" name="entry_date" value="<?=h(date('Y-m-d'))?>" required>
</div>
<div>
<label for="meal">Meal</label>
<select id="meal" name="meal">
<?php foreach(['Breakfast','Lunch','Dinner','Snack'] as $m): ?>
<option>
<?=h($m)?>
</option>
<?php endforeach; ?>
</select>
</div>
<div>
<label for="food">Food or meal name</label>
<input id="food" name="food" maxlength="150" required>
</div>
<div>
<label for="calories">Calories (kcal)</label>
<input id="calories" name="calories" type="number" min="0" max="100000" step="0.01" value="0" required>
</div>
<div>
<label for="protein">Protein (g)</label>
<input id="protein" name="protein" type="number" min="0" max="100000" step="0.01" value="0" required>
</div>
<div>
<label for="carbs">Carbs (g)</label>
<input id="carbs" name="carbs" type="number" min="0" max="100000" step="0.01" value="0" required>
</div>
<div>
<label for="fat">Fat (g)</label>
<input id="fat" name="fat" type="number" min="0" max="100000" step="0.01" value="0" required>
</div>
<div>
<button class="save-button" type="submit">Save Entry</button>
</div>
</div>
</form>
</div>
</div>
<div class="panel">
<div class="panel-heading">
<h2>Meal &amp; Nutrition Entries</h2>
</div>
<div class="table-wrap">
<table class="project-table">
<thead>
<tr>
<th>Date</th>
<th>Meal</th>
<th>Food</th>
<th>Calories</th>
<th>Protein</th>
<th>Carbs</th>
<th>Fat</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php foreach($logs as $entry): ?>
<tr>
<td>
<?=h($entry['entry_date'])?>
</td>
<td>
<?=h($entry['meal'])?>
</td>
<td>
<?=h($entry['food_name'])?>
</td>
<td>
<?=h($entry['calories'])?> kcal</td>
<td>
<?=h($entry['protein'])?> g</td>
<td>
<?=h($entry['carbs'])?> g</td>
<td>
<?=h($entry['fat'])?> g</td>
<td>
<form method="post" onsubmit="return confirm('Delete this entry?')">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="health-delete-log">
<input type="hidden" name="id" value="<?=h($entry['id'])?>">
<button class="danger" type="submit">Delete</button>
</form>
</td>
</tr>
<?php endforeach; ?>
<?php if(!$logs): ?>
<tr>
<td colspan="8">No meal entries yet. Add your own values above.</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>
</body>
</html>
