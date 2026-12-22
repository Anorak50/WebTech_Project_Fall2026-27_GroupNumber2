<?php
require_once __DIR__ . "/../Model/db.php"; 
function validateName($addUserName)
{
    if($addUserName == "")
        {
            return "Name Required";
        }   
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $addUserName))
        {
            return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        }
    return "";
}

function validatePhone($addUserPhone)
{
    if($addUserPhone == "")
        {
            return "Phone Number Required";
        }
    if(!preg_match("/^01[3-9][0-9]{8}$/",$addUserPhone))
        {
            return "Enter a valid 11 digit Bangladeshi number (e.g. 01712345678 or +8801712345678)";
        }
    return "";
}

function validateEmail($addUserEmail)
{
    if($addUserEmail == "")
        {
            return "Email Is Required";
        }
    if(!filter_var($addUserEmail, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a Valid Email Address";
        }
    return "";
}

function validatePassword($addUserPassword)
{
    if($addUserPassword == "")
        {
            return "Password Is Required";
        }
    if(strlen($addUserPassword) < 8)
        {
            return "Password Must be at least 8 characters";
        }
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char (Strong@S123)
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$addUserPassword))
        {
            return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        }
    return "";
}


function validateAge($addUserAge)
{
    if ($addUserAge === "") {
        return "Age Is Required";
    }
    if (!ctype_digit($addUserAge) || (int)$addUserAge < 18 || (int)$addUserAge > 100) {
        return "Age must be between 18 and 100";
    }
    return "";
}

function validateGender($addUserGender)
{
    if (!in_array($addUserGender, ["Male", "Female", "Other"], true)) {
        return "Gender Is Required";
    }
    return "";
}

function validateRole($addUserRole)
{
    if (!in_array($addUserRole, ["admin", "manager", "driver", "customer"], true)) {
        return "Role Is Required";
    }
    return "";
}
function validateStatus($addUserStatus)
{
    if (!in_array($addUserStatus, ["active", "inactive"], true)) {
        return "Status Is Required";
    }
    return "";
}


$addUserName = $addUserEmail = $addUserPhone = $addUserAge = $addUserGender = $addUserRole = $addUserPassword = $addUserStatus = "";
$addUserNameError = $addUserEmailError = $addUserPhoneError = $addUserAgeError = $addUserGenderError = $addUserRoleError = $addUserPasswordError = $addUserStatusError = "";
$Message = "";
$MessageColor = "red";


if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["AddUser"]))
    {
        $addUserName = trim($_POST["Name"] ?? "");
        $addUserPhone = trim($_POST["Phone"] ?? "");
        $addUserEmail = trim($_POST["Email"] ?? "");
        $addUserAge = trim($_POST["Age"] ?? "");
        $addUserGender = trim($_POST["Gender"] ?? "");
        $addUserRole = trim($_POST["Role"] ?? "");
        
        $addUserPassword = $_POST["password"] ?? "";
        $addUserStatus = trim($_POST["UserStatus"] ?? "");
        

        $addUserNameError = validateName($addUserName);
        $addUserPhoneError = validatePhone($addUserPhone);
        $addUserEmailError = validateEmail($addUserEmail);
        $addUserAgeError = validateAge($addUserAge);
        $addUserGenderError = validateGender($addUserGender);
        $addUserRoleError = validateRole($addUserRole);
        $addUserPasswordError = validatePassword($addUserPassword);
        $addUserStatusError = validateStatus($addUserStatus);

        if ($addUserNameError == "" && $addUserPhoneError == "" && $addUserEmailError == "" && $addUserAgeError == "" && $addUserGenderError == "" && $addUserRoleError == "" && $addUserPasswordError == "" && $addUserStatusError == "")
        {
            $db = new Database();

            if ($db->userExist($addUserEmail)) 
            {
                $addUserEmailError = "Email is already registered";
                $Message = "Please fix the errors above";
            } 
            else if($db->addAdminUser($addUserName, $addUserEmail, $addUserPhone, $addUserAge, $addUserGender, $addUserRole, $addUserPassword, $addUserStatus))
            { 
                $Message = "User registered successfully!";
                $MessageColor = "green";
                $addUserName = $addUserEmail = $addUserPhone = $addUserAge = $addUserGender = $addUserRole = $addUserPassword = "";
                $addUserStatus = "";
            }
            else
            {
                $Message = "User addition failed. Please try again.";
            }
        }
        else
        {
            $Message = "Please fix the errors above";
        }
    }

    //ajax
    if(isset($_POST["checkUser"]))
    {
       $chkEmail = trim($_POST["addUserEmail"] ?? "");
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

