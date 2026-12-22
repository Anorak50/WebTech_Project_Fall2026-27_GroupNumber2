<?php
require_once __DIR__ . "/../Model/managerdb.php";
require_once __DIR__ . "/managervalidation.php";

requireManagerSession();

function buildApprovalRowsHtml(Database $db, array $bookings): string
{
    if (count($bookings) === 0) {
        return '<tr><td colspan="8" class="empty"> No bookings found for this status. </td></tr>';
    }

    $html = "";
    foreach ($bookings as $booking) {
        $id = (int)$booking["booking_id"];
        $status = (string)$booking["status"];
        $currentDriverId = $booking["driver_id"] !== null ? (int)$booking["driver_id"] : null;
        $totalFormatted = number_format((float)$booking["total_amount"], 2, ".", "");

        if ($status === "Pending" || $status === "Approved") {
            $drivers = $db->getAvailableDriversForBooking($booking["start_date"], $booking["end_date"], $id);
            $driverFoundInAvailable = false;

            $options = '<option value=""> No driver assigned </option>';
            foreach ($drivers as $drv) {
                $drvId = (int)$drv["user_id"];
                if ($currentDriverId === $drvId) {
                    $driverFoundInAvailable = true;
                }
                $selected = ($currentDriverId === $drvId) ? " selected" : "";
                $options .= '<option value="' . $drvId . '"' . $selected . '> ' . htmlspecialchars($drv["name"]) . ' </option>';
            }

            if ($currentDriverId !== null && !$driverFoundInAvailable) {
                $oldName = $booking["driver_name"] ?: ("Driver #" . $currentDriverId);
                $options .= '<option value="' . $currentDriverId . '" selected disabled> '
                    . htmlspecialchars($oldName) . ' (not active/available) </option>';
            }

            $driverCell = '<select id="driver_' . $id . '">' . $options . '</select>';

            if ($status === "Pending") {
                $actionCell =
                    '<form method="post" action="" style="display:inline;" onsubmit="return syncDriverInput(this, ' . $id . ');">'
                    . '<input type="hidden" name="action" value="approve">'
                    . '<input type="hidden" name="booking_id" value="' . $id . '">'
                    . '<input type="hidden" name="driver_id" value="">'
                    . '<button type="submit" class="btn"> Approve </button>'
                    . '</form> '
                    . '<form method="post" action="" style="display:inline;" onsubmit="return confirm(\'Are you sure you want to reject this booking?\');">'
                    . '<input type="hidden" name="action" value="reject">'
                    . '<input type="hidden" name="booking_id" value="' . $id . '">'
                    . '<button type="submit" class="btn-red"> Reject </button>'
                    . '</form>';
            } else {
                $actionCell =
                    '<form method="post" action="" style="display:inline;" onsubmit="return syncDriverInput(this, ' . $id . ');">'
                    . '<input type="hidden" name="action" value="assign">'
                    . '<input type="hidden" name="booking_id" value="' . $id . '">'
                    . '<input type="hidden" name="driver_id" value="">'
                    . '<button type="submit" class="btn-grey"> Save Driver </button>'
                    . '</form>';
            }
        } else {
            $driverCell = htmlspecialchars($booking["driver_name"] ?: "Not assigned");
            $actionCell = '<span class="muted"> No action </span>';
        }

        $html .= "<tr>";
        $html .= "<td>" . $id . "</td>";
        $html .= "<td>" . htmlspecialchars($booking["customer_name"]) . "</td>";
        $html .= "<td>" . htmlspecialchars($booking["car_name"]) . "</td>";
        $html .= "<td>" . htmlspecialchars($booking["start_date"] . " to " . $booking["end_date"]) . "</td>";
        $html .= "<td>$" . htmlspecialchars($totalFormatted) . "</td>";
        $html .= "<td>" . renderStatusBadge($status) . "</td>";
        $html .= "<td>" . $driverCell . "</td>";
        $html .= "<td>" . $actionCell . "</td>";
        $html .= "</tr>";
    }
    return $html;
}

$db = new Database();
$allowedStatuses = ["", "Pending", "Approved", "Rejected", "Cancelled", "Started", "Completed"];

// AJAX endpoint: filter bookings by status
if (isset($_POST["ajaxFilter"])) {
    $filter = trim($_POST["status"] ?? "");
    if (!in_array($filter, $allowedStatuses, true)) {
        $filter = "";
    }
    $bookings = $db->getBookings($filter);
    echo buildApprovalRowsHtml($db, $bookings);
    exit();
}

$managerName = $_SESSION["name"] ?? "Manager";
$statusFilter = trim($_GET["status"] ?? "");
if (!in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = "";
}

$topMessage = "";
$topMessageIsError = false;

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    $action = $_POST["action"] ?? "";
    $bookingId = filter_var($_POST["booking_id"] ?? "", FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
    $driverRaw = trim($_POST["driver_id"] ?? "");

    $driverId = null;
    $driverValid = true;
    if ($driverRaw !== "") {
        $parsedDriver = filter_var($driverRaw, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
        if ($parsedDriver === false) {
            $driverValid = false;
        } else {
            $driverId = (int)$parsedDriver;
        }
    }

    if ($bookingId === false) {
        $topMessage = "Invalid booking ID.";
        $topMessageIsError = true;
    } elseif (!$driverValid) {
        $topMessage = "Invalid driver selection.";
        $topMessageIsError = true;
    } elseif ($action === "approve") {
        $res = $db->approveBooking((int)$bookingId, $driverId);
        $topMessage = $res["ok"] ? $res["message"] : $res["error"];
        $topMessageIsError = !$res["ok"];
    } elseif ($action === "reject") {
        $res = $db->rejectBooking((int)$bookingId);
        $topMessage = $res["ok"] ? $res["message"] : $res["error"];
        $topMessageIsError = !$res["ok"];
    } elseif ($action === "assign") {
        $res = $db->assignDriverToBooking((int)$bookingId, $driverId);
        $topMessage = $res["ok"] ? $res["message"] : $res["error"];
        $topMessageIsError = !$res["ok"];
    }
}

$bookings = $db->getBookings($statusFilter);
?>
