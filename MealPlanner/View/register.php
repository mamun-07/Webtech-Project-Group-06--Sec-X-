<?php if (!defined('APP_ENTRY')) { http_response_code(403); exit('Open this page through index.php'); } ?>
<?php $old = $_SESSION['old_input'] ?? []; unset($_SESSION['old_input']); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register | Recipe Book &amp; Meal Planner</title>
<link rel="stylesheet" href="css/login.css">
<link rel="stylesheet" href="css/project.css">
</head>
<body>
<div class="split">
<div class="form">
<div class="brand">
<img src="images/logo.png" alt="Recipe Book logo" width="56">
<h3> | Recipe Book &amp; Meal Planner</h3>
</div>
<h2 style="text-align:center">Create an account</h2>
<p style="color:#5B6B64;text-align:center">Choose your project role to get started.</p>
<?php if ($flash): ?>
<p class="project-notice <?=h($flash['type'])?> compact" role="alert">
<?=h($flash['message'])?>
</p>
<?php endif; ?>
<form method="post" action="index.php?page=register">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="register">
<div class="field">
<label for="name">
<b>Full name</b>
</label>
<div class="input">
<input id="name" name="name" maxlength="100" value="<?=h($old['name']??'')?>" required>
</div>
</div>
<div class="field">
<label for="username">
<b>Username</b>
</label>
<div class="input">
<input id="username" name="username" minlength="3" maxlength="30" value="<?=h($old['username']??'')?>" autocomplete="username" required>
</div>
</div>
<div class="field">
<label for="email">
<b>Email</b>
</label>
<div class="input">
<input id="email" name="email" type="email" maxlength="190" value="<?=h($old['email']??'')?>" required>
</div>
</div>
<div class="field">
<label for="role">
<b>Role</b>
</label>
<div class="input">
<select id="role" name="role" required>
<option value="">Choose a role</option>
<?php foreach(['cook'=>'Cook','student'=>'Student','health'=>'Health user'] as $value=>$label): ?>
<option value="<?=h($value)?>" <?=($old['role']??'')===$value?'selected':''?>>
<?=h($label)?>
</option>
<?php endforeach; ?>
</select>
</div>
</div>
<div class="field">
<label for="password">
<b>Password (at least 8 characters)</b>
</label>
<div class="input">
<input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
</div>
</div>
<div class="field">
<label for="confirm_password">
<b>Confirm password</b>
</label>
<div class="input">
<input id="confirm_password" name="confirm_password" type="password" minlength="8" autocomplete="new-password" required>
</div>
</div>
<button type="submit" class="btn">Register</button>
</form>
<p class="alt">Already registered? <a href="index.php?page=login">Log in</a>
</p>
<p class="muted">Admin accounts can only be created from local setup.</p>
</div>
</div>
</body>
</html>
