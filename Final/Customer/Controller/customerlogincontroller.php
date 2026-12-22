<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

function validateUserName($UserName)
{
    if($UserName == "")
        {
            return "Username cannot be empty";
        }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
        {
            return "Username Must be 4-20 characters (letters, numbers, underscore)";
        }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
        {
            return "Password cannot be empty";
        }
    if(strlen($Password) < 8)
        {
            return "Password Must be at least 8 characters";
        }
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char (Bangladesh@123)
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
        {
            return "Please follow the rules";
        }
    return "";
}

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";

$Message = "";
$Remember = false;

//check that remember selected or not
if(isset($_COOKIE["remember_user"]))
{
    $UserName = $_COOKIE["remember_user"];
    $Remember = true;
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";
        $Remember = isset($_POST["remember"]);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);

        if($UserNameError == "" && $PasswordError == "")
            {
                $db = new Database();
                $user = $db->loginUser($UserName, $Password);

                if($user)
                    {
                        $_SESSION["loged_in"] = true;
                        $_SESSION["user_id"] = $user["user_id"];
                        $_SESSION["username"] = $user["username"];

                        if($Remember)
                            {
                                setcookie("remember_user", $UserName, time() + 86400, "/");
                            }
                        else{
                            setcookie("remember_user", "", time() - 86400, "/");
                        }

                        header("Location: customer.php");
                        exit();
                    }
                else
                    {
                        $Message = "Invalid Username or Password";
                    }
            }
    }
?>
