<?php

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

// price per day in Tk (will come from MySQL later)
$Prices = [
    "Toyota Axio" => 600,
    "Honda Vezel" => 850,
    "Toyota Noah" => 950,
    "Suzuki Swift" => 450,
    "Toyota Allion" => 600,
    "Mitsubishi Pajero" => 1200
];

$CarName = $StartDate = $EndDate = "";
$Days = $TotalPrice = "";
$CarError = $StartDateError = $EndDateError = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $CarName = $_POST["carName"] ?? "";
        $StartDate = $_POST["startDate"] ?? "";
        $EndDate = $_POST["endDate"] ?? "";

        $CarError = validateCar($CarName);
        $StartDateError = validateStartDate($StartDate);
        $EndDateError = validateEndDate($StartDate, $EndDate);

        if($CarError == "" && $StartDateError == "" && $EndDateError == "")
            {
                $Days = round((strtotime($EndDate) - strtotime($StartDate)) / 86400);
                $TotalPrice = $Days * ($Prices[$CarName] ?? 0);

                if(isset($_POST["confirm"]))
                    {
                        header("Location: mybookings.php");
                        exit();
                    }
            }
    }
?>
