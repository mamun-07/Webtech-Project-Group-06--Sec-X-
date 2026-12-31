<?php
// TEMPORARY: pretends that the admin has logged in
session_start();
$_SESSION["loged_in"] = true;
$_SESSION["user_id"]  = 1;
$_SESSION["username"] = "admin";
$_SESSION["name"]     = "Admin";
$_SESSION["role"]     = "admin";
header("Location: Admin.php");
exit();
?>