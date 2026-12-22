<?php
require_once __DIR__ . "/../Model/db.php";

function validateName($Name)
{
    if($Name == "")
        {
            return "Enter Your Name";
        }
    if(strlen($Name) < 6)
        {
            return "Name Must Be At Least 6 Characters";
        }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
        {
            return "Name must start with a letter and contain only letters, spaces or dots (6-50 characters)";
        }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
        {
            return "Enter Your Phone Number";
        }
    if(strlen($Phone) != 11)
        {
            return "Phone Number Must Be 11 Digits";
        }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/",$Phone))
        {
            return "Enter a valid Bangladeshi number (e.g. 01712345678)";
        }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
        {
            return "Please Enter Your Email";
        }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a Valid Email Address";
        }
    return "";
}

function validateUserName($UserName)
{
    if($UserName == "")
        {
            return "Please Enter Your Username";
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
            return "Please Enter Your Password";
        }
    if(strlen($Password) < 8)
        {
            return "Password Must be at least 8 characters";
        }
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
        {
            return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        }
    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
        {
            return "Please Select Your Gender";
        }
    return "";
}

function validateAddress($Address)
{
    if($Address == "")
        {
            return "Please Enter Your Address";
        }
    return "";
}

// load the logged in customer
$db = new Database();
$userId = $_SESSION["user_id"] ?? 0;
$customer = $db->getCustomer($userId);

if(!$customer)
    {
        header("Location: ../../Controller/logout.php");
        exit();
    }

$Name = $customer["name"];
$Gender = $customer["gender"];
$Email = $customer["email"];
$Phone = $customer["phone"];
$Address = $customer["address"];
$UserName = $customer["username"];
$Password = "";

$NameError = $PhoneError = $EmailError = $UserNameError = $PasswordError = "";
$GenderError = $AddressError = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Name = trim($_POST["customerName"] ?? "");
        $Gender = $_POST["gender"] ?? "";
        $Email = trim($_POST["email"] ?? "");
        $Phone = trim($_POST["phone"] ?? "");
        $Address = trim($_POST["address"] ?? "");
        $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";

        $NameError = validateName($Name);
        $GenderError = validateGender($Gender);
        $EmailError = validateEmail($Email);
        $PhoneError = validatePhone($Phone);
        $AddressError = validateAddress($Address);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);

        if($NameError == "" && $GenderError == "" && $EmailError == "" && $PhoneError == ""
            && $AddressError == "" && $UserNameError == "" && $PasswordError == "")
            {
                if($db->userTaken($UserName, $Email, $userId))
                    {
                        $UserNameError = "Username or Email already exists";
                    }
                else if($db->updateCustomer($userId, $Name, $Phone, $Email, $UserName, $Gender, $Address, $Password))
                    {
                        $_SESSION["username"] = $UserName;
                        header("Location: myprofile.php");
                        exit();
                    }
                else
                    {
                        $UserNameError = "Update failed, please try again";
                    }
            }
    }
?>