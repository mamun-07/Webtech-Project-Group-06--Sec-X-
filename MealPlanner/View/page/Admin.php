<?php
include "../../Controller/AdminController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard | Recipe Book & Meal Planner</title>
  <link rel="stylesheet" href="../../CSS/admin.css">
</head>
<body>
  <div class="topbar">
    <div class="inner">
      <a class="brand" href="Admin.php">
        <img src="../../images/logo.png" alt="Recipe Book & Meal Planner logo">Recipe Book & Meal Planner
      </a>
      <div class="links">
        <a class="selected" href="Admin.php">Dashboard</a>
        <a href="Management.php">Management</a>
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

  <div class="page" id="dashboard">
    <div class="intro">
      <div>
        <h1>Admin Dashboard</h1>
        <p>Manage users, recipes, and platform activities.</p>
      </div>
    </div>

    <div class="stats">
      <div class="stat">
        <div class="symbol">
          <span class="emoji">👥</span>
        </div>
        <div>
          <h2>Total Users</h2>
          <p class="number"><?php echo $totalUsers; ?></p>
          <p class="note">Registered accounts</p>
        </div>
      </div>
      <div class="stat">
        <div class="symbol">
          <span class="emoji">📖</span>
        </div>
        <div>
          <h2>Total Recipes</h2>
          <p class="number"><?php echo $totalRecipes; ?></p>
          <p class="note">Available recipes</p>
        </div>
      </div>
      <div class="stat">
        <div class="symbol">
          <span class="emoji">✓</span>
        </div>
        <div>
          <h2>Active Users</h2>
          <p class="number"><?php echo $activeUsers; ?></p>
          <p class="note">Currently active accounts</p>
        </div>
      </div>
    </div>

    <div class="overview">
      <div class="users" id="recentUsers">
        <div class="heading">
          <h2>Recent Users</h2>
        </div>
        <div class="tablewrap">
          <table>
            <tr>
              <th>User Name</th> <th>Role</th> <th>Status</th>
            </tr>
            <?php foreach ($recentUsers as $user) { ?>
            <tr>
              <td><?php echo htmlspecialchars($user["name"]); ?></td>
              <td><?php echo $roleNames[$user["role"]]; ?></td>
              <?php if ($user["is_active"] == 1) { ?>
                <td><span class="active">Active</span></td>
              <?php } else { ?>
                <td><span class="suspended">Suspended</span></td>
              <?php } ?>
            </tr>
            <?php } ?>
            <?php if (count($recentUsers) == 0) { ?>
            <tr>
              <td colspan="3">No users yet.</td>
            </tr>
            <?php } ?>
          </table>
        </div>
        <div class="footer">
          <a class="more" href="Management.php">View All Users</a>
        </div>
      </div>
    </div>

    <div class="quick">
      <div class="heading">
        <h2>Quick Management Access</h2>
      </div>
      <div class="cards">
        <a class="card" href="Management.php">
          <span class="symbol">
            <span class="emoji">👥</span>
          </span>
          <span>
            <strong>Manage Users</strong>
            <small>View, suspend, activate or delete accounts.</small>
          </span>
        </a>
        <a class="card" href="Management.php#recipeModeration">
          <span class="symbol">
            <span class="emoji">📑</span>
          </span>
          <span>
            <strong>Moderate Recipes</strong>
            <small>Review and remove shared recipes.</small>
          </span>
        </a>
      </div>
    </div>
  </div>
</body>
</html>