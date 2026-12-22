<?php
require_once __DIR__ . "/../Model/db.php";

function validateName($Name)
{
    // if($Name == "")
    //     {
    //         return "Please Enter your name";
    //     }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .'-]{2,49}$/", $Name))
        {
            return "Name must start with a letter and be 3-50 characters";
        }
    return "";
}

function validatePhone($Phone)
{
    // if($Phone == "")
    //     {
    //         return "Please enter your phone";
    //     }
    if(!preg_match("/^01[3-9]\d{8}$/", $Phone))
        {
            return "Please enter a valid Bangladeshi number (e.g. 01712345678)";
        }
    return "";
}

function validateEmail($Email)
{
    // if($Email == "")
    //     {
    //         return "Please enter your email";
    //     }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Email format is not valid";
        }
    return "";
}

function validateAge($Age)
{
    // if($Age == "")
    //     {
    //         return "Please enter your age";
    //     }
    if(!is_numeric($Age))
        {
            return "Age must be a number";
        }
    if($Age > 60 || $Age < 18)
        {
            return "Age must be between 18 and 60";
        }
    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
        {
            return "Please select your gender";
        }
    return "";
}

function validateLicenseType($LicenseType)
{
    if($LicenseType == "none" || $LicenseType == "")
        {
            return "Select a license type";
        }
    return "";
}

function validateLicenseNumber($LicenseNumber)
{
    // if($LicenseNumber == "")
    //     {
    //         return "Please enter your license number";
    //     }
    if(!preg_match("/^[A-Z0-9]{8,15}$/", $LicenseNumber))
        {
            return "License number must be 8-15 capital letters and numbers";
        }
    return "";
}

function validateExperience($Experience)
{
    // if($Experience == "")
    //     {
    //         return "Please enter your experience";
    //     }
    if(!is_numeric($Experience))
        {
            return "Experience must be a number";
        }
    if($Experience > 40 || $Experience < 0)
        {
            return "Experience must be between 0 and 40 years";
        }
    return "";
}

function validatePreferredCity($PreferredCity)
{
    if($PreferredCity == "none" || $PreferredCity == "")
        {
            return "Please select your preferred city";
        }
    return "";
}

function validateUserName($Username)
{
    // if($Username == "")
    //     {
    //         return "Please enter your username";
    //     }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $Username))
        {
            return "Username must be 4-20 characters (letters, numbers, underscore)";
        }
    return "";
}

function validatePass($Pass)
{
    // if($Pass == "")
    //     {
    //         return "Please enter your password";
    //     }
    if(strlen($Pass) < 8)
        {
            return "Password must be at least 8 characters";
        }
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Pass))
        {
            return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        }
    return "";
}

function validateConfirmPass($Pass, $ConfirmPass)
{
    // if($ConfirmPass == "")
    //     {
    //         return "Please confirm your password";
    //     }
    if($Pass !== $ConfirmPass)
        {
            return "Passwords do not match";
        }
    return "";
}

function validateTerms($Terms)
{
    if($Terms == "")
        {
            return "You must agree to the driver rules and rental terms";
        }
    return "";
}



$Name = $Phone = $Email = $Age = $Gender = $LicenseType = $LicenseNumber = $Experience = $PreferredCity = $Username = $Pass =$ConfirmPass = $Terms="";
$NameError = $PhoneError = $EmailError = $AgeError = $GenderError = $LicenseTypeError = $LicenseNumberError = $ExperienceError = $PreferredCityError = $UsernameError = $PassError = $ConfirmPassError = $TermsError = "";
$Message="";

if(isset($_POST["checkUser"]))
{
    $Username = trim($_POST["username"] ?? "");
    $UsernameError = validateUserName($Username);
    if($UsernameError=="")
    {
        $db = new Database();
        if($db->driverExists($Username, ""))
        {
            $UsernameError ="UserName Exist";
        }
    }
        echo $UsernameError =="" ? "<span class= 'success'> User Name Available  </span>" :$UsernameError;
        exit();
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Name = trim($_POST["DrvName"] ?? "");
        $Phone = trim($_POST["DrvPhone"] ?? "");
        $Email = trim($_POST["DrvEmail"] ?? "");
        $Age = trim($_POST["DrvAge"] ?? "");
        $Gender = $_POST["drvGender"] ?? "";
        $LicenseType = $_POST["DrvLicenseType"] ?? "";
        $LicenseNumber = trim($_POST["DrvLicenseNo"] ?? "");
        $Experience = trim($_POST["DrvExperience"] ?? "");
        $PreferredCity = $_POST["DrvCity"] ?? "";
        $Username = trim($_POST["DrvUsername"] ?? "");
        $Pass = $_POST["DrvPassword"] ?? "";
        $ConfirmPass = $_POST["DrvConfirm"] ?? "";
        $Terms= $_POST["DrvTerms"]??"";

        $NameError = validateName($Name);
        $PhoneError = validatePhone($Phone);
        $EmailError = validateEmail($Email);
        $AgeError = validateAge($Age);
        $GenderError = validateGender($Gender);
        $LicenseTypeError = validateLicenseType($LicenseType);
        $LicenseNumberError = validateLicenseNumber($LicenseNumber);
        $ExperienceError = validateExperience($Experience);
        $PreferredCityError = validatePreferredCity($PreferredCity);
        $UsernameError = validateUserName($Username);
        $PassError = validatePass($Pass);
        $ConfirmPassError = validateConfirmPass($Pass, $ConfirmPass);
        $TermsError=validateTerms($Terms);

        if($NameError == "" && $PhoneError == "" && $EmailError == "" && $AgeError == "" && $GenderError == "" && 
        $LicenseTypeError == "" && $LicenseNumberError == "" && $ExperienceError == "" && $PreferredCityError == "" && 
        $UsernameError == "" && $PassError == "" && $ConfirmPassError=="" && $TermsError=="")
            {
                $db = new Database();
                if($db->driverExists($Username, $Email) || $db->licenseExists($LicenseNumber))
                {
                    $Message = "Username, email or license number already exists";
                }
                else if($db->createDriver($Name, $Email, $Phone, $Age, $Gender, $LicenseType, $LicenseNumber, $Experience, 
                $PreferredCity, $Username, $Pass))
                {
                    header("Location: driverlogin.php");
                    exit();
                    $Message="Registration successful";
                }
                else
                {
                    $UsernameError = "Registration Failed, try again";
                }
            }
    }
?>