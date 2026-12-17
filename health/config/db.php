<?php
// Database connection (XAMPP default: user root, no password)
$conn = new mysqli("localhost", "root", "", "recipe_book");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
