<?php
include "../../Controller/adminregisterController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/admin.css">
        <script src="../JS/admin.js" defer></script>
        <script src="../JS/checkUser.js" defer></script>
        <title> Admin - Register Admin </title>
    </head>
    <body>

       <!-- Topbar -->
    <div class="topbar"> 
       <div class="menu">
            <div class="logo"><h2>Wayfare</h2><p>Welcome to Wayfare</p></div>
                <a href="admin.php">Home</a>
        </div>
    </div>
            <!-- Content -->
            <div class="content2">
                
                <!-- registration form -->
                <form id="AdminRegisterForm" class="panel" method="POST" novalidate>
                    <h3> Register a new admin </h3>
                    <label for="AdmName"> Full name</label>
                        <input type="text" id="AdmName" name="Name" value="<?php echo htmlspecialchars($Name); ?>">
                    <p id="AdmNameError" class="error"><?php echo htmlspecialchars($NameError); ?></p>
                    <label for="AdmEmail"> Email</label>
                        <input type="email" id="AdmEmail" name="Email" value="<?php echo htmlspecialchars($Email); ?>" oninput="checkUser()">
                    <p id="AdmEmailError" class="error"><?php echo htmlspecialchars($EmailError); ?></p>
                    <label for="AdmPhone"> Phone</label>    
                        <input type="text" id="AdmPhone" name="Phone" value="<?php echo htmlspecialchars($Phone); ?>">
                    <p id="AdmPhoneError" class="error"><?php echo htmlspecialchars($PhoneError); ?></p>
                    <label for="AdmAge"> Age</label>
                        <input type="number" id="AdmAge" name="Age" value="<?php echo htmlspecialchars($Age); ?>">
                    <p id="AdmAgeError" class="error"><?php echo htmlspecialchars($AgeError); ?></p>
                    <label> Gender </label>
                    <div class="radiogroup">
                        <label><input type="radio" name="Gender" value="Male" <?php if ($Gender === "Male") echo "checked"; ?>> Male</label>
                        <label><input type="radio" name="Gender" value="Female" <?php if ($Gender === "Female") echo "checked"; ?>> Female</label>
                        <label><input type="radio" name="Gender" value="Other" <?php if ($Gender === "Other") echo "checked"; ?>> Other</label>
                    </div>
                    <p id="AdmGenderError" class="error"><?php echo htmlspecialchars($GenderError); ?></p>

                    <label for="AdmDepartment"> Department</label>
                        <select id="AdmDepartment" name ="Department">
                            <option value=""> Select a department </option>
                            <option value="Operations" <?php if ($Department === "Operations") echo "selected"; ?>> Operations </option>
                            <option value="Finance" <?php if ($Department === "Finance") echo "selected"; ?>> Finance </option>
                            <option value="Support" <?php if ($Department === "Support") echo "selected"; ?>> Support </option>
                        </select>
                    <p id="AdmDepartmentError" class="error"><?php echo htmlspecialchars($DepartmentError); ?></p>
                    <label for="AdmPassword"> Password</label>
                        <input type="password" id="AdmPassword" name="password" value="<?php echo htmlspecialchars($Password); ?>">
                    <p id="AdmPasswordError" class="error"><?php echo htmlspecialchars($PasswordError); ?></p>
                    <label for="AdmConfirm"> Confirm password</label>   
                        <input type="password" id="AdmConfirm" name="confirm_password" value="<?php echo htmlspecialchars($ConfirmPassword); ?>">
                    <p id="AdmConfirmError" class="error"><?php echo htmlspecialchars($ConfirmPasswordError); ?></p>
                    <div class="checkrow">
                        <label><input type="checkbox" id="AdmTerms" name="terms" <?php if ($Terms) echo "checked"; ?>> I confirm this person may manage users, branches and bookings</label>
                    </div>
                    <p id="AdmTermsError" class="error"><?php echo htmlspecialchars($TermsError); ?></p>
                    <input type="submit" class="btn" value="Register admin">
                    <input type="reset" class="btn-grey" value="Reset">

                     <p id="msg" class="message" style="color: <?php echo $MessageColor; ?>;"><?php echo htmlspecialchars($Message); ?></p>

                     <br>
                     <p>Already have an account? <a href="adminlogin.php" id="adminloginbtn"> Login </a> </p>
                </form>
            </div>
    </body>
</html>