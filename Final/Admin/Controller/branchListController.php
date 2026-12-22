<?php
require_once __DIR__ . "/../Model/db.php";

$db = new Database();
$branchList = $db->getAllBranches();


?>