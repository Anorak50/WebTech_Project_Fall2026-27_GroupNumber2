<?php
session_start();
if(!isset($_SESSION["loged_in"]))
{
    header("Location: customerlogin.php");
    exit();
}
?>
<?php
include "../../Controller/bookingcontroller.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Booking</title>
    <link rel="stylesheet" href="../Design/customer.css">
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>Wayfare</h2>
            <a href="../../Controller/logout.php" class="logout">Log Out</a>
        </div>

        <h1>Car Booking Form</h1>

        <div class="booking-box">

            <form method="POST" action="" novalidate>
                <fieldset>
                    <legend>Booking Information</legend>

                    <table>

                        <tr>
                            <td><label for="carName">Car Name:</label></td>
                            <td>
                                <select id="carName" name="carName" class="car-select">
                                    <option value="">Select Car</option>
                                    <option value="Toyota Axio" <?php if($CarName == "Toyota Axio") echo "selected"; ?>>Toyota Axio</option>
                                    <option value="Honda Vezel" <?php if($CarName == "Honda Vezel") echo "selected"; ?>>Honda Vezel</option>
                                    <option value="Toyota Noah" <?php if($CarName == "Toyota Noah") echo "selected"; ?>>Toyota Noah</option>
                                    <option value="Suzuki Swift" <?php if($CarName == "Suzuki Swift") echo "selected"; ?>>Suzuki Swift</option>
                                    <option value="Toyota Allion" <?php if($CarName == "Toyota Allion") echo "selected"; ?>>Toyota Allion</option>
                                    <option value="Mitsubishi Pajero" <?php if($CarName == "Mitsubishi Pajero") echo "selected"; ?>>Mitsubishi Pajero</option>
                                </select>
                                <p id="CarError" class="error"><?php echo $CarError; ?></p>
                            </td>
                        </tr>

                        <tr>
                            <td><label for="startDate">Starting Date:</label></td>
                            <td>
                                <input type="date" id="startDate" name="startDate" value="<?php echo htmlspecialchars($StartDate); ?>">
                                <p id="StartDateError" class="error"><?php echo $StartDateError; ?></p>
                            </td>
                        </tr>

                        <tr>
                            <td><label for="endDate">Ending Date:</label></td>
                            <td>
                                <input type="date" id="endDate" name="endDate" value="<?php echo htmlspecialchars($EndDate); ?>">
                                <p id="EndDateError" class="error"><?php echo $EndDateError; ?></p>
                            </td>
                        </tr>

                        <tr>
                            <td>Total Fare:</td>
                            <td>
                                <?php if($TotalPrice != "") echo "$Days day(s) = $TotalPrice Tk"; ?>
                            </td>
                        </tr>

                    </table>

                    <br>

                    <input type="submit" name="showPrice" class="btn4" value="Show Price">
                    <input type="submit" name="confirm" class="btn4" value="Confirm Booking">

                </fieldset>
            </form>

        </div>

        <div class="backtopage">
            <a href="bookacar.php" class="btn4">Back to Browse Cars</a>
        </div>
        <div class="backtopage">
            <a href="customer.php" class="btn4">Back to Portal</a>
        </div>

    </div>

    <div class="footer">
        <h4>Wayfare Customer Portal</h4>
    </div>

</body>
</html>
