<?php

function validateName($Name)
{
    if($Name == "")
    {
        return "Please Enter your name";
    }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .'-]{2,49}$/", $Name))
    {
        return "Name must start with a letter and be 3-50 characters";
    }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
    {
        return "Please enter your phone";
    }
    if(!preg_match("/^(?:\+?88)?01[3-9]\d{8}$/", $Phone))
    {
        return "Enter a valid Bangladeshi number (e.g. 01712345678)";
    }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
    {
        return "Please enter your email";
    }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Email format is not valid";
    }
    return "";
}

function validateAge($Age)
{
    if($Age == "")
    {
        return "Please enter your age";
    }
    if(!filter_var($Age, FILTER_VALIDATE_INT))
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
        return "Please select a license type";
    }
    return "";
}

function validatePass($Pass)
{
    if($Pass == "")
    {
        return "Please enter your password";
    }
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
    if($ConfirmPass == "")
    {
        return "Please confirm your password";
    }
    if($Pass !== $ConfirmPass)
    {
        return "Passwords do not match";
    }
    return "";
}

function validateLeaveType($LeaveType)
{
    if($LeaveType=="")
    {
        return "Please select a leave type";
    }
    return "";
}

function validateLeaveDate($LeaveDate)
{
    if($LeaveDate == "")
    {
        return "Please select a leave date";
    }

    if(strtotime($LeaveDate) < strtotime(date('Y-m-d')))
    {
        return "Leave date cannot be in the past";
    }

    return "";
}

function validateDuration($Duration)
{
    if($Duration=="")
    {
        return "Please select duration of leave";
    }
    return "";
}

function validateReason($Reason)
{
    if($Reason=="")
    {
        return "Please write your reason for leave";
    }
    return "";
}


$Name = $Phone = $Email = $Age = $Gender = $LicenseType=$Pass=$ConfirmPass=$LeaveType=$LeaveDate=$Duration=$Reason="";
$NameError = $PhoneError = $EmailError = $AgeError = $GenderError = $LicenseTypeError = $PassError = $ConfirmPassError 
= $LeaveTypeError = $LeaveDateError = $DurationError = $ReasonError = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    if(isset($_POST["profileSubmit"]))
    {
        $Name = trim($_POST["DrvName"] ?? "");
        $Phone = trim($_POST["DrvPhone"] ?? "");
        $Email = trim($_POST["DrvEmail"] ?? "");
        $Age = trim($_POST["DrvAge"] ?? "");
        $Gender = $_POST["DrvGender"] ?? "";
        $LicenseType = $_POST["DrvLicenseType"] ?? "";

        $NameError = validateName($Name);
        $PhoneError = validatePhone($Phone);
        $EmailError = validateEmail($Email);
        $AgeError = validateAge($Age);
        $GenderError = validateGender($Gender);
        $LicenseTypeError = validateLicenseType($LicenseType);
    }
    if(isset($_POST["passSubmit"]))
    {
        $Pass = $_POST["DrvPassword"] ?? "";
        $ConfirmPass = $_POST["DrvConfirm"] ?? "";

        $PassError = validatePass($Pass);
        $ConfirmPassError = validateConfirmPass($Pass,$ConfirmPass);
    }
    if(isset($_POST["leaveSubmit"]))
    {
        $LeaveType=$_POST["LeaveType"]??"";
        $LeaveDate=$_POST["LeaveDate"]??"";
        $Duration=$_POST["duration"]??"";
        $Reason=trim($_POST["LeaveReason"] ?? "");

        $LeaveTypeError=validateLeaveType($LeaveType);
        $LeaveDateError=validateLeaveDate($LeaveDate);
        $DurationError=validateDuration($Duration);
        $ReasonError=validateReason($Reason);
    }

   
}



?>