<?php
require_once __DIR__ . "/../Model/managerdb.php";
require_once __DIR__ . "/managervalidation.php";

requireManagerSession();

$db = new Database();
$managerName = $_SESSION["name"] ?? "Manager";

$maintenanceCar = "";
$maintenanceNote = "";
$maintenanceDate = date("Y-m-d");

$maintenanceCarError = "";
$maintenanceNoteError = "";
$maintenanceDateError = "";

$topMessage = "";
$topMessageIsError = false;

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $action = $_POST["action"] ?? "add";

    if ($action === "delete") {
        $delId = filter_var($_POST["maintenance_id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        if ($delId === false) {
            $topMessage = "Invalid maintenance record ID.";
            $topMessageIsError = true;
        } else {
            $res = $db->deleteMaintenance((int)$delId);
            $topMessage = $res["ok"] ? $res["message"] : $res["error"];
            $topMessageIsError = !$res["ok"];
        }
    } elseif ($action === "add") {
        $maintenanceCar = trim($_POST["MaintenanceCar"] ?? "");
        $maintenanceNote = trim($_POST["MaintenanceNote"] ?? "");
        $maintenanceDate = trim($_POST["MaintenanceDate"] ?? "");

        $carId = filter_var($maintenanceCar, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        if ($maintenanceCar === "") {
            $maintenanceCarError = "Please select a car.";
        } elseif ($carId === false || !$db->getCarById((int)$carId)) {
            $maintenanceCarError = "Selected car could not be found.";
        }

        $maintenanceNoteError = validateMaintenanceNote($maintenanceNote);
        $maintenanceDateError = validateMaintenanceDate($maintenanceDate);

        if ($maintenanceCarError === "" && $maintenanceNoteError === "" && $maintenanceDateError === "") {
            $res = $db->addMaintenance((int)$carId, $maintenanceNote, $maintenanceDate);
            if ($res["ok"]) {
                $topMessage = $res["message"];
                $topMessageIsError = false;
                $maintenanceCar = "";
                $maintenanceNote = "";
                $maintenanceDate = date("Y-m-d");
            } else {
                $topMessage = $res["error"];
                $topMessageIsError = true;
            }
        } else {
            $topMessage = "Please fix the validation errors below.";
            $topMessageIsError = true;
        }
    }
}

$cars = $db->getCars();
$records = $db->getMaintenanceRecords();
?>
