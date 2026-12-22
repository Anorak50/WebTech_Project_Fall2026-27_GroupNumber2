<?php
require_once __DIR__ . "/../Model/managerdb.php";
require_once __DIR__ . "/managervalidation.php";

startManagerSession();

if (!empty($_SESSION["logged_in"]) && ($_SESSION["role"] ?? "") === "manager") {
    header("Location: manager.php");
    exit();
}

$mgrLoginEmail = "";
$mgrLoginEmailError = "";
$mgrLoginPasswordError = "";
$message = "";
$messageIsError = false;
$remember = false;

if (isset($_GET["registered"]) && $_GET["registered"] === "1") {
    $message = "Registration successful. Please log in with your manager account.";
    $messageIsError = false;
}

if (isset($_COOKIE["remember_manager_email"])) {
    $mgrLoginEmail = $_COOKIE["remember_manager_email"];
    $remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $mgrLoginEmail = trim($_POST["MgrLoginEmail"] ?? "");
    $mgrLoginPassword = $_POST["MgrLoginPassword"] ?? "";
    $remember = isset($_POST["remember"]);

    $mgrLoginEmailError = validateManagerEmail($mgrLoginEmail);
    $mgrLoginPasswordError = validateStrongPassword($mgrLoginPassword, true);

    if ($mgrLoginEmailError === "" && $mgrLoginPasswordError === "") {
        $db = new Database();
        $result = $db->loginManager($mgrLoginEmail, $mgrLoginPassword);

        if ($result["ok"]) {
            $user = $result["user"];
            session_regenerate_id(true);
            $_SESSION["logged_in"] = true;
            $_SESSION["user_id"] = (int)$user["user_id"];
            $_SESSION["name"] = $user["name"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["role"] = $user["role"];
            $_SESSION["branch_id"] = $user["branch_id"] !== null ? (int)$user["branch_id"] : null;

            if ($remember) {
                setcookie("remember_manager_email", $mgrLoginEmail, time() + (86400 * 7), "/");
            } else {
                setcookie("remember_manager_email", "", time() - 3600, "/");
            }

            header("Location: manager.php");
            exit();
        } else {
            $message = $result["error"];
            $messageIsError = true;
        }
    } else {
        $message = "Please fix the validation errors above.";
        $messageIsError = true;
    }
}
?>
