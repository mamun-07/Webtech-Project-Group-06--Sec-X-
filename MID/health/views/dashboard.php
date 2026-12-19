<?php
$title = 'Health Dashboard';
$page  = 'dashboard';
require __DIR__ . '/header.php';

$cards = [
    ['🔥 Calories', 'calories', 'kcal'],
    ['💪 Protein',  'protein',  'g'],
    ['🌾 Carbs',    'carbs',    'g'],
    ['💧 Fat',      'fat',      'g']
];
$icons = ['Low-Carb' => '🥗', 'Vegan' => '🍲', 'Vegetarian' => '🥣'];
?>
  <div class="page-wrap">
    <div class="page-heading">
      <h1>Your Nutrition Dashboard</h1>
      <div class="today-date">📅 <?= date('D M d Y') ?></div>
      <p>Track your daily nutrition and make healthier food choices.</p>
    </div>

    <div class="stats-grid">
      <?php foreach ($cards as $card): ?>
        <?php
          $eaten = $total[$card[1]];
          $goal  = $goals[$card[1]];
          $unit  = $card[2];

          $percent = $eaten / $goal * 100;
          if ($percent > 100) {
              $percent = 100;
          }

          $left = $goal - $eaten;
          if ($left >= 0) {
              $note = $left . ' ' . $unit . ' left';
          } else {
              $note = (0 - $left) . ' ' . $unit . ' over';
          }
        ?>
        <div class="stat-card">
          <h2><?= $card[0] ?></h2>
          <p class="stat-number"><?= $eaten ?> <small>/ <?= $goal ?> <?= $unit ?></small></p>
          <div class="bar"><div class="bar-fill" style="width: <?= $percent ?>%"></div></div>
          <p class="stat-note"><?= $note ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="panel">
      <div class="panel-heading"><h2>Today's Meals</h2></div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Meal</th><th>Recipe</th><th>Calories</th><th>Protein (g)</th><th>Carbs (g)</th><th>Fat (g)</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($meals as $m): ?>
              <tr>
                <td><?= htmlspecialchars($m['meal']) ?></td>
                <td><?= htmlspecialchars($m['recipe']) ?></td>
                <td><?= $m['calories'] ?></td>
                <td><?= $m['protein'] ?></td>
                <td><?= $m['carbs'] ?></td>
                <td><?= $m['fat'] ?></td>
              </tr>
            <?php endforeach; ?>
            <tr class="total-row">
              <td>Total</td><td></td>
              <td><?= $total['calories'] ?></td>
              <td><?= $total['protein'] ?></td>
              <td><?= $total['carbs'] ?></td>
              <td><?= $total['fat'] ?></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="panel">
      <div class="panel-heading">
        <h2>Recommended Healthy Recipes</h2>
        <form method="GET" action="index.php">
          <select id="dietFilter" name="diet" onchange="this.form.submit()">
            <?php foreach (['All', 'Vegetarian', 'Vegan', 'Low-Carb'] as $option): ?>
              <option value="<?= $option ?>" <?= $diet === $option ? 'selected' : '' ?>>
                <?= $option === 'All' ? 'All Diets' : $option ?>
              </option>
            <?php endforeach; ?>
          </select>
        </form>
      </div>
      <div class="panel-body recipe-grid">
        <?php if (count($recipes) === 0): ?>
          <p>No recipes found.</p>
        <?php endif; ?>

        <?php foreach ($recipes as $r): ?>
          <div class="recipe-card">
            <div class="recipe-img"><?= $icons[$r['diet']] ?? '🍽️' ?></div>
            <h3><?= htmlspecialchars($r['name']) ?></h3>
            <p><?= $r['calories'] ?> kcal • <?= $r['protein'] ?> g protein • <?= $r['minutes'] ?> min</p>
            <a class="view-button" href="../pages/recipe-detail.html">View Recipe</a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</body>
</html>
