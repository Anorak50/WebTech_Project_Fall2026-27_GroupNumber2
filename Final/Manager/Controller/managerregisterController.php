<?php
require_once __DIR__ . "/../Model/managerdb.php";
require_once __DIR__ . "/managervalidation.php";

startManagerSession();

if (!empty($_SESSION["logged_in"]) && ($_SESSION["role"] ?? "") === "manager") {
    header("Location: manager.php");
    exit();
}

$db = new Database();

// AJAX endpoint: live email availability check
if (isset($_POST["checkEmail"])) {
    $email = trim($_POST["email"] ?? "");
    $err = validateManagerEmail($email);
    if ($err !== "") {
        echo '<span class="bad">' . htmlspecialchars($err) . '</span>';
        exit();
    }
    if ($db->emailExists($email)) {
        echo '<span class="bad">This email is already registered.</span>';
        exit();
    }
    echo '<span class="ok">Email is available.</span>';
    exit();
}

$branches = $db->getAllBranches();

$mgrName = "";
$mgrEmail = "";
$mgrPhone = "";
$mgrAge = "";
$mgrExperience = "";
$mgrGender = "";
$mgrBranch = "";
$mgrTerms = false;

$mgrNameError = "";
$mgrEmailError = "";
$mgrPhoneError = "";
$mgrAgeError = "";
$mgrExperienceError = "";
$mgrGenderError = "";
$mgrBranchError = "";
$mgrPasswordError = "";
$mgrConfirmError = "";
$mgrTermsError = "";
$message = "";
$messageIsError = false;

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $mgrName = trim($_POST["MgrName"] ?? "");
    $mgrEmail = trim($_POST["MgrEmail"] ?? "");
    $mgrPhone = trim($_POST["MgrPhone"] ?? "");
    $mgrAge = trim($_POST["MgrAge"] ?? "");
    $mgrExperience = trim($_POST["MgrExperience"] ?? "");
    $mgrGender = trim($_POST["MgrGender"] ?? "");
    $mgrBranch = trim($_POST["MgrBranch"] ?? "");
    $password = $_POST["MgrPassword"] ?? "";
    $confirm = $_POST["MgrConfirm"] ?? "";
    $mgrTerms = isset($_POST["MgrTerms"]);

    $mgrNameError = validateManagerName($mgrName);
    $mgrEmailError = validateManagerEmail($mgrEmail);
    $mgrPhoneError = validateManagerPhone($mgrPhone);

    $ageExp = validateAgeAndExperience($mgrAge, $mgrExperience);
    $mgrAgeError = $ageExp["ageError"];
    $mgrExperienceError = $ageExp["expError"];

    $mgrGenderError = validateAllowlist(
        $mgrGender,
        ["Male", "Female", "Other"],
        "Please select a gender.",
        "Invalid gender selection."
    );

    $branchId = filter_var($mgrBranch, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    if ($mgrBranch === "") {
        $mgrBranchError = "Please select a branch.";
    } elseif ($branchId === false || !$db->branchExists((int)$branchId)) {
        $mgrBranchError = "Selected branch does not exist.";
    }

    $mgrPasswordError = validateStrongPassword($password, true);
    $mgrConfirmError = validatePasswordConfirm($password, $confirm, true);

    if (!$mgrTerms) {
        $mgrTermsError = "You must agree to the manager code of conduct and company policy.";
    }

    $hasErrors = (
        $mgrNameError !== "" ||
        $mgrEmailError !== "" ||
        $mgrPhoneError !== "" ||
        $mgrAgeError !== "" ||
        $mgrExperienceError !== "" ||
        $mgrGenderError !== "" ||
        $mgrBranchError !== "" ||
        $mgrPasswordError !== "" ||
        $mgrConfirmError !== "" ||
        $mgrTermsError !== ""
    );

    if (!$hasErrors) {
        if ($db->emailExists($mgrEmail)) {
            $mgrEmailError = "This email is already registered.";
            $message = "Please use a different email address.";
            $messageIsError = true;
        } else {
            $created = $db->createManager(
                $mgrName,
                $mgrEmail,
                $mgrPhone,
                $ageExp["age"],
                $mgrGender,
                (int)$branchId,
                $ageExp["experience"],
                $password
            );
            if ($created) {
                header("Location: managerlogin.php?registered=1");
                exit();
            }
            $message = "Registration failed. Please try again.";
            $messageIsError = true;
        }
    } else {
        $message = "Please fix the validation errors above.";
        $messageIsError = true;
    }
}
?>
