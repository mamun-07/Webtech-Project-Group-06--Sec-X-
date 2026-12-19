<?php
$title = 'Health Goals';
$page  = 'goals';
require __DIR__ . '/header.php';

$fields = [
    'calories' => '🔥 Daily Calorie Goal (kcal)',
    'protein'  => '💪 Protein Goal (g)',
    'carbs'    => '🌾 Carbohydrates Goal (g)',
    'fat'      => '💧 Fat Goal (g)'
];
?>
  <div class="page-wrap">
    <div class="page-heading">
      <h1>Health Goals & Preferences</h1>
      <p>Set your daily nutrition targets and choose your dietary preferences.</p>
    </div>

    <form method="POST" action="index.php?action=save" novalidate>
      <div class="panel">
        <div class="panel-heading"><h2>Daily Nutrition Goals</h2></div>
        <div class="panel-body goal-grid">
          <?php foreach ($fields as $name => $label): ?>
            <div class="goal">
              <label for="<?= $name ?>"><?= $label ?></label>
              <input type="number" id="<?= $name ?>" name="<?= $name ?>" min="1" value="<?= $goals[$name] ?>">
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="panel">
        <div class="panel-heading"><h2>Dietary Preferences</h2></div>
        <div class="panel-body diet-grid">
          <?php foreach ($dietList as $d): ?>
            <label class="diet <?= in_array($d, $checked) ? 'checked' : '' ?>">
              <input type="checkbox" name="diets[]" value="<?= $d ?>" <?= in_array($d, $checked) ? 'checked' : '' ?>
                     onchange="this.parentElement.classList.toggle('checked')"> <?= $d ?>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="button-row">
        <button type="submit" class="save-button">Save Goals</button>
        <a class="reset-button" style="text-decoration: none" href="index.php?action=goals&reset=1">Reset</a>
        <?php if ($error): ?>
          <span class="message error"><?= htmlspecialchars($error) ?></span>
        <?php endif; ?>
        <?php if ($success): ?>
          <span class="message"><?= htmlspecialchars($success) ?></span>
        <?php endif; ?>
      </div>
    </form>
  </div>
</body>
</html>
