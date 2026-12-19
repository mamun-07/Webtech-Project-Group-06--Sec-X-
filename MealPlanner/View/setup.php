<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>First Admin Setup | Recipe Book &amp; Meal Planner</title>
<link rel="stylesheet" href="css/login.css">
<link rel="stylesheet" href="css/project.css">
</head>
<body>
<main class="setup-box">
    <img src="images/logo.png" alt="Recipe Book logo" width="56">
    <h1>Create the first Admin</h1>
    <?php if (!empty($setupError)): ?>
        <p class="project-notice error"><?=h_setup($setupError)?></p>
    <?php elseif ($adminExists): ?>
        <p>An Admin account already exists. This setup page is locked. Remove or rename <code>setup.php</code> now.</p>
        <a class="btn-link" href="index.php?page=login">Go to login</a>
    <?php else: ?>
        <p>One-time local setup only. Public registration cannot create Admin accounts.</p>
        <?php if ($message !== ''): ?><p class="project-notice error"><?=h_setup($message)?></p><?php endif; ?>
        <form method="post" action="setup.php">
            <input type="hidden" name="setup_token" value="<?=h_setup($_SESSION['setup_token'])?>">
            <label>Full name<input name="name" maxlength="100" required></label>
            <label>Username<input name="username" minlength="3" maxlength="30" required></label>
            <label>Email<input name="email" type="email" maxlength="190" required></label>
            <label>Password<input name="password" type="password" minlength="8" required></label>
            <label>Confirm password<input name="confirm_password" type="password" minlength="8" required></label>
            <button class="btn" type="submit">Create Admin</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
