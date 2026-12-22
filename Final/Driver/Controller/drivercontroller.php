
<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(!isset($_SESSION["logged_in"]) || ($_SESSION["role"] ?? "") != "driver")
{
    header("Location: driverlogin.php");
    exit();
}

if(isset($_GET["logout"]))
{
    session_destroy();
    header("Location: driverlogin.php");
    exit();
}

function validateTrip($BookingId)
{
    if($BookingId == "")
    {
        return "Please select a trip first";
    }
    return "";
}

$DriverId = $_SESSION["user_id"];
$Name = $_SESSION["name"] ?? "";
$Message = "";
$TripError = "";

$db = new Database();

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $BookingId = $_POST["booking_id"] ?? "";
    $Action = $_POST["action"] ?? "";

    $TripError = validateTrip($BookingId);

    if($TripError == "")
    {
        if($Action == "start")
        {
            if($db->startTrip($BookingId, $DriverId))
            {
                $Message = "Trip started";
            }
            else
            {
                $Message = "Only an approved trip can be started";
            }
        }

        else if($Action == "complete")
        {
            if($db->completeTrip($BookingId, $DriverId))
            {
                $Message = "Trip completed";
            }
            else
            {
                $Message = "Only a started trip can be completed";
            }
        }

        else if($Action == "decline")
        {
            if($db->declineTrip($BookingId, $DriverId))
            {
                $Message = "Trip declined";
            }
            else
            {
                $Message = "Only an approved trip can be declined";
            }
        }
    }
}

$Trips = $db->getTrips($DriverId);
$Total = count($Trips);
$Active = 0;
$Completed = 0;

foreach($Trips as $Trip)
{
    if($Trip["status"] == "Approved" || $Trip["status"] == "Started")
    {
        $Active++;
    }
    if($Trip["status"] == "Completed")
    {
        $Completed++;
    }
}

?>