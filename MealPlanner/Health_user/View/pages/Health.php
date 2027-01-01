<?php
include "../../Controller/HealthDashboardController.php";
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Health Dashboard | Recipe Book &amp; Meal Planner</title>
<link rel="stylesheet" href="../css/health.css">
</head>
<body>
<div class="topbar">
<div class="topbar-inner">
<a class="brand" href="Health.php">
<img src="../../../logo.png" alt="Recipe Book logo">
<span>Recipe Book &amp; Meal Planner</span>
</a>
<div class="nav-links">
<a class="nav-link active" href="Health.php">Dashboard</a>
<a class="nav-link" href="HealthGoals.php">Health Goals</a>
</div>
<div class="account-area">
<span class="user-name">
<?=htmlspecialchars($_SESSION['name'])?>
</span>
<form class="inline-form" method="post" action="../../../Admin/View/pages/Logout.php">


<button class="logout-button app-logout" type="submit">Logout</button>
</form>
</div>
</div>
</div>
<div class="page-wrap">
<?php if($flash): ?>
<p class="project-notice <?=htmlspecialchars($flash['type'])?> compact">
<?=htmlspecialchars($flash['message'])?>
</p>
<?php endif; ?>
<div class="page-heading">
<h1>Your Nutrition Dashboard</h1>
<p>Record and review the meal and nutrition values you enter.</p>
</div>
<div class="goal-note">
<strong>Your saved daily goals:</strong> <?=htmlspecialchars($goals['calories_goal'])?> kcal · <?=htmlspecialchars($goals['protein_goal'])?> g protein · <?=htmlspecialchars($goals['carbs_goal'])?> g carbs · <?=htmlspecialchars($goals['fat_goal'])?> g fat. These are personal values you entered, not recommendations or calculated targets.</div>
<section class="panel" aria-labelledby="daily-progress-heading">
<div class="panel-heading"><h2 id="daily-progress-heading">Today’s nutrition totals</h2></div>
<div class="panel-body health-progress-grid">
<?php foreach($progressMetrics as [$label,$key,$goalKey,$unit]): $goal=(float)$goals[$goalKey]; $current=(float)$todayTotals[$key]; $percent=$goal>0?min(100,($current/$goal)*100):0; ?>
<div class="health-progress-item"><div class="health-progress-label"><strong><?=htmlspecialchars($label)?></strong><span><?=htmlspecialchars(round($current,1))?> / <?=htmlspecialchars(round($goal,1))?> <?=htmlspecialchars($unit)?></span></div><progress max="100" value="<?=htmlspecialchars(round($percent,1))?>"><?=htmlspecialchars(round($percent,1))?>%</progress></div>
<?php endforeach; ?>
<p class="muted">Totals use entries you recorded for <?=htmlspecialchars(date('F j, Y'))?> and compare them with your saved goals; this is not medical advice.</p>
</div></section>
<div class="panel">
<div class="panel-heading">
<h2>Add a Manual Meal Entry</h2>
</div>
<div class="panel-body">
<form class="health-form" method="post">

<input type="hidden" name="action" value="health-add-log">
<div class="form-row">
<div>
<label for="entry_date">Date</label>
<input id="entry_date" type="date" name="entry_date" value="<?=htmlspecialchars(date('Y-m-d'))?>" required>
</div>
<div>
<label for="meal">Meal</label>
<select id="meal" name="meal">
<?php foreach(['Breakfast','Lunch','Dinner','Snack'] as $m): ?>
<option>
<?=htmlspecialchars($m)?>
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
</tr>
</thead>
<tbody>
<?php foreach($logs as $entry): ?>
<tr>
<td>
<?=htmlspecialchars($entry['entry_date'])?>
</td>
<td>
<?=htmlspecialchars($entry['meal'])?>
</td>
<td>
<?=htmlspecialchars($entry['food_name'])?>
</td>
<td>
<?=htmlspecialchars($entry['calories'])?> kcal</td>
<td>
<?=htmlspecialchars($entry['protein'])?> g</td>
<td>
<?=htmlspecialchars($entry['carbs'])?> g</td>
<td>
<?=htmlspecialchars($entry['fat'])?> g</td>
</tr>
<?php endforeach; ?>
<?php if(!$logs): ?>
<tr>
<td colspan="7">No meal entries yet. Add your own values above.</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>
</body>
</html>
