<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?> | Recipe Book & Meal Planner</title>
  <link rel="stylesheet" href="../css/health.css">
</head>
<body>
  <div class="topbar">
    <div class="topbar-inner">
      <a class="brand" href="index.php">
        <img src="../images/logo.png" alt="Recipe Book & Meal Planner logo">
        <span>Recipe Book & Meal Planner</span>
      </a>

      <div class="nav-links">
        <a class="nav-link <?= $page === 'dashboard' ? 'active' : '' ?>" href="index.php">Dashboard</a>
        <a class="nav-link <?= $page === 'goals' ? 'active' : '' ?>" href="index.php?action=goals">Health Goals</a>
      </div>

      <div class="account-area">
        <span class="user-name"><?= htmlspecialchars($username) ?></span>
        <span class="account-icon">
          <svg viewBox="0 0 24 24">
            <circle cx="12" cy="8" r="4"></circle>
            <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7z"></path>
          </svg>
        </span>
        <a class="logout-button" href="../HomeIndex.html">Logout</a>
      </div>
    </div>
  </div>
