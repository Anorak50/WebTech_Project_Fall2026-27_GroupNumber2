<?php
session_start();
if(!isset($_SESSION["loged_in"]))
{
    header("Location: customerlogin.php");
    exit();
}
?>
<?php
include "../../Controller/editprofilecontroller.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/customer.css">
    <title>Edit Profile</title>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>Wayfare</h2>
            <a href="../../Controller/logout.php" class="logout">Log Out</a>
        </div>

        <h1>Edit Profile</h1>

        <div class="logo">
            <img src="../customerimages/profileedit.jpg" id="logoimg">
        </div>

        <form id="editProfileForm" method="POST" action="" novalidate>

            <fieldset>
                <legend>Personal Information</legend>

                <table>
                    <tr>
                        <td><label for="customerName">Full Name:</label></td>
                        <td>
                            <input type="text" id="customerName" name="customerName" value="<?php echo htmlspecialchars($Name); ?>">
                            <p id="NameError" class="error"><?php echo $NameError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td>Gender:</td>
                        <td>
                            <input type="radio" name="gender" value="Male" <?php if($Gender == "Male") echo "checked"; ?>> Male
                            <input type="radio" name="gender" value="Female" <?php if($Gender == "Female") echo "checked"; ?>> Female
                            <p id="ErrorGender" class="error"><?php echo $GenderError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="email">Email:</label></td>
                        <td>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($Email); ?>">
                            <p id="EmailError" class="error"><?php echo $EmailError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="phone">Phone Number:</label></td>
                        <td>
                            <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($Phone); ?>">
                            <p id="PhoneError" class="error"><?php echo $PhoneError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="address">Address:</label></td>
                        <td>
                            <textarea id="address" name="address"><?php echo htmlspecialchars($Address); ?></textarea>
                            <p id="AddressError" class="error"><?php echo $AddressError; ?></p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <fieldset>
                <legend>Account Information</legend>

                <table>
                    <tr>
                        <td><label for="username">Username:</label></td>
                        <td>
                            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>">
                            <p id="UsernameError" class="error"><?php echo $UserNameError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="password">Password:</label></td>
                        <td>
                            <input type="password" id="password" name="password">
                            <p id="PasswordError" class="error"><?php echo $PasswordError; ?></p>
                        </td>
                    </tr>

                </table>
            </fieldset>

            <br>

            <input type="submit" id="submit" class="btn4" value="Save Changes">
            <input type="reset" id="reset" class="btn4" value="Reset">

        </form>

        <div class="backtopage">
            <a href="myprofile.php" class="btn4">Back to Profile</a>
        </div>

    </div>

    <div class="footer">
        <h4>Wayfare Customer Portal</h4>
    </div>

</body>
</html>
