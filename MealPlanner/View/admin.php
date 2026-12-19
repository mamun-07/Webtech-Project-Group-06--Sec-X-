<?php if (!defined('APP_ENTRY')) { http_response_code(403); exit('Open this page through index.php'); } ?>
<?php
$adminModel = new AdminModel($db); $stats = $adminModel->getStats(); $users = $adminModel->getUsers();
$recentUsers = array_slice($users, 0, 5);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard | Recipe Book</title>
<link rel="stylesheet" href="css/admin.css">
<link rel="stylesheet" href="css/project.css">
</head>
<body>
<div class="topbar">
<div class="inner">
<a class="brand" href="index.php?page=admin">
<img src="images/logo.png" alt="logo">Recipe Book &amp; Meal Planner</a>
<div class="links">
<a class="selected" href="index.php?page=admin">Dashboard</a>
<a href="index.php?page=management">Management</a>
</div>
<div class="account">
<span class="name">
<?=h($_SESSION['name'])?>
</span>
<span class="icon">👤</span>
<form class="inline-form" method="post">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="logout">
<button class="logout app-logout" type="submit">Logout</button>
</form>
</div>
</div>
</div>
<?php if ($flash): ?>
<p class="project-notice <?=h($flash['type'])?>">
<?=h($flash['message'])?>
</p>
<?php endif; ?>
<div class="page" id="dashboard">
<div class="intro">
<div>
<h1>Admin Dashboard</h1>
<p>Overview of users and shared recipes.</p>
</div>
</div>
<div class="stats">
<div class="stat">
<div class="symbol">👥</div>
<div>
<h3>Total Users</h3>
<p class="number">
<?=h($stats['users'])?>
</p>
<p class="note">Registered accounts</p>
</div>
</div>
<div class="stat">
<div class="symbol">📖</div>
<div>
<h3>Total Recipes</h3>
<p class="number">
<?=h($stats['recipes'])?>
</p>
<p class="note">Available recipes</p>
</div>
</div>
<div class="stat">
<div class="symbol">✓</div>
<div>
<h3>Active Users</h3>
<p class="number">
<?=h($stats['active'])?>
</p>
<p class="note">Accounts currently enabled</p>
</div>
</div>
</div>
<div class="overview">
<div class="users">
<div class="heading">
<h2>Recent Users</h2>
</div>
<div class="tablewrap">
<table>
<thead>
<tr>
<th>Name</th>
<th>Role</th>
<th>Status</th>
</tr>
</thead>
<tbody>
<?php foreach($recentUsers as $u): ?>
<tr>
<td>
<?=h($u['name'])?>
</td>
<td>
<?=h(ucfirst($u['role']))?>
</td>
<td>
<span class="<?=((int)$u['is_active']?'active':'suspended')?>">
<?=((int)$u['is_active']?'Active':'Inactive')?>
</span>
</td>
</tr>
<?php endforeach; ?>
<?php if (!$recentUsers): ?>
<tr>
<td colspan="3">No users yet.</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
<div class="footer">
<a class="more" href="index.php?page=management">View All Users</a>
</div>
</div>
</div>
<div class="quick">
<div class="heading">
<h2>Management Access</h2>
</div>
<div class="cards">
<a class="card" href="index.php?page=management">
<span class="symbol">👥</span>
<strong>Manage Users</strong>
<span>View roles, activate/suspend accounts, or delete a user.</span>
</a>
<a class="card" href="index.php?page=management#recipes">
<span class="symbol">📑</span>
<strong>Manage Recipes</strong>
<span>Review shared recipes and remove one when needed.</span>
</a>
</div>
</div>
</div>
</body>
</html>
