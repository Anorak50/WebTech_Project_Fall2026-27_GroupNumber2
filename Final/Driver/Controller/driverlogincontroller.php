<?php 
require_once __DIR__ . "/../Model/db.php"; 

session_start();
function validateUserName($Username)
{
    if($Username=="")
    {
        return "Please enter you username";
    }
    else if(!preg_match("/^[a-zA-Z0-9_]{3,20}$/",$Username))
    {
        return "Username format is not valid";
    }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
    {
        return "Password Is Required";
    }
    if(strlen($Password) < 8)
    {
        return "Password Must be at least 8 characters";
    }
    else if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
    {
        return "Password is not strong enough";
    }
    return "";
}

$Username = "";
$Password = "";
$UsernameError = "";
$PasswordError = "";


$Message = "";
$Remember = false;


if(isset($_COOKIE["remember_user"]))
{
    $Username = $_COOKIE["remember_user"];
    $Remember = true;
   
}


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        
        $Username = trim($_POST["DrvLoginUsername"] ?? "");
        $Password = $_POST["DrvLoginPassword"] ?? "";
        $Remember = isset($_POST["remember"]);
        $UsernameError = validateUserName($Username);
        $PasswordError = validatePassword($Password);

        if($UsernameError == "" && $PasswordError == "")
            {   
                
                $db = new Database();

                $User = $db->loginDriver($Username, $Password);
                
                if($User)
                {   
                    session_regenerate_id(true);

                    $_SESSION["logged_in"] = true;
                    $_SESSION["username"] = $Username;
                    $Message = "Loged In Succcess";

                    if($Remember)
                    {
                        setcookie("remember_user", $Username, time() + 86400*7, "/");
                    }
                    else
                    {
                        setcookie("remember_user", "", time() - 86400*7, "/");
                    }
                }
                else
                {
                    $Message = "Invalid Username or Password";
                }
                header("Location: driver.html");
                exit();
            }
    }
?>