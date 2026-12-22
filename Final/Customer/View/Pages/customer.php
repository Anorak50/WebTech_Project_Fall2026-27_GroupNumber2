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
    <title>Customer Portal</title>
</head>

<body>

    <div class="container">

        <div class="logo">
            <img src="../customerimages/logo.jpg" id="logoimg">
        </div>

        <div class="header">
            <h2>Wayfare</h2>
            <a href="../../Controller/logout.php" class="logout">Log Out</a>
        </div>

        <h1>Customer Portal</h1>

        <p class="Welcome-Message">Welcome to Wayfare<br>Choose Your Desired Option Below</p>

        <div class="topnav">
            <a href="bookacar.php" class="btn1">Book a Car</a>
            <a href="myprofile.php" class="btn2">My Profile</a>
            <a href="mybookings.php" class="btn3">Booking History</a>
        </div>

    </div>

    <div class="footer">
        <h4>Wayfare Customer Portal</h4>
    </div>

</body>
</html>
