<?php
require_once __DIR__ . "/../Model/db.php";


$db = new Database();
$userList = $db->getAllUsers();

?>