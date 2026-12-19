<?php if (!defined('APP_ENTRY')) { http_response_code(403); exit('Open this page through index.php'); } ?>
<?php
$studentModel = new StudentModel($db);
$items = $studentModel->getShoppingItems((int)$_SESSION['user_id']);
$totalItems = count($items);
$purchasedItems = count(array_filter($items, function($item) { return (int)$item['is_checked'] === 1; }));

$remainingItems = $totalItems - $purchasedItems;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping List</title>
    <link rel="stylesheet" href="css/student -shopping-list.css">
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

    <div class="headAndP">
        <h1>My Shopping List</h1>
        <p>Manage your ingredients and keep track of your grocery items.</p>
        <p class="remain"><?=h($remainingItems)?> items remaining</p>
    </div>

    <?php if ($flash): ?>
        <p style="margin:0 50px 12px;color:<?=($flash['type']==='error'?'#b3261e':'#2f6b52')?>;font-weight:bold;">
            <?=h($flash['message'])?>
        </p>
    <?php endif; ?>

    <div class="addnew">Add New Ingredient</div>
    <form id="ingredientForm" method="post" action="index.php?page=shopping-list">
        <?php csrf_field(); ?>
        <input type="hidden" name="action" value="shopping-add">
        <div class="addbtm">
            <input type="text" class="src" id="src" name="name" placeholder="Enter ingredient name..." maxlength="120" required>
            <input type="number" class="srcn" id="srcn" name="quantity" placeholder="Quantity" min="0.01" step="0.01" required>
            <select class="dropdownbox" id="unit" name="unit" required>
                <option value="">Select unit</option>
                <option value="kg">Kg</option>
                <option value="g">g</option>
                <option value="L">litre</option>
                <option value="ml">ml</option>
                <option value="pieces">pieces</option>
                <option value="pack">pack</option>
            </select>
            <button type="submit" class="additem-btn">Add Item</button>
            <span class="error" id="nameError"></span>
            <span class="error" id="qtyError"></span>
            <span class="error" id="unitError"></span>
            <span class="success" id="successMsg"></span>
        </div>
    </form>

    <div class="shoppinghead">Shopping Checklist</div>
    <div>
        <table class="shoppingtable">
            <?php foreach ($items as $item): ?>
                <tr>
                    <td class="item">
                        <form method="post" style="display:inline;">
                            <?php csrf_field(); ?>
                            <input type="hidden" name="action" value="shopping-toggle">
                            <input type="hidden" name="id" value="<?=h($item['id'])?>">
                            <input type="checkbox" onchange="this.form.submit()" <?=((int)$item['is_checked']===1?'checked':'')?> aria-label="Mark <?=h($item['item_name'])?> purchased">
                        </form>
                        <span style="<?=((int)$item['is_checked']===1?'text-decoration:line-through;opacity:.6;':'')?>"><?=h($item['item_name'])?></span>
                    </td>
                    <td class="quantity"><?=h(number_format((float)$item['quantity'],2))?> <?=h($item['unit'])?></td>
                    <td>
                        <form method="post" style="display:inline;">
                            <?php csrf_field(); ?>
                            <input type="hidden" name="action" value="shopping-delete">
                            <input type="hidden" name="id" value="<?=h($item['id'])?>">
                            <button type="submit" aria-label="Remove <?=h($item['item_name'])?>" style="border:0;background:transparent;color:#b3261e;cursor:pointer;">X</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$items): ?>
                <tr><td colspan="3">Your shopping list is empty. Add an ingredient above.</td></tr>
            <?php endif; ?>
            <tr>
                <td colspan="3">Total Items: <?=h($totalItems)?> | Purchased: <?=h($purchasedItems)?> | Remaining: <?=h($remainingItems)?></td>
            </tr>
        </table>
    </div>

    <form method="post" style="display:inline;" onsubmit="return confirm('Remove all completed items?')">
        <?php csrf_field(); ?><input type="hidden" name="action" value="shopping-clear-completed">
        <button class="clearCom-btn" id="clearCom-btn" type="submit">Clear Completed</button>
    </form>
    <form method="post" style="display:inline;" onsubmit="return confirm('Clear the entire shopping list?')">
        <?php csrf_field(); ?><input type="hidden" name="action" value="shopping-clear-all">
        <button class="clearAll-btn" id="clearAll-btn" type="submit">Clear All</button>
    </form>
    <a class="backToMeal-btn" id="backToMeal-btn" href="index.php?page=student">Back to Meal Planner</a>
</body>
</html>
