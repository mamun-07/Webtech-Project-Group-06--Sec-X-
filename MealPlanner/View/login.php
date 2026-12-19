<?php if (!defined('APP_ENTRY')) { http_response_code(403); exit('Open this page through index.php'); } ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Log in | Recipe Book &amp; Meal Planner</title>
<link rel="stylesheet" href="css/login.css">
<link rel="stylesheet" href="css/project.css">
</head>
<body class="login-page">
<div class="split">
<div class="form">
<div class="brand">
<img src="images/logo.png" alt="Recipe Book logo" width="56">
<h3> | Recipe Book &amp; Meal Planner</h3>
</div>
<h2 style="text-align:center">Welcome back</h2>
<p class="intro-text">Sign in to continue to your meal planning dashboard.</p>
<?php if ($flash): ?>
<p class="project-notice <?=h($flash['type'])?> compact" role="alert">
<?=h($flash['message'])?>
</p>
<?php endif; ?>
<form id="loginForm" method="post" action="index.php?page=login">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="login">
<div class="field">
<label for="username">
<b>Username or email</b>
</label>
<div class="input">👤 <input type="text" id="username" name="username" placeholder="Enter your username or email" value="<?=h($_COOKIE['remember_username'] ?? '')?>" autocomplete="username" required>
</div>
</div>
<div class="field">
<label for="password">
<b>Password</b>
</label>
<div class="input">🔒 <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
</div>
</div>
<div class="row">
<label class="check">
<input type="checkbox" name="remember" value="1" <?=isset($_COOKIE['remember_username'])?'checked':''?>> Remember username</label>
</div>
<button type="submit" class="btn">Log in</button>
</form>
<p class="alt">Don't have an account? <a href="index.php?page=register">Register</a>
</p>

</div>
</div>
<script src="js/login.js"></script>
</body>
</html>
