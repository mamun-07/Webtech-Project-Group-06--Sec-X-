<?php
require_once __DIR__ . "/../Model/db.php";

$name = $username = $email = $role = "";
$nameErr = $usernameErr = $emailErr = $roleErr = $passwordErr = $confirmErr = $message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name     = trim($_POST["name"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $role     = $_POST["role"] ?? "";
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm"] ?? "";

    if ($name == "")
    {
        $nameErr = "Name is required";
    }
    elseif (strlen($name) > 100)
    {
        $nameErr = "Name is too long";
    }

    if ($username == "")
    {
        $usernameErr = "Username is required";
    }
    elseif (!preg_match("/^[A-Za-z0-9_]{3,30}$/", $username))
    {
        $usernameErr = "Use 3-30 letters, numbers or _";
    }

    if ($email == "")
    {
        $emailErr = "Email is required";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190)
    {
        $emailErr = "Invalid email";
    }

    if ($role != "cook" && $role != "student" && $role != "health")
    {
        $roleErr = "Select a role";
    }

    if ($password == "")
    {
        $passwordErr = "Password is required";
    }
    elseif (strlen($password) < 6)
    {
        $passwordErr = "Password must be at least 6 characters";
    }

    if ($confirm != $password)
    {
        $confirmErr = "Passwords do not match";
    }

    if ($nameErr == "" && $usernameErr == "" && $emailErr == "" && $roleErr == "" && $passwordErr == "" && $confirmErr == "")
    {
        $db = new Database();

        if ($db->findUser($username))
        {
            $usernameErr = "Username already taken";
        }
        elseif ($db->findUser($email))
        {
            $emailErr = "Email already registered";
        }
        elseif ($db->createUser($name, $username, $email, $role, $password))
        {
            header("Location: Login.php");
            exit();
        }
        else
        {
            $message = "Could not save. Please try again";
        }
    }
}
?>