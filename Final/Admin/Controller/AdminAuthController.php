<?php
session_start();

if(($_SESSION["logged_in"] ?? false) !== true || ($_SESSION["role"] ?? "") !== "admin")
{
    header("Location: adminlogin.php");
    exit();
}

$AdminName = $_SESSION["name"] ?? "Admin";
?>