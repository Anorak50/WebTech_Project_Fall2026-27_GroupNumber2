<?php
require_once __DIR__ . "/../Model/db.php";

$db = new Database();
$customer = $db->getCustomer($_SESSION["user_id"] ?? 0);

if(!$customer)
    {
        header("Location: ../../Controller/logout.php");
        exit();
    }
?>