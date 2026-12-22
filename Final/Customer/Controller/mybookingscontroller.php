<?php
include "../../Model/db.php";

$db = new Database();
$bookings = $db->getBookings($_SESSION["user_id"]);
?>