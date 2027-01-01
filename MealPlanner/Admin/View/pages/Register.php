<?php
include "../../Controller/RegisterController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register | Recipe Book & Meal Planner</title>
 <link rel="stylesheet" href="../../css/register.css">
</head>
<body>
  <div class="split">
    <div class="form">
      <div class="brand">
        <img src="../../images/logo.png" alt="" width="56">
        <h3> | Recipe Book & Meal Planner</h3>
      </div>

      <h2 style="text-align: center;">Create account</h2>

      <form method="POST" action="">
        <div class="field">
          <label for="name"><b>Name</b></label>
          <div class="input">
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">
          </div>
          <p class="fieldError"><?php echo $nameErr; ?></p>
        </div>

        <div class="field">
          <label for="username"><b>Username</b></label>
          <div class="input">
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>">
          </div>
          <p class="fieldError"><?php echo $usernameErr; ?></p>
        </div>

        <div class="field">
          <label for="email"><b>Email</b></label>
          <div class="input">
            <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
          </div>
          <p class="fieldError"><?php echo $emailErr; ?></p>
        </div>

        <div class="field">
          <label for="role"><b>Role</b></label>
          <div class="input">
           <select id="role" name="role">
              <option value="">Select a role</option>
              <option value="cook" <?php if ($role == "cook") echo "selected"; ?>>Home Cooking Enthusiast</option>
              <option value="student" <?php if ($role == "student") echo "selected"; ?>>Student</option>
              <option value="health" <?php if ($role == "health") echo "selected"; ?>>Health-Conscious User</option>
            </select>
          </div>
          <p class="fieldError"><?php echo $roleErr; ?></p>
        </div>

        <div class="field">
          <label for="password"><b>Password</b></label>
          <div class="input">
            <input type="password" id="password" name="password">
          </div>
          <p class="fieldError"><?php echo $passwordErr; ?></p>
        </div>

        <div class="field">
          <label for="confirm"><b>Confirm Password</b></label>
          <div class="input">
            <input type="password" id="confirm" name="confirm">
          </div>
          <p class="fieldError"><?php echo $confirmErr; ?></p>
        </div>

        <p class="fieldError"><?php echo $message; ?></p>
        <button type="submit" class="btn">Register</button>
      </form>

      <p class="alt">Already have an account? <a href="Login.php">Log in</a></p>
    </div>
  </div>
</body>
</html>