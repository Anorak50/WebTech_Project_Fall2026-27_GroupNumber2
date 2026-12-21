<?php 
require_once __DIR__ . "/../Model/db.php"; 
session_start();
// setcookie("test_cookie", "Hello", time() + 3600, "/");

// an admin who is already logged in,don't need the login page
// if(($_SESSION["role"] ?? "") == "admin")
// {
//     header("Location: admin.php");
//     exit();
// }

if(($_SESSION["logged_in"] ?? false) === true && ($_SESSION["role"] ?? "") === "admin")
{
    header("Location: admin.php");
    exit();
}



function validateEmail($Email)
{
    if($Email == "")
        {
            return "Email Is Required";
        }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a Valid Email Address";
        }
    return "";
}
// function validatePassword($Password)
// {
//     if($Password == "")
//         {
//             return "Password Is Required";
//         }
//     if(strlen($Password) < 8)
//         {
//             return "Password Must be at least 8 characters";
//         }
//     // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char (Bangladesh@123)
//     if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
//         {
//             return "Please follow the rules";
//         }
//     return "";
// }
//updated simpler validation for login password
function validatePassword($Password)
{
    if($Password == "")
    {
        return "Password Is Required";
    }
    return "";
}


$admLoginEmail = $admLoginPassword = $admLoginEmailError = $admLoginPasswordError =  "";


$Message = "";
$MessageColor = "red"; //additional edit 
$Remember = false;

//check that rememeber selected or not
if(isset($_COOKIE["remember_admin"]))
{
    $admLoginEmail = $_COOKIE["remember_admin"];
    $Remember = true;
   
}


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        
        $admLoginEmail = trim($_POST["email"] ?? "");
        $admLoginPassword = $_POST["password"] ?? "";
        $Remember = isset($_POST["remember"]);
        $admLoginEmailError = validateEmail($admLoginEmail);
        $admLoginPasswordError = validatePassword($admLoginPassword);

       if ($admLoginEmailError == "" && $admLoginPasswordError == "") 
        {
            $db = new Database();
            $admin = $db->loginAdmin($admLoginEmail, $admLoginPassword);

            // if ($admin) {
            //     session_regenerate_id(true);
            //     $_SESSION["loged_in"] = true;
            //     $_SESSION["uid"] = $admin["user_id"];
            //     $_SESSION["name"] = $admin["name"];
            //     $_SESSION["email"] = $admLoginEmail;
            //     $Message = "Logged In Success";

            //     if ($Remember) {
            //         setcookie("remember_admin", $admLoginEmail, time() + 86400, "/");
            //     } else {
            //         setcookie("remember_admin", "", time() - 86400, "/");
            //     }
            // } else {
            //     $Message = "Invalid email or password";
            // }


            if ($admin == null)
            {
                $Message = "Invalid email or password";
            }
            else if($admin["status"] != "active")
            {
                $Message = "This admin account is inactive";
            }
            else{
                session_regenerate_id(true);
                $_SESSION["logged_in"] = true;
                $_SESSION["role"] = "admin";
                $_SESSION["user_id"] = $admin["user_id"];
                $_SESSION["name"] = $admin["name"];
                $Message = "Logged In Success";

                if ($Remember) {
                    setcookie("remember_admin", $admLoginEmail, time() + 86400, "/");
                } else {
                    setcookie("remember_admin", "", time() - 86400, "/");
                }
                header("Location: admin.php");
                exit();
            }
        }
        else
        {
            $Message = "Please fix the errors above";
        }
    }
    //$admLoginPassword = "";
?>