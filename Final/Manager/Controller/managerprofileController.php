<?php
require_once __DIR__ . "/../Model/managerdb.php";
require_once __DIR__ . "/managervalidation.php";

requireManagerSession();

$db = new Database();
$userId = (int)$_SESSION["user_id"];
$branches = $db->getAllBranches();
$profile = $db->getManagerProfile($userId);

$managerName = $_SESSION["name"] ?? "Manager";
$profileName = $profile["name"] ?? "";
$profileEmail = $profile["email"] ?? "";
$profilePhone = $profile["phone"] ?? "";
$profileAge = $profile["age"] !== null ? (string)$profile["age"] : "";
$profileExperience = $profile["experience_years"] !== null ? (string)$profile["experience_years"] : "0";
$profileGender = $profile["gender"] ?? "";
$profileBranch = $profile["branch_id"] !== null ? (string)$profile["branch_id"] : "";
$profileRole = $profile["role"] ?? "manager";
$profileStatus = $profile["status"] ?? "active";

$profileNameError = "";
$profileEmailError = "";
$profilePhoneError = "";
$profileAgeError = "";
$profileExperienceError = "";
$profileGenderError = "";
$profileBranchError = "";
$profilePasswordError = "";
$profileConfirmError = "";

$topMessage = "";
$topMessageIsError = false;

if (!$profile) {
    $topMessage = "Manager account could not be found.";
    $topMessageIsError = true;
} elseif (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $profileName = trim($_POST["ProfileName"] ?? "");
    $profileEmail = trim($_POST["ProfileEmail"] ?? "");
    $profilePhone = trim($_POST["ProfilePhone"] ?? "");
    $profileAge = trim($_POST["ProfileAge"] ?? "");
    $profileExperience = trim($_POST["ProfileExperience"] ?? "");
    $profileGender = trim($_POST["ProfileGender"] ?? "");
    $profileBranch = trim($_POST["ProfileBranch"] ?? "");
    $newPassword = $_POST["ProfilePassword"] ?? "";
    $confirmPassword = $_POST["ProfileConfirm"] ?? "";

    $profileNameError = validateManagerName($profileName);
    $profileEmailError = validateManagerEmail($profileEmail);
    $profilePhoneError = validateManagerPhone($profilePhone);

    $ageExp = validateAgeAndExperience($profileAge, $profileExperience);
    $profileAgeError = $ageExp["ageError"];
    $profileExperienceError = $ageExp["expError"];

    $profileGenderError = validateAllowlist(
        $profileGender,
        ["Male", "Female", "Other"],
        "Please select a gender.",
        "Invalid gender selection."
    );

    $branchId = filter_var($profileBranch, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($profileBranch === "") {
        $profileBranchError = "Please select a branch.";
    } elseif ($branchId === false || !$db->branchExists((int)$branchId)) {
        $profileBranchError = "Selected branch does not exist.";
    }

    $profilePasswordError = validateStrongPassword($newPassword, false);
    $profileConfirmError = validatePasswordConfirm($newPassword, $confirmPassword, false);

    $hasErrors = (
        $profileNameError !== "" ||
        $profileEmailError !== "" ||
        $profilePhoneError !== "" ||
        $profileAgeError !== "" ||
        $profileExperienceError !== "" ||
        $profileGenderError !== "" ||
        $profileBranchError !== "" ||
        $profilePasswordError !== "" ||
        $profileConfirmError !== ""
    );

    if (!$hasErrors) {
        if ($db->emailExists($profileEmail, $userId)) {
            $profileEmailError = "This email address is already used by another account.";
            $topMessage = "Please fix the validation errors below.";
            $topMessageIsError = true;
        } else {
            $updated = $db->updateManagerProfile(
                $userId,
                $profileName,
                $profileEmail,
                $profilePhone,
                $ageExp["age"],
                $profileGender,
                (int)$branchId,
                $ageExp["experience"],
                $newPassword !== "" ? $newPassword : null
            );

            if ($updated) {
                $_SESSION["name"] = $profileName;
                $_SESSION["email"] = $profileEmail;
                $_SESSION["branch_id"] = (int)$branchId;
                $managerName = $profileName;
                $topMessage = "Profile updated successfully.";
                $topMessageIsError = false;
            } else {
                $topMessage = "Failed to update profile.";
                $topMessageIsError = true;
            }
        }
    } else {
        $topMessage = "Please fix the validation errors below.";
        $topMessageIsError = true;
    }
}
?>
