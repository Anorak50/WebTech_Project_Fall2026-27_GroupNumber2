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
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char (Strong@S123)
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

function validateConfirmPassword($Password, $ConfirmPassword)
{
    if($ConfirmPassword == "")
        {
            return "Please Confirm Your Password";
        }
    if($Password !== $ConfirmPassword)
        {
            return "Passwords Do Not Match";
        }
    return "";
}

$Name = $Password = $Email = $UserName = $Phone = $Gender = $Address = "";
$NameError = $PhoneError = $EmailError = $UserNameError = $PasswordError = "";
$GenderError = $AddressError = $ConfirmPasswordError = "";
if(isset($_POST["checkUser"]))
    {
       $UserName = trim($_POST["username"] ?? "");
       $UserNameError = validateUserName($UserName);
       if($UserNameError=="")
        {
             $db = new Database();
            if($db->userExist($UserName, ""))
                {
                    $UserNameError ="UserName Exist";
                }
        }
        echo $UserNameError =="" ? "<span class= 'success'> User Name Available  </span>" :$UserNameError;
        exit(); 

    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Name = trim($_POST["customerName"] ?? "");
        $Phone = trim($_POST["phone"] ?? "");
        $Email = trim($_POST["email"] ?? "");
        $Gender = $_POST["gender"] ?? "";
        $Address = trim($_POST["address"] ?? "");
        $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";

        $ConfirmPassword = $_POST["confirmPassword"] ?? "";

        $NameError = validateName($Name);
        $PhoneError = validatePhone($Phone);
        $EmailError = validateEmail($Email);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);
        $GenderError = validateGender($Gender);
        $AddressError = validateAddress($Address);
        $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);

        if($NameError == "" && $PhoneError == "" && $EmailError == "" && $UserNameError == "" && $PasswordError == ""
            && $GenderError == "" && $AddressError == "" && $ConfirmPasswordError == "")
            {
                $db = new Database();
                if($db->userExist($UserName, $Email))
                    {
                        $UserNameError = "Username or Email already exists";
                    }
                else if($db->createuser($Name, $Phone, $Email, $UserName, $Gender, $Address, $Password))
                    {
                        header("Location: customerlogin.php");
                        exit();
                    }
                else
                    {
                        $UserNameError = "Registration failed, please try again";
                    }
            }
    }
?>
