<?php if (!defined('APP_ENTRY')) { http_response_code(403); exit('Open this page through index.php'); } ?>
<?php
$studentModel = new StudentModel($db);
$userId = (int)$_SESSION['user_id'];
$plan = $studentModel->getPlan($userId);
$editId = isset($_GET['edit']) && is_string($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editItem = $editId > 0 ? $studentModel->getPlanItem($editId, $userId) : null;
if (!$editItem) $editId = 0;

$recipeList = (new CookModel($db))->listForStudent();
$templates = $studentModel->getTemplates($userId);
$days = ['Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday'];
$weekDays = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
$meals = ['Breakfast','Lunch','Dinner'];
$planGrid = [];
foreach ($weekDays as $day) {
    foreach ($meals as $meal) $planGrid[$day][$meal] = [];
}
foreach ($plan as $item) {
    if (isset($planGrid[$item['plan_day']][$item['meal_time']])) {
        $planGrid[$item['plan_day']][$item['meal_time']][] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meal Planner</title>
    <link rel="stylesheet" href="css/student.css">
</head>
<body>
    <div class="naviBar">
        <img src="images/logo.png" alt="Recipe Book logo">
        <span class="rbmp">Recipe Book &amp; Meal Planner</span>
        <span class="divider"></span>
        <span class="meal"><a href="index.php?page=student">Meal Planner</a></span>
        <span class="shoppinglist"><a href="index.php?page=shopping-list">Shopping List</a></span>
        <span class="sname"><?=h($_SESSION['name'])?></span>
        <span class="divider1"></span>
        <form method="post" style="display:inline;">
            <?php csrf_field(); ?>
            <input type="hidden" name="action" value="logout">
            <button type="submit" class="btn-logout" style="border:0;cursor:pointer;font-size:12px;font-weight:bold;color:rgb(24,42,36);">Logout</button>
        </form>
    </div>

    <div>
        <h1 class="wlc">Welcome Back!</h1>
        <p class="plan">Plan your weekly meals and organize your shopping easily</p>
    </div>

    <?php if ($flash): ?>
        <p style="margin-left:34px;color:<?=($flash['type']==='error'?'#b3261e':'#2f6b52')?>;font-weight:bold;">
            <?=h($flash['message'])?>
        </p>
    <?php endif; ?>

    <div class="weekplandiv">
        <h2 class="weekhead">My Weekly Meal Plan</h2>
        <form method="post" style="display:inline-flex;gap:6px;align-items:center" onsubmit="return confirm('Save the current week as a template? An existing template with this name will be replaced.')">
            <?php csrf_field(); ?><input type="hidden" name="action" value="meal-template-save">
            <input name="template_name" maxlength="80" placeholder="Template name" required aria-label="Template name">
            <button id="save-btn" class="green-btn" type="submit">💾 Save Template</button>
        </form>
        <?php if ($templates): ?>
        <form method="post" style="display:inline-flex;gap:6px;align-items:center">
            <?php csrf_field(); ?><input type="hidden" name="action" value="meal-template-load">
            <select name="template_name" required aria-label="Choose a saved template"><option value="">Choose template</option><?php foreach ($templates as $template): ?><option value="<?=h($template['template_name'])?>"><?=h($template['template_name'])?> (<?=h($template['items'])?> meals)</option><?php endforeach; ?></select>
            <button id="load-btn" class="yellow-btn" type="submit">📂 Load Template</button>
        </form>
        <?php endif; ?>
        <form method="post" style="display:inline" onsubmit="return confirm('Clear this week? Saved templates will be kept.')">
            <?php csrf_field(); ?><input type="hidden" name="action" value="meal-clear-week">
            <button id="clear-btn" class="clear-outline" type="submit">🗑 Clear Week</button>
        </form>
    </div>

    <h2 class="reciptionhead"><?=$editItem ? 'Edit Meal in Plan' : 'Add Recipe to Plan'?></h2>
    <form class="reciptionplandiv" method="post" action="index.php?page=student">
        <?php csrf_field(); ?>
        <input type="hidden" name="action" value="<?=$editItem ? 'meal-update' : 'meal-add'?>">
        <?php if ($editItem): ?>
            <input type="hidden" name="id" value="<?=h($editItem['id'])?>">
        <?php endif; ?>

        <input type="search" class="search" id="search" placeholder="🔍 Search by recipe..." autocomplete="off">

        <div class="option" id="recipeList">
            <?php foreach ($recipeList as $recipe): ?>
                <label class="recipe-item" data-name="<?=h(strtolower($recipe['title']))?>">
                    <input type="radio" name="recipe_id" value="<?=h($recipe['id'])?>" required
                        <?=($editItem && (int)$editItem['recipe_id']===(int)$recipe['id'])?'checked':''?>>
                    <?=h($recipe['title'])?>
                </label>
            <?php endforeach; ?>
        </div>

        <div class="day">
            <label for="day">Day</label><br>
            <select class="day1" id="day" name="day" required>
                <option value="">Select a day</option>
                <?php foreach ($days as $day): ?>
                    <option value="<?=h($day)?>" <?=($editItem && $editItem['plan_day']===$day)?'selected':''?>><?=h($day)?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mealtime">
            <label for="mealtime">Meal</label><br>
            <select class="mealtime1" id="mealtime" name="meal" required>
                <option value="">Select a meal</option>
                <?php foreach ($meals as $meal): ?>
                    <option value="<?=h($meal)?>" <?=($editItem && $editItem['meal_time']===$meal)?'selected':''?>><?=h($meal)?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="btnAdd" id="btnAdd">
            <?=$editItem ? 'Save Changes' : '+ Add to Meal Plan'?>
        </button>
        <?php if ($editItem): ?>
            <a href="index.php?page=student" style="position:absolute;top:410px;left:18px;">Cancel edit</a>
        <?php endif; ?>
        <span class="errormsg" id="errormsg"></span>
    </form>

    <div>
        <table class="mealTable">
            <thead>
                <tr><th>Day</th><th>Breakfast</th><th>Lunch</th><th>Dinner</th></tr>
            </thead>
            <tbody>
                <?php foreach ($weekDays as $day): ?>
                    <tr>
                        <td><?=h($day)?></td>
                        <?php foreach ($meals as $meal): ?>
                            <td>
                                <?php if (empty($planGrid[$day][$meal])): ?>
                                    —
                                <?php else: ?>
                                    <?php foreach ($planGrid[$day][$meal] as $item): ?>
                                        <div style="margin:3px 0;">
                                            <?=h($item['title'])?>
                                            <a href="index.php?page=student&amp;edit=<?=h($item['id'])?>" title="Edit this meal">✎</a>
                                            <form method="post" style="display:inline;">
                                                <?php csrf_field(); ?>
                                                <input type="hidden" name="action" value="meal-delete">
                                                <input type="hidden" name="id" value="<?=h($item['id'])?>">
                                                <button type="submit" title="Remove this meal" style="border:0;background:transparent;color:#b3261e;cursor:pointer;">×</button>
                                            </form>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="js/student.js"></script>
</body>
</html>
