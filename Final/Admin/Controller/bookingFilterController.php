<?php
require_once __DIR__ . "/../Model/db.php";

$bookingStatus = "";
$bookingFrom = "";
$bookingTo = "";
$bookingError = "";


$db = new Database();
$bookingList = $db->getFilteredBookings("", "", "");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["ApplyFilter"]))
{
    $bookingStatus = trim($_POST["BookingStatus"] ?? "");
    $bookingFrom = $_POST["BookingFrom"] ?? "";
    $bookingTo = $_POST["BookingTo"] ?? "";
    if ($bookingFrom != "" && $bookingTo != "" && $bookingFrom > $bookingTo)
    {
        $bookingError = "From Date cannot be later than To Date.";
    }
    else
    {
        $bookingList = $db->getFilteredBookings($bookingStatus, $bookingFrom, $bookingTo);
    }
}
?>