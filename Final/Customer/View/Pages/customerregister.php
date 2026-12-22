<?php
include "../../Controller/customerregistercontroller.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/customer.css">
    <title>Customer Registration</title>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>Wayfare</h2>
        </div>

        <h1>Customer Registration Form</h1>

        <form id="registrationForm" method="POST" action="" >

            <fieldset>
                <legend>Customer Information</legend>

                <table>
                    <tr>
                        <td><label for="customerName">Full Name:</label></td>
                        <td>
                            <input type="text" id="customerName" name="customerName" value="<?php echo htmlspecialchars($Name); ?>">
                            <p id="NameError" class="error"><?php echo $NameError; ?></p>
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
                        <td>Gender:</td>
                        <td>
                            <input type="radio" name="gender" value="Male" <?php if($Gender == "Male") echo "checked"; ?>> Male
                            <input type="radio" name="gender" value="Female" <?php if($Gender == "Female") echo "checked"; ?>> Female
                            <p id="ErrorGender" class="error"><?php echo $GenderError; ?></p>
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
                            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>" oninput="checkUser()">
                           <span id="userresponse" class="error"> <?php echo $UserNameError; ?>
                           </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="password">Password:</label></td>
                        <td>
                            <input type="password" id="password" name="password">
                            <p id="PasswordError" class="error"><?php echo $PasswordError; ?></p>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="confirmPassword">Confirm Password:</label></td>
                        <td>
                            <input type="password" id="confirmPassword" name="confirmPassword">
                            <p id="ConfirmPasswordError" class="error"><?php echo $ConfirmPasswordError; ?></p>
                        </td>
                    </tr>

                </table>
            </fieldset>

            <br>

            <input type="submit" id="submit" class="btn4" value="Register">
          

        </form>

        <div class="backtopage">
         <a href="../../../Dashboard/View/Pages/index.php" class="btn4">Back to Main Page</a>
        </div>

    </div>

    <div class="footer">
        <h4>Wayfare Customer Portal</h4>
    </div>

</body>
<script src="../JS/checkUser.js"> </script>
</html>
