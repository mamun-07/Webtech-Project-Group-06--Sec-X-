<?php if (!defined('APP_ENTRY')) { http_response_code(403); exit('Open this page through index.php'); } ?>
<?php $adminModel = new AdminModel($db); $users = $adminModel->getUsers(); $recipes = (new CookModel($db))->getAllRecipes(); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Management | Recipe Book</title>
<link rel="stylesheet" href="css/management.css">
<link rel="stylesheet" href="css/project.css">
</head>
<body>
<div class="topbar">
<div class="inner">
<a class="brand" href="index.php?page=admin">
<img src="images/logo.png" alt="logo">Recipe Book &amp; Meal Planner</a>
<div class="links">
<a href="index.php?page=admin">Dashboard</a>
<a class="selected" href="index.php?page=management">Management</a>
</div>
<div class="account">
<span class="name">
<?=h($_SESSION['name'])?>
</span>
<form class="inline-form" method="post">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="logout">
<button class="logout app-logout" type="submit">Logout</button>
</form>
</div>
</div>
</div>
<div class="page">
<div class="intro">
<h1>Management Panel</h1>
<p>Manage registered accounts and shared recipes.</p>
</div>
<?php if ($flash): ?>
<p class="project-notice <?=h($flash['type'])?> compact">
<?=h($flash['message'])?>
</p>
<?php endif; ?>
<div class="users" id="userManagement">
<div class="heading">
<h2>User Management</h2>
</div>
<div class="filters">
<input id="userSearch" type="search" placeholder="Search name, username, or email">
<select id="roleFilter">
<option value="">All Roles</option>
<option>Admin</option>
<option>Cook</option>
<option>Student</option>
<option>Health</option>
</select>
<select id="statusFilter">
<option value="">All Status</option>
<option>Active</option>
<option>Inactive</option>
</select>
</div>
<div class="tablewrap">
<table class="table project-table">
<thead>
<tr>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach($users as $u): ?>
<tr class="user" data-name="<?=h(strtolower($u['name'].' '.$u['username'].' '.$u['email']))?>" data-role="<?=h(ucfirst($u['role']))?>" data-status="<?=((int)$u['is_active']?'Active':'Inactive')?>">
<td>
<?=h($u['name'])?>
<br>
<small>@<?=h($u['username'])?>
</small>
</td>
<td>
<?=h($u['email'])?>
</td>
<td>
<?=h(ucfirst($u['role']))?>
</td>
<td>
<span class="<?=((int)$u['is_active']?'active':'suspended')?>">
<?=((int)$u['is_active']?'Active':'Inactive')?>
</span>
</td>
<td>
<div class="table-actions">
<?php if ((int)$u['id'] !== (int)$_SESSION['user_id']): ?>
<form method="post" class="inline-form">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="admin-user-toggle">
<input type="hidden" name="id" value="<?=h($u['id'])?>">
<input type="hidden" name="active" value="<?=((int)$u['is_active']?0:1)?>">
<button class="<?=((int)$u['is_active']?'':'good')?>" type="submit">
<?=((int)$u['is_active']?'Suspend':'Activate')?>
</button>
</form>
<form method="post" class="inline-form" onsubmit="return confirm('Delete this user and their personal plan data?')">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="admin-user-delete">
<input type="hidden" name="id" value="<?=h($u['id'])?>">
<button class="danger" type="submit">Delete</button>
</form>
<?php else: ?>
<span class="muted">Current account</span>
<?php endif; ?>
</div>
</td>
</tr>
<?php endforeach; ?>
<?php if (!$users): ?>
<tr>
<td colspan="5">No users found.</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
<div class="recipes" id="recipes">
<div class="heading">
<h2>Recipe Management</h2>
</div>
<div class="tablewrap">
<table class="table project-table">
<thead>
<tr>
<th>Recipe</th>
<th>Category</th>
<th>Cook time</th>
<th>Created by</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php foreach($recipes as $r): ?>
<tr>
<td>
<?=h($r['title'])?>
</td>
<td>
<?=h($r['category'])?>
</td>
<td>
<?=h($r['cooking_time'])?> min</td>
<td>
<?=h($r['creator'] ?: 'Project sample')?> </td>
<td>
<div class="table-actions">
<a class="small-button" href="index.php?page=admin-recipe-detail&amp;id=<?=h($r['id'])?>" target="_blank" rel="noopener">View</a>
<form method="post" class="inline-form" onsubmit="return confirm('Delete this recipe?')">
<?php csrf_field(); ?>
<input type="hidden" name="action" value="admin-recipe-delete">
<input type="hidden" name="id" value="<?=h($r['id'])?>">
<button class="danger" type="submit">Delete</button>
</form>
</div>
</td>
</tr>
<?php endforeach; ?>
<?php if (!$recipes): ?>
<tr>
<td colspan="5">No recipes found.</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>
<script src="js/admin-management.js">
</script>
</body>
</html>
