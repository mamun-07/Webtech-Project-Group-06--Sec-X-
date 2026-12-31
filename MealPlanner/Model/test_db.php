<?php
require_once __DIR__ . "/AdminModel.php";
$admin = new AdminModel();
echo $admin->message . "<br>";
echo "Total users: " . $admin->countUsers() . "<br>";
echo "Active users: " . $admin->countActiveUsers() . "<br>";
echo "Total recipes: " . $admin->countRecipes() . "<br>";
echo "<pre>";
print_r($admin->getUsers());
echo "</pre>";