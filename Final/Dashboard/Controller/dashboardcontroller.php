<?php
require_once __DIR__ . "/../Model/db.php";

function validatePickupLocation($PickupLocation)
{
    if($PickupLocation == "")
    {
        return "Please Select The Pickup Location";
    }
    return "";
}

function validateDropLocation($DropLocation)
{
    if($DropLocation == "")
    {
        return "Please Select The Drop Location";
    }
    return "";
}

function validatePickupDate($PickupDate)
{
    //if($PickupDate == "")
    //{
        //return "Please Select The Pickup Date";
    //}
    if(strtotime($PickupDate) < strtotime(date('Y-m-d')))
    {
        return "Pickup date cannot be in the past";
    }
    return "";
}

function validatePickupTime($PickupTime)
{
    //if($PickupTime == "")
    //{
        //return "Please Select The Pickup Time";
    //}
    return "";
}

function validateReturnDate($ReturnDate, $PickupDate)
{
    // if($ReturnDate == "")
    // {
    //     return "Please Select The Return Date";
    // }
    if($PickupDate != "" && strtotime($ReturnDate) < strtotime($PickupDate))
    {
        return "Return date cannot be before the pickup date";
    }
    return "";
}

function validateReturnTime($ReturnTime, $PickupTime, $PickupDate, $ReturnDate)
{
    //if($ReturnTime == "")
    //{
        //return "Please Select The Return Time";
    //}
    if($ReturnDate == $PickupDate && $PickupTime != "" && $ReturnTime <= $PickupTime)
    {
        return "Return time must be after the pickup time";
    }
    return "";
}

function getCarImage($CarType)
{
    if($CarType == "Sedan")
    {
        return "../customerimages/sedan.jpg";
    }
    else if($CarType == "SUV")
    {
        return "../customerimages/suv.jpg";
    }
    else if($CarType == "Van")
    {
        return "../customerimages/van.jpg";
    }
    else if($CarType == "Hatchback")
    {
        return "../customerimages/hatchback.jpg";
    }
    return "../customerimages/logo.jpg";
}

$PickupLocation = $DropLocation = $PickupDate = $PickupTime = $ReturnDate = $ReturnTime = "";
$PickupLocationError = $DropLocationError = $PickupDateError = $PickupTimeError = $ReturnDateError = $ReturnTimeError = "";
$Message = "";
$Searched = false;

$db = new Database();
$Branches = $db->getBranches();

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $PickupLocation = $_POST["pickupLocation"] ?? "";
    $DropLocation = $_POST["dropLocation"] ?? "";
    $PickupDate = $_POST["pickupDate"] ?? "";
    $PickupTime = $_POST["pickupTime"] ?? "";
    $ReturnDate = $_POST["returnDate"] ?? "";
    $ReturnTime = $_POST["returnTime"] ?? "";

    $PickupLocationError = validatePickupLocation($PickupLocation);
    $DropLocationError = validateDropLocation($DropLocation);
    $PickupDateError = validatePickupDate($PickupDate);
    $PickupTimeError = validatePickupTime($PickupTime);
    $ReturnDateError = validateReturnDate($ReturnDate, $PickupDate);
    $ReturnTimeError = validateReturnTime($ReturnTime, $PickupTime, $PickupDate, $ReturnDate);

    if($PickupLocationError=="" && $DropLocationError=="" && $PickupDateError=="" && $PickupTimeError=="" && $ReturnDateError=="" && $ReturnTimeError=="")
    {
        $Searched = true;
    }
    else
    {
        $Message = "Please fix the errors above";
    }
}


if($Searched)
{
    $Cars = $db->getCarsByBranch($PickupLocation);
}
else
{
    $Cars = $db->getCars();
}

$Found = 0;

for($i = 0; $i < count($Cars); $i++)
{
    $Cars[$i]["location"] = $db->getBranchName($Cars[$i]["branch_id"]);
    $Cars[$i]["available"] = ($Cars[$i]["status"] == "Available");

    if($Searched && $Cars[$i]["available"])
    {
        if($db->isCarBooked($Cars[$i]["car_id"], $PickupDate, $ReturnDate))
        {
            $Cars[$i]["available"] = false;
        }
    }

    if($Cars[$i]["available"])
    {
        $Found++;
    }
}

if($Searched)
{
    if($Found > 0)
    {
        $Message = $Found . " car(s) available for these dates";
    }
    else
    {
        $Message = "No car is available for these dates";
    }
}
?>