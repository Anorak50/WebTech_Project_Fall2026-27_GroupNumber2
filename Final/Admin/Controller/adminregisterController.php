<?php
require_once __DIR__ . "/../Model/db.php"; 

function validateName($Name)
{
    if($Name == "")
        {
            return "Name Required";
        }   
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
        {
            return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
        {
            return "Phone Number Required";
        }
    if(!preg_match("/^01[3-9][0-9]{8}$/",$Phone))
        {
            return "Enter a valid 11 digit Bangladeshi number (e.g. 01712345678 or +8801712345678)";
        }
    return "";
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
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char (Strong@S123)
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
        {
            return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        }
    return "";
}


function validateAge($Age)
{
    if ($Age === "") {
        return "Age Is Required";
    }
    if (!ctype_digit($Age) || (int)$Age < 18 || (int)$Age > 100) {
        return "Age must be between 18 and 100";
    }
    return "";
}

function validateGender($Gender)
{
    if (!in_array($Gender, ["Male", "Female", "Other"], true)) {
        return "Gender Is Required";
    }
    return "";
}

function validateDepartment($Department)
{
    if (!in_array($Department, ["Operations", "Finance", "Support"], true)) {
        return "Department Is Required";
    }
    return "";
}

function validateConfirmPassword($Password, $ConfirmPassword)
{
    if ($ConfirmPassword === "") {
        return "Confirm Password Is Required";
    }
    if ($Password !== $ConfirmPassword) {
        return "Passwords do not match";
    }
    return "";
}
//extra edits
function validateTerms($Terms)
{
    if(!$Terms)
    {
        return "Please confirm this person may manage the system";
    }
    return "";
}


$Name = $Email = $Phone = $Age = $Gender = $Department = $Password = $ConfirmPassword = "";
$NameError = $EmailError = $PhoneError = $AgeError = $GenderError = $DepartmentError = $PasswordError = $ConfirmPasswordError = "";
$Terms = false;
$TermsError = "";
$Message = "";
$MessageColor = "red";


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Name = trim($_POST["Name"] ?? "");
        $Phone = trim($_POST["Phone"] ?? "");
        $Email = trim($_POST["Email"] ?? "");
        $Age = trim($_POST["Age"] ?? "");
        $Gender = trim($_POST["Gender"] ?? "");
        $Department = trim($_POST["Department"] ?? "");
        $Password = $_POST["password"] ?? "";
        $ConfirmPassword = $_POST["confirm_password"] ?? "";
        $Terms = isset($_POST["terms"]);
        

        $NameError = validateName($Name);
        $PhoneError = validatePhone($Phone);
        $EmailError = validateEmail($Email);
        $AgeError = validateAge($Age);
        $GenderError = validateGender($Gender);
        $DepartmentError = validateDepartment($Department);
        $PasswordError = validatePassword($Password);
        $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);
        $TermsError = validateTerms($Terms);

        if ($NameError == "" && $PhoneError == "" && $EmailError == "" && $AgeError == "" && $GenderError == "" && $DepartmentError == "" && $PasswordError == "" && $ConfirmPasswordError == "" && $TermsError == "")
        {
            $db = new Database();

            if ($db->userExist($Email)) 
            {
                $EmailError = "Email is already registered";
                $Message = "Please fix the errors above";
            } 
            else if($db->createAdmin($Name, $Email, $Phone, (int)$Age, $Gender, $Department, $Password))
            { 
                $Message = "Admin registered successfully! Kindly login to continue.";
                $MessageColor = "green";
                $Name = $Email = $Phone = $Age = $Gender = $Department = "";
                $Terms = false;
            }
            else
            {
                $Message = "Registration failed. Please try again.";
            }
        }
        else
        {
            $Message = "Please fix the errors above";
        }
    }

    //ajax check for existing email
    if(isset($_POST["checkUser"]))
    {
       $chkEmail = trim($_POST["AdmEmail"] ?? "");
       $EmailError = validateEmail($chkEmail);
       if($EmailError=="")
        {
            $db = new Database();
            if($db->userExist($chkEmail))
                {
                    $EmailError ="Email is already registered";
                }
        }
        echo $EmailError =="" ? "<span class= 'success'> Email Available  </span>" :$EmailError;
        exit(); 

    }
    //$Password = $ConfirmPassword = "";
?> 