<?php
include "../../Controller/adminregisterController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/admin.css">
        <!-- <script src="../JS/admin.js" defer></script> -->
        <title> Admin - Register Admin </title>
    </head>
    <body>

       <!-- Topbar -->
    <div class="topbar">
       <a class="logo"> <img src="../Image/car.jpg" alt="Wayfare logo">Wayfare</a> 
       <div class="menu">
                <a href="../index.php">Home</a>
                <a href="admin.php">My Portal</a>
                <span class="muted">Ark Admin (admin)</span>
        </div>
        <a href="adminlogin.php" id="logoutBtn"> Logout </a>
    </div>
            <!-- Content -->
            <div class="content2">
                <p id="msg" class="message"></p>

                <!-- registration form -->
                <form id="AdminRegisterForm" class="panel" method="POST">
                    <h3> Register a new admin </h3>
                    <label for="AdmName"> Full name</label>
                        <input type="text" id="AdmName" name="Name" value="<?php echo htmlspecialchars($Name); ?>">
                    <p id="AdmNameError" class="error"></p>
                    <label for="AdmEmail"> Email</label>
                        <input type="email" id="AdmEmail" name="Email" value="<?php echo htmlspecialchars($Email); ?>">
                    <p id="AdmEmailError" class="error"></p>
                    <label for="AdmPhone"> Phone</label>    
                        <input type="text" id="AdmPhone" name="Phone" value="<?php echo htmlspecialchars($Phone); ?>">
                    <p id="AdmPhoneError" class="error"></p>
                    <label for="AdmAge"> Age</label>
                        <input type="number" id="AdmAge" name="Age" value="<?php echo htmlspecialchars($Age); ?>">
                    <p id="AdmAgeError" class="error"></p>
                    <label> Gender </label>
                    <div class="radiogroup">
                        <label><input type="radio" name="Gender" value="Male" <?php if ($Gender === "Male") echo "checked"; ?>> Male</label>
                        <label><input type="radio" name="Gender" value="Female" <?php if ($Gender === "Female") echo "checked"; ?>> Female</label>
                        <label><input type="radio" name="Gender" value="Other" <?php if ($Gender === "Other") echo "checked"; ?>> Other</label>
                    </div>
                    <p id="AdmGenderError" class="error"></p>

                    <label for="AdmDepartment"> Department</label>
                        <select id="AdmDepartment" name ="Department">
                            <option value=""> Select a department </option>
                            <option value="Operations" <?php if ($Department === "Operations") echo "selected"; ?>> Operations </option>
                            <option value="Finance" <?php if ($Department === "Finance") echo "selected"; ?>> Finance </option>
                            <option value="Support" <?php if ($Department === "Support") echo "selected"; ?>> Support </option>
                        </select>
                    </label>
                    <p id="AdmDepartmentError" class="error"></p>
                    <label for="AdmPassword" name="password"> Password</label>
                        <input type="password" id="AdmPassword" name="password" value="<?php echo htmlspecialchars($Password); ?>">
                    <p id="AdmPasswordError" class="error"></p>
                    <label for="AdmConfirm"> Confirm password</label>   
                        <input type="password" id="AdmConfirm" name="confirm_password" value="<?php echo htmlspecialchars($ConfirmPassword); ?>">
                    <p id="AdmConfirmError" class="error"></p>
                    <div class="checkrow">
                        <label><input type="checkbox" id="AdmTerms"> I confirm this person may manage users, branches and bookings</label>
                    </div>
                    <p id="AdmTermsError" class="error"></p>
                    <input type="submit" class="btn" value="Register admin">
                    <input type="reset" class="btn-grey" value="Reset">

                     <p> <?php echo htmlspecialchars($Message); ?> </p>
                </form>
            </div>
    </body>
</html>