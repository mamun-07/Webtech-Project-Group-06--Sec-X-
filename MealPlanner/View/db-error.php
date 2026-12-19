<?php if (!defined('APP_ENTRY')) { http_response_code(403); exit('Open this page through index.php'); } ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Database setup needed</title>
<link rel="stylesheet" href="css/project.css">
</head>
<body>
<main class="setup-box">
<h1>Database setup needed</h1>
<p>
<?=htmlspecialchars($dbErrorMessage, ENT_QUOTES, 'UTF-8')?>
</p>
<ol>
<li>Start Apache and MySQL in XAMPP.</li>
<li>Import <code>db/setup.sql</code> in phpMyAdmin.</li>
<li>Check connection details in <code>db/DBConn.php</code>.</li>
</ol>
<a href="setup.php">Create the first Admin</a>
</main>
</body>
</html>
