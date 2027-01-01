<?php
include "../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Log in | Recipe Book & Meal Planner</title>
  <link rel="stylesheet" href="../../css/login.css">
</head>
<body class="login-page">
  <div class="split">
    <div class="form">
      <div class="brand">
        <img src="../../images/logo.png" alt="Recipe Book logo" width="56">
        <h3> | Recipe Book & Meal Planner</h3>
      </div>

      <h2>Welcome back</h2>
      <p class="intro-text">Sign in to continue.</p>

      <?php if ($message != "") { ?>
        <p class="project-notice error compact" role="alert"><?php echo $message; ?></p>
      <?php } ?>

      <form method="POST" action="">
        <div class="field">
          <label for="username"><b>Username or email</b></label>
          <div class="input">👤 <input type="text" id="username" name="username" placeholder="Enter your username or email" value="<?php echo htmlspecialchars($username); ?>" autocomplete="username"></div>
          <p class="fieldError"><?php echo $usernameErr; ?></p>
        </div>

        <div class="field">
          <label for="password"><b>Password</b></label>
          <div class="input">🔒 <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password"></div>
          <p class="fieldError"><?php echo $passwordErr; ?></p>
        </div>

        <div class="row">
          <label class="check">
            <input type="checkbox" name="remember" value="1" <?php if (isset($_COOKIE["remember_username"])) echo "checked"; ?>> Remember username
          </label>
        </div>

        <button type="submit" class="btn">Log in</button>
      </form>

      <p class="alt">Don't have an account? <a href="Register.php">Register</a></p>
    </div>
  </div>
</body>
</html>