<?php
include "../../Controller/ManagementController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Management Panel | Recipe Book &amp; Meal Planner</title>
  <link rel="stylesheet" href="../../CSS/management.css">
</head>
<body>
  <div class="topbar">
    <div class="inner">
      <a class="brand" href="Admin.php">
        <img src="../../images/logo.png" alt="logo"> Recipe Book &amp; Meal Planner
      </a>
      <div class="links">
        <a href="Admin.php">Dashboard</a>
        <a class="selected" href="Management.php">Management</a>
      </div>
      <div class="account">
        <span class="name"><?php echo htmlspecialchars($adminName); ?></span>
        <span class="icon">
          <span class="emoji">👤</span>
        </span>
        <a class="logout" href="Logout.php">Logout</a>
      </div>
    </div>
  </div>

  <div class="page">
    <div class="intro">
      <h1>Management Panel</h1>
      <p>Manage users and moderate recipes.</p>
    </div>

    <div class="users" id="userManagement">
      <div class="heading">
        <h2>User Management</h2>
      </div>
      <div class="filters">
        <div class="search">
          <span class="glass" aria-hidden="true">🔍</span>
          <input id="userSearch" type="text" placeholder="Search users by name or email">
        </div>
        <select id="roleFilter">
          <option value="All Roles">All Roles</option>
          <option value="Admin">Admin</option>
          <option value="Student">Student</option>
          <option value="Health-Conscious User">Health-Conscious User</option>
          <option value="Home Cooking Enthusiast">Home Cooking Enthusiast</option>
        </select>
        <select id="statusFilter">
          <option value="All Status">All Status</option>
          <option value="Active">Active</option>
          <option value="Suspended">Suspended</option>
        </select>
      </div>
      <div class="tablewrap">
        <table class="table">
          <thead>
            <tr>
              <th>User Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $user) { ?>
            <tr class="user">
              <td><?php echo htmlspecialchars($user["name"]); ?></td>
              <td><?php echo htmlspecialchars($user["email"]); ?></td>
              <td><?php echo $roleNames[$user["role"]]; ?></td>
              <?php if ($user["is_active"] == 1) { ?>
                <td><span class="active">Active</span></td>
              <?php } else { ?>
                <td><span class="suspended">Suspended</span></td>
              <?php } ?>
              <td>
                <?php if ($user["id"] == $myId) { ?>
                  Your account
                <?php } else { ?>
                <form method="POST" action="">
                  <input type="hidden" name="user_id" value="<?php echo $user["id"]; ?>">
                  <?php if ($user["is_active"] == 1) { ?>
                    <button class="suspend" type="submit" name="action" value="suspend">Suspend</button>
                  <?php } else { ?>
                    <button class="activate" type="submit" name="action" value="activate">Activate</button>
                  <?php } ?>
                  <button class="delete" type="submit" name="action" value="delete"
                          onclick="return confirm('Delete this user?');">Delete</button>
                </form>
                <?php } ?>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="recipes" id="recipeModeration">
      <div class="heading">
        <h2>Recipe Moderation</h2>
      </div>
      <div class="tablewrap">
        <table class="table">
          <thead>
            <tr>
              <th>Recipe Name</th>
              <th>Submitted By</th>
              <th>Category</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recipes as $recipe) { ?>
            <tr class="recipe">
              <td><?php echo htmlspecialchars($recipe["title"]); ?></td>
              <td><?php echo htmlspecialchars($recipe["creator"] ?? "Unknown"); ?></td>
              <td><?php echo htmlspecialchars($recipe["category"]); ?></td>
              <td>
                <form method="POST" action="">
                  <input type="hidden" name="recipe_id" value="<?php echo $recipe["id"]; ?>">
                  <button class="view" type="button">View</button>
                  <button class="remove" type="submit" name="action" value="remove"
                          onclick="return confirm('Remove this recipe?');">Remove</button>
                </form>
              </td>
            </tr>
            <?php } ?>
            <?php if (count($recipes) == 0) { ?>
            <tr>
              <td colspan="4">No recipes yet.</td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="toast" id="toast"><?php echo htmlspecialchars($message); ?></div>
  <script src="../../js/management.js"></script>
</body>
</html>