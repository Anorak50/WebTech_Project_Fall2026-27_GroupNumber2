<?php
require_once __DIR__ . "/../Model/db.php";

function validateCar($CarName)
{
    if($CarName == "")
        {
            return "Please Select A Car";
        }
    return "";
}

function validateStartDate($StartDate)
{
    if($StartDate == "")
        {
            return "Please Select Starting Date";
        }
    return "";
}

function validateEndDate($StartDate, $EndDate)
{
    if($EndDate == "")
        {
            return "Please Select Ending Date";
        }
    if($StartDate != "" && $EndDate <= $StartDate)
        {
            return "Ending Date Must Be After Starting Date";
        }
    return "";
}

$db = new Database();
$cars = $db->getCars();

// car chosen on Browse Cars
$CarName = "";
foreach($cars as $item)
    {
        if($item["car_id"] == ($_GET["car_id"] ?? "")) $CarName = $item["name"];
    }
$StartDate = $EndDate = "";
$Days = $TotalPrice = "";
$CarError = $StartDateError = $EndDateError = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $CarName = $_POST["carName"] ?? "";
        $StartDate = $_POST["startDate"] ?? "";
        $EndDate = $_POST["endDate"] ?? "";

        $CarError = validateCar($CarName);
        $car = null;
        foreach($cars as $item)
            {
                if($item["name"] == $CarName) $car = $item;
            }
        if($CarError == "" && (!$car || $car["status"] != "Available"))
            {
                $CarError = "This car is not available";
            }
        $StartDateError = validateStartDate($StartDate);
        $EndDateError = validateEndDate($StartDate, $EndDate);

        if($CarError == "" && $StartDateError == "" && $EndDateError == "")
            {
                $Days = round((strtotime($EndDate) - strtotime($StartDate)) / 86400);
                $TotalPrice = $Days * $car["price_per_day"];

                if(isset($_POST["confirm"]))
                    {
                        if($db->createBooking($_SESSION["user_id"] ?? 0, $car["car_id"], $StartDate, $EndDate, $TotalPrice))
                            {
                                header("Location: mybookings.php");
                                exit();
                            }
                        $CarError = "Booking failed, please try again";
                    }
            }
    }
?>
