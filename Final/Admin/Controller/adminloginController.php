<?php 
require_once __DIR__ . "/../Model/db.php"; 
session_start();
// setcookie("test_cookie", "Hello", time() + 3600, "/");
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
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char (Bangladesh@123)
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
        {
            return "Please follow the rules";
        }
    return "";
}

$admLoginEmail = $admLoginPassword = $admLoginEmailError = $admLoginPasswordError =  "";


$Message = "";
$Remember = false;

//check that rememeber selected or not
if(isset($_COOKIE["remember_user"]))
{
    $admLoginEmail = $_COOKIE["remember_user"];
    $Remember = true;
   
}


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        
        $admLoginEmail = trim($_POST["email"] ?? "");
        $admLoginPassword = $_POST["password"] ?? "";
        $Remember = isset($_POST["remember"]);
        $admLoginEmailError = validateEmail($admLoginEmail);
        $admLoginPasswordError = validatePassword($admLoginPassword);

       if ($admLoginEmailError == "" && $admLoginPasswordError == "") {
            $db = new Database();
            $user = $db->loginUser($admLoginEmail, $admLoginPassword);

            if ($user) {
                session_regenerate_id(true);
                $_SESSION["loged_in"] = true;
                $_SESSION["uid"] = $user["id"];
                $_SESSION["name"] = $user["name"];
                $_SESSION["email"] = $admLoginEmail;
                $Message = "Logged In Success";

                if ($Remember) {
                    setcookie("remember_user", $admLoginEmail, time() + 86400, "/");
                } else {
                    setcookie("remember_user", "", time() - 86400, "/");
                }
            } else {
                $Message = "Invalid email or password";
            }
        }
    }
?>