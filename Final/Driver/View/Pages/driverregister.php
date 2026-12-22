<?php 
include "../../Controller/driverregistercontroller.php"; 
 
?>

<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/driverregister.css">
        <script src="../JS/driver.js" defer></script>
        <title> Driver - Register Driver </title>
    </head>
    <body>

        <div class="topbar">
            <a class="logo" href="../../../Dashboard/View/Pages/index.php">  Wayfare </a>
            <div class="menu">
                <a href="../../../Dashboard/View/Pages/index.php"> Home </a>
                <a href="driverlogin.php">Login</a>
            </div>
        </div>

        <div class="container">
                <p id="msg" class="message"></p>

                <form id="driverRegisterForm" class="panel" method="post">
                    <h3> Register a new driver </h3>

                    <h4>Name</h4>
                        <input type="text" id="DrvName" name="DrvName"   placeholder="Enter Your Name" value="<?php echo htmlspecialchars($Name); ?>">
                    <p id="DrvNameError" name="DrvNameError"  class="error"><?php echo $NameError; ?></p>

                    <h4>Email</h4>
                        <input type="email" id="DrvEmail" name="DrvEmail" placeholder="Enter Your Email" value="<?php echo htmlspecialchars($Email); ?>">
                    <p id="DrvEmailError" name="DrvEmailError" class="error"><?php echo $EmailError; ?></p>

                    <h4>Phone</h4>
                        <input type="text" id="DrvPhone" name="DrvPhone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($Phone); ?>">
                    <p id="DrvPhoneError" name="DrvPhoneError" class="error"><?php echo $PhoneError; ?></p>

                    <h4>Age</h4>
                        <input type="number" id="DrvAge" name="DrvAge" placeholder="Enter Your Age" value="<?php echo htmlspecialchars($Age); ?>">
                    <p id="DrvAgeError" name="DrvAgeError" class="error"><?php echo $AgeError; ?></p>

                    <h4>Gender</h4>
                    <div class="radiogroup">
                        <label><input type="radio" name="drvGender" value="Male" <?php if ($Gender == "Male") echo "checked"; ?> > Male</label>
                        <label><input type="radio" name="drvGender" value="Female" <?php if ($Gender == "Female") echo "checked"; ?> > Female</label>
                    </div>
                    <p id="DrvGenderError" name="DrvGenderError" class="error"><?php echo $GenderError; ?></p>

                    <h4>License Type</h4>
                        <select id="DrvLicenseType" name="DrvLicenseType">
                            <option value=""> Select license type </option>
                            <option value="Light" <?php if ($LicenseType == "Light") echo "selected"; ?>> Light </option>
                            <option value="Medium" <?php if ($LicenseType == "Medium") echo "selected"; ?>> Medium </option>
                            <option value="Heavy" <?php if ($LicenseType == "Heavy") echo "selected";?>> Heavy </option>
                        </select>
                    <p id="DrvLicenseTypeError" name="DrvLicenseTypeError" class="error"><?php echo $LicenseTypeError; ?></p>

                    <h4>License Number</h4>
                    <input type="text" id="DrvLicenseNo" name="DrvLicenseNo" placeholder="Capital letters and numbers, 8 to 15 characters " value="<?php echo htmlspecialchars($LicenseNumber); ?>">
                    <p id="DrvLicenseNoError" name="DrvLicenseNoError" class="error"><?php echo $LicenseNumberError; ?></p>

                    <h4>Experience</h4>
                        <input type="number" id="DrvExperience" name="DrvExperience" placeholder="0 to 40" value="<?php echo htmlspecialchars($Experience); ?>">
                    <p id="DrvExperienceError" name="DrvExperienceError" class="error"><?php echo $ExperienceError; ?></p>

                    <h4>Preferred City</h4>
                        <select id="DrvCity" name="DrvCity">
                            <option value=""> Select a city </option>
                            <option value="Dhaka" <?php if ($PreferredCity == "Dhaka") echo "selected"; ?>> Dhaka </option>
                            <option value="Chattogram" <?php if ($PreferredCity == "Chattogram") echo "selected"; ?> > Chattogram </option>
                            <option value="Sylhet" <?php if ($PreferredCity == "Sylhet") echo "selected"; ?> > Sylhet </option>
                        </select>
                    <p id="DrvCityError" name="DrvCityError" class="error"><?php echo $PreferredCityError; ?></p>

                    <h4>Username</h4>
                        <input type="text" id="DrvUsername" name="DrvUsername" placeholder="Enter a username" value="<?php echo htmlspecialchars($Username); ?>" oninput="checkUser()">
                    <p id="DrvUsernameError" name="DrvUsernameError" class="error"><?php echo $UsernameError; ?></p>

                    <h4>Password</h4>
                        <input type="password" id="DrvPassword" name="DrvPassword" placeholder="Enter your password"  ?>">
                    <p id="DrvPasswordError" name="DrvPasswordError" class="error"><?php echo $PassError; ?></p>

                    <h4>Confirm Password</h4>
                        <input type="password" id="DrvConfirm" name="DrvConfirm" placeholder="Confirm your password">
                    <p id="DrvConfirmError" name="DrvConfirmError" class="error"><?php echo $ConfirmPassError; ?></p>

                    <input type="checkbox" id="DrvTerms" name="DrvTerms" value="TermsAccecpt"> I agree to the driver rules and the rental terms
                    <p id="DrvTermsError" class="error"><?php echo $TermsError; ?></p>

                    <input type="submit" class="btn" name="Register" value="Register driver">
                    <input type="reset" class="btn-grey" name="Reset" value="Reset">

                    <p class="success"> <?php echo $Message ?> </p>

                </form>
                
            
        </div>
        <script src="../JS/checkUser.js"> </script>

    </body>
</html>
