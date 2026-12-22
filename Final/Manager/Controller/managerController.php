<?php
require_once __DIR__ . "/../Model/managerdb.php";
require_once __DIR__ . "/managervalidation.php";

requireManagerSession();

function buildFleetRowsHtml(array $cars): string
{
    if (count($cars) === 0) {
        return '<tr><td colspan="8" class="empty"> No cars found. </td></tr>';
    }

    $html = "";
    foreach ($cars as $car) {
        $id = (int)$car["car_id"];
        $name = (string)$car["name"];
        $type = (string)$car["type"];
        $seats = (int)$car["seats"];
        $price = number_format((float)$car["price_per_day"], 2, ".", "");
        $branchId = $car["branch_id"] !== null ? (int)$car["branch_id"] : "";
        $branchLabel = $car["branch_name"] ? ($car["branch_name"] . " - " . $car["branch_city"]) : "Not assigned";
        $status = (string)$car["status"];

        $html .= "<tr>";
        $html .= "<td>" . $id . "</td>";
        $html .= "<td>" . htmlspecialchars($name) . "</td>";
        $html .= "<td>" . htmlspecialchars($type) . "</td>";
        $html .= "<td>" . $seats . "</td>";
        $html .= "<td>$" . htmlspecialchars($price) . "</td>";
        $html .= "<td>" . htmlspecialchars($branchLabel) . "</td>";
        $html .= "<td>" . renderStatusBadge($status) . "</td>";
        $html .= "<td>";
        $html .= '<button type="button" class="btn-grey" onclick="editCar(this)"'
            . ' data-id="' . $id . '"'
            . ' data-name="' . htmlspecialchars($name) . '"'
            . ' data-type="' . htmlspecialchars($type) . '"'
            . ' data-seats="' . $seats . '"'
            . ' data-price="' . htmlspecialchars($price) . '"'
            . ' data-branch="' . htmlspecialchars((string)$branchId) . '"'
            . ' data-status="' . htmlspecialchars($status) . '"'
            . '> Edit </button> ';
        $html .= '<form method="post" action="" style="display:inline;" onsubmit="return confirm(\'Are you sure you want to delete this car?\');">'
            . '<input type="hidden" name="action" value="delete">'
            . '<input type="hidden" name="CarId" value="' . $id . '">'
            . '<button type="submit" class="btn-red"> Delete </button>'
            . '</form>';
        $html .= "</td>";
        $html .= "</tr>";
    }
    return $html;
}

$db = new Database();

// AJAX endpoint: live fleet search by car name
if (isset($_POST["ajaxSearch"])) {
    $search = trim($_POST["search"] ?? "");
    $cars = $db->getCars($search);
    echo buildFleetRowsHtml($cars);
    exit();
}

$managerName = $_SESSION["name"] ?? "Manager";
$branches = $db->getAllBranches();

$carId = "";
$carName = "";
$carType = "";
$carSeats = "";
$carPrice = "";
$carBranch = "";
$carStatus = "Available";

$carNameError = "";
$carTypeError = "";
$carSeatsError = "";
$carPriceError = "";
$carBranchError = "";
$carStatusError = "";

$topMessage = "";
$topMessageIsError = false;
$formTitle = "Add New Car";
$submitLabel = "Add Car";

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $action = $_POST["action"] ?? "save";

    if ($action === "delete") {
        $delId = filter_var($_POST["CarId"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        if ($delId === false) {
            $topMessage = "Invalid car ID.";
            $topMessageIsError = true;
        } elseif (!$db->getCarById((int)$delId)) {
            $topMessage = "Car could not be found.";
            $topMessageIsError = true;
        } elseif ($db->carHasAnyBooking((int)$delId)) {
            $topMessage = "This car has booking history and cannot be deleted.";
            $topMessageIsError = true;
        } elseif ($db->deleteCar((int)$delId)) {
            $topMessage = "Car deleted successfully.";
            $topMessageIsError = false;
        } else {
            $topMessage = "Could not delete car.";
            $topMessageIsError = true;
        }
    } elseif ($action === "save") {
        $carId = trim($_POST["CarId"] ?? "");
        $carName = trim($_POST["CarName"] ?? "");
        $carType = trim($_POST["CarType"] ?? "");
        $carSeats = trim($_POST["CarSeats"] ?? "");
        $carPrice = trim($_POST["CarPrice"] ?? "");
        $carBranch = trim($_POST["CarBranch"] ?? "");
        $carStatus = trim($_POST["CarStatus"] ?? "");

        $isEdit = $carId !== "";
        if ($isEdit) {
            $formTitle = "Edit Car";
            $submitLabel = "Update Car";
        }

        $carNameError = validateCarName($carName);
        $carTypeError = validateAllowlist(
            $carType,
            ["Sedan", "SUV", "Van", "Hatchback"],
            "Please select the car type.",
            "Invalid car type selected."
        );

        $seatsCheck = validateCarSeats($carSeats);
        $carSeatsError = $seatsCheck["error"];

        $priceCheck = validateCarPrice($carPrice);
        $carPriceError = $priceCheck["error"];

        $branchId = filter_var($carBranch, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        if ($carBranch === "") {
            $carBranchError = "Please select a branch.";
        } elseif ($branchId === false || !$db->branchExists((int)$branchId)) {
            $carBranchError = "Selected branch does not exist.";
        }

        $carStatusError = validateAllowlist(
            $carStatus,
            ["Available", "Booked", "Maintenance"],
            "Please select the car status.",
            "Invalid car status selected."
        );

        $hasErrors = (
            $carNameError !== "" ||
            $carTypeError !== "" ||
            $carSeatsError !== "" ||
            $carPriceError !== "" ||
            $carBranchError !== "" ||
            $carStatusError !== ""
        );

        if (!$hasErrors) {
            if (!$isEdit) {
                if ($db->addCar($carName, $carType, $seatsCheck["value"], $priceCheck["value"], (int)$branchId, $carStatus)) {
                    $topMessage = "Car added successfully.";
                    $topMessageIsError = false;
                    $carId = $carName = $carType = $carSeats = $carPrice = $carBranch = "";
                    $carStatus = "Available";
                } else {
                    $topMessage = "Failed to add car.";
                    $topMessageIsError = true;
                }
            } else {
                $editId = filter_var($carId, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
                if ($editId === false || !$db->getCarById((int)$editId)) {
                    $topMessage = "Car could not be found.";
                    $topMessageIsError = true;
                } elseif ($carStatus !== "Booked" && $db->carHasActiveBooking((int)$editId)) {
                    $carStatusError = "Cars with active bookings must remain Booked.";
                    $topMessage = "Cannot change status while an active booking exists.";
                    $topMessageIsError = true;
                } elseif ($db->updateCar((int)$editId, $carName, $carType, $seatsCheck["value"], $priceCheck["value"], (int)$branchId, $carStatus)) {
                    $topMessage = "Car information updated successfully.";
                    $topMessageIsError = false;
                    $carId = $carName = $carType = $carSeats = $carPrice = $carBranch = "";
                    $carStatus = "Available";
                    $formTitle = "Add New Car";
                    $submitLabel = "Add Car";
                } else {
                    $topMessage = "Failed to update car information.";
                    $topMessageIsError = true;
                }
            }
        } else {
            $topMessage = "Please fix the car form errors below.";
            $topMessageIsError = true;
        }
    }
}

$stats = $db->getFleetStats();
$cars = $db->getCars();
?>
