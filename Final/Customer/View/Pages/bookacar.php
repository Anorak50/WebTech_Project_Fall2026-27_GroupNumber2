<?php
session_start();
if(!isset($_SESSION["loged_in"]))
{
    header("Location: customerlogin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/customer.css">
    <title>Browse Cars</title>
</head>

<body>

    <div class="container">

        <div class="logo">
            <img src="../customerimages/booking.png" id="logoimg">
        </div>

        <div class="header">
            <h2>Wayfare</h2>
            <a href="../../Controller/logout.php" class="logout">Log Out</a>
        </div>

        <h1>Browse Cars</h1>

        <table class="car-table">
            <tr>
                <td class="car-item">
                    <img src="../customerimages/toyotaAxio.jpg" width="250" height="180">
                    <h2>Toyota Axio</h2>
                    <h3>Available</h3>
                    <h3>Sedan 5 seats</h3>
                    <h3>600tk/day</h3>
                    <a href="booking.php" class="book-btn">Book Now</a>
                </td>
                <td class="car-item">
                    <img src="../customerimages/hondaVesel.jpg" width="250" height="180">
                    <h2>Honda Vezel</h2>
                    <h3>Booked</h3>
                    <h3>SUV 5 seats</h3>
                    <h3>850tk/day</h3>
                    <a href="booking.php" class="book-btn">Book Now</a>
                </td>
                <td class="car-item">
                    <img src="../customerimages/toyotaNoah.jpg" width="250" height="180">
                    <h2>Toyota Noah</h2>
                    <h3>Available</h3>
                    <h3>Van 8 seats</h3>
                    <h3>950tk/day</h3>
                    <a href="booking.php" class="book-btn">Book Now</a>
                </td>
            </tr>
            <tr>
                <td class="car-item">
                    <img src="../customerimages/suzukiSwift.jpg" width="250" height="180">
                    <h2>Suzuki Swift</h2>
                    <h3>Maintenance</h3>
                    <h3>Hatchback 4 seats</h3>
                    <h3>450tk/day</h3>
                    <a href="booking.php" class="book-btn">Book Now</a>
                </td>
                <td class="car-item">
                    <img src="../customerimages/toyotaAllion.jpg" width="250" height="180">
                    <h2>Toyota Allion</h2>
                    <h3>Available</h3>
                    <h3>Sedan 5 seats</h3>
                    <h3>600tk/day</h3>
                    <a href="booking.php" class="book-btn">Book Now</a>
                </td>
                <td class="car-item">
                    <img src="../customerimages/mitsubishiPajero.jpg" width="250" height="180">
                    <h2>Mitsubishi Pajero</h2>
                    <h3>Available</h3>
                    <h3>SUV 7 seats</h3>
                    <h3>1200tk/day</h3>
                    <a href="booking.php" class="book-btn">Book Now</a>
                </td>
            </tr>
        </table>

        <div class="backtopage">
            <a href="customer.php" class="btn4">Back to Portal</a>
        </div>

    </div>

    <div class="footer">
        <h4>Wayfare Customer Portal</h4>
    </div>

</body>
</html>
