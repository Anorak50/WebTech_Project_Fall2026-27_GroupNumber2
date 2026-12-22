<?php
session_start();
if(!isset($_SESSION["loged_in"]))
{
    header("Location: customerlogin.php");
    exit();
}
include "../../Controller/mybookingscontroller.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/customer.css">
    <title>Booking History</title>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>Wayfare</h2>
            <a href="../../Controller/logout.php" class="logout">Log Out</a>
        </div>

        <form>
            <fieldset>
                <legend>Booking History</legend>
                <table class="history-table">
                    <tr>
                        <td class="table-heading">Car</td>
                        <td class="table-heading">Dates</td>
                        <td class="table-heading">Total</td>
                        <td class="table-heading">Status</td>
                        <td class="table-heading">Actions</td>
                    </tr>

                    <?php foreach($bookings as $booking) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($booking["name"]); ?></td>
                        <td><?php echo $booking["start_date"]; ?> - <?php echo $booking["end_date"]; ?></td>
                        <td><?php echo $booking["total_amount"]; ?> Tk</td>
                        <td><?php echo $booking["status"]; ?></td>
                        <td><a href="#" class="btn4">View</a></td>
                    </tr>
                    <?php } ?>

                </table>
            </fieldset>
        </form>

        <div class="backtopage">
            <a href="customer.php" class="btn4">Back to Portal</a>
        </div>

    </div>

    <div class="footer">
        <h4>Wayfare Customer Portal</h4>
    </div>

</body>
</html>