<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

$username = $_COOKIE["remember_username"] ?? "";
$usernameErr = $passwordErr = $message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username == "")
    {
        $usernameErr = "Username is required";
    }

    if ($password == "")
    {
        $passwordErr = "Password is required";
    }

    if ($usernameErr == "" && $passwordErr == "")
    {
        $db = new Database();
        $user = $db->findUser($username);

        if (!$user || !password_verify($password, $user["password_hash"]))
        {
            $message = "Wrong username or password";
        }
        elseif ($user["is_active"] != 1)
        {
            $message = "Your account is suspended";
        }
        elseif ($user["role"] != "admin")
        {
            $message = "Your page is not ready yet";
        }
        else
        {
            session_regenerate_id(true);
            $_SESSION["loged_in"] = true;
            $_SESSION["user_id"]  = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["name"]     = $user["name"];
            $_SESSION["role"]     = $user["role"];

            if (isset($_POST["remember"]))
            {
                setcookie("remember_username", $username, time() + 86400, "/");
            }
            else
            {
                setcookie("remember_username", "", time() - 3600, "/");
            }

             header("Location: Admin.php");
            exit();
            exit();
        }
    }
}
?>