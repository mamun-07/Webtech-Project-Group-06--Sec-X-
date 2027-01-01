<?php
// MODEL: all database work that every role needs (connect, find a user, create a user)
class Database
{
    protected $conn;
    public $message = "";

    // 1. Connect to the database
    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_OFF);   // we check errors ourselves
        $this->conn = new mysqli("localhost", "root", "", "recipe_book");

        if ($this->conn->connect_error) {
            die("Database connection failed: " . $this->conn->connect_error);
        }
        $this->message = "Database connected successfully!";
    }

    // 2. Find a user by username or by email (returns null if not found)
    public function findUser($login)
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $login, $login);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // 3. Save a new user with a hashed password (returns true or false)
    public function createUser($name, $username, $email, $role, $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (name, username, email, role, password_hash) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $username, $email, $role, $hash);
        return $stmt->execute();
    }
}
?>