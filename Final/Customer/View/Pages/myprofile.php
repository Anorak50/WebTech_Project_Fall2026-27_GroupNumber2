<?php
session_start();
if(!isset($_SESSION["loged_in"]))
{
    header("Location: customerlogin.php");
    exit();
}
include "../../Controller/myprofilecontroller.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/customer.css">
    <title>My Profile</title>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>Wayfare</h2>
            <a href="../../Controller/logout.php" class="logout">Log Out</a>
        </div>

        <h1>My Profile</h1>

        <div class="logo">
            <img src="../customerimages/profile.jpg" id="logoimg">
        </div>

        <form id="myProfileForm">
            <fieldset>
                <legend>Personal Information</legend>
                <table>
                    <tr>
                        <td>Full Name:</td>
                        <td><?php echo htmlspecialchars($customer["name"]); ?></td>
                    </tr>
                    <tr>
                        <td>Gender:</td>
                        <td><?php echo htmlspecialchars($customer["gender"]); ?></td>
                    </tr>
                    <tr>
                        <td>Email:</td>
                        <td><?php echo htmlspecialchars($customer["email"]); ?></td>
                    </tr>
                    <tr>
                        <td>Phone Number:</td>
                        <td><?php echo htmlspecialchars($customer["phone"]); ?></td>
                    </tr>
                    <tr>
                        <td>Address:</td>
                        <td><?php echo htmlspecialchars($customer["address"]); ?></td>
                    </tr>
                    <tr>
                        <td>Username:</td>
                        <td><?php echo htmlspecialchars($customer["username"]); ?></td>
                    </tr>
                </table>
            </fieldset>

            <a href="editprofile.php" class="btn4">Edit Profile</a>
        </form>

        <div class="backtopage">
            <a href="customer.php" class="btn4">Back to Customer Portal</a>
        </div>

    </div>

    <div class="footer">
        <h4>Wayfare Customer Portal</h4>
    </div>

</body>
</html>