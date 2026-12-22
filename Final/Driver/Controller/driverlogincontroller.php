<?php 
require_once __DIR__ . "/../Model/db.php"; 

session_start();
function validateUserName($Username)
{
    // if($Username=="")
    // {
    //     return "Please enter you username";
    // }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/",$Username))
    {
        return "Username format is not valid";
    }
    return "";
}

function validatePassword($Password)
{
    // if($Password == "")
    // {
    //     return "Password Is Required";
    // }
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


if(isset($_COOKIE["wayfare_driver"]))
{
    $Username = $_COOKIE["wayfare_driver"];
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
                    $_SESSION["user_id"]= $User["user_id"];
                    $_SESSION["username"] = $User["username"];
                    $_SESSION["name"] = $User["name"];
                    $_SESSION["role"] = "driver";
                    $Message = "Loged In Succcess";

                    if($Remember)
                    {
                        setcookie("wayfare_driver", $Username, time() + 86400*7, "/");
                    }
                    else
                    {
                        setcookie("wayfare_driver", "", time() - 86400*7, "/");
                    }

                    header("Location: driver.php");
                    exit();
                }
                else
                {
                    $Message = "Invalid Username or Password";
                }
                
            }
    }
?>