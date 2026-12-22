<?php
require_once __DIR__ . "/../Model/db.php"; 

$db = new Database();
$editUserData = null;
$editUserError = $searchEmail = $editUserNameError = $editUserEmailError = $editUserPhoneError = $editUserAgeError = $editUserGenderError = $editUserRoleError = $editUserStatusError = $editUserPasswordError = "";
$editUserID = 0;


if (isset($_POST["FindUser"]))
{
    $searchEmail = trim($_POST["SearchEmail"] ?? "");
    if ($searchEmail == "")
    {
        $editUserError = "Please enter an email.";
    }
    else if (!filter_var($searchEmail, FILTER_VALIDATE_EMAIL))
    {
        $editUserError = "Invalid email address.";
    }
    else
    {
        $editUserData = $db->getUserByEmail($searchEmail);
        if ($editUserData)
        {
            $editUserID = $editUserData["user_id"];
            $editUserName = $editUserData["name"];
            $editUserEmail = $editUserData["email"];
            $editUserPhone = $editUserData["phone"];
            $editUserAge = $editUserData["age"];
            $editUserRole = strtolower($editUserData["role"]);
            $editUserStatus = strtolower($editUserData["status"]);
        }
        else
        {
            $editUserError = "No user found with this email.";
        }
    }


}
else if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["UpdateUser"]))
    {
        $editUserID = (int)($_POST["EditUserID"] ?? 0);
        $existingUser = $db->getUserById($editUserID);
        if ($existingUser)
        {
            $editUserGender = $existingUser["gender"];
        }
        $editUserName = trim($_POST["EditName"] ?? "");
        $editUserEmail = trim($_POST["EditEmail"] ?? "");
        $editUserPhone = trim($_POST["EditPhone"] ?? "");
        $editUserAge = $_POST["EditAge"] ?? "";
        // $editUserGender = "";
        $editUserRole = strtolower(trim($_POST["Role"] ?? ""));
        $editUserStatus = strtolower(trim($_POST["UserStatus"] ?? ""));
        $editUserPassword = $_POST["EditPassword"] ?? "";
        

        if($editUserID <=0)
        {
            $editUserError = "Invalid user ID.";
        }
        else if($editUserName == "" || $editUserEmail == "" || $editUserPhone == "" || $editUserAge == "" || $editUserRole == "" || $editUserStatus == "")
        {  
            $editUserError = "Please fill in all required fields.";
        }
        else if (!filter_var($editUserEmail, FILTER_VALIDATE_EMAIL))
        {
            $editUserError = "Invalid email address.";
        }
        else if(!is_numeric($editUserAge) || $editUserAge < 1)
        {
            $editUserError = "Please enter a valid age.";
        }
        else if(!in_array($editUserStatus, ["active", "inactive"]))
        {
            $editUserError = "Invalid status selected.";
        }
        else if (!in_array($editUserRole, ["admin", "manager", "driver", "customer"]))
        {
             $editUserError = "Invalid role selected.";
        }
        else
        {
            $result = $db->editAdminUser(
                $editUserID,
                $editUserName,
                $editUserEmail,
                $editUserPhone,
                (int)$editUserAge,
                $editUserGender,
                $editUserRole,
                $editUserStatus,
                $editUserPassword
            );
            if($result)
            {
                header("Location: admin.php");
                exit();
            }
        }
        // Keep submitted information if validation fails
        $editUserData = [
        "user_id" => $editUserID,
        "name" => $editUserName,
        "email" => $editUserEmail,
        "phone" => $editUserPhone,
        "age" => $editUserAge,
        "gender" => $editUserGender,
        "role" => $editUserRole,
        "status" => $editUserStatus];

    }
    //$Password = $ConfirmPassword = "";
?> 

