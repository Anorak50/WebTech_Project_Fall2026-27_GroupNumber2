<?php
include "../../Controller/adminloginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/admin.css">
    <!-- <script src="../JS/admin.js" defer></script> -->
    <title>Login</title>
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
                <!-- login form -->
                <form id="adminLoginForm" class="panel" method="POST">
                    <h3> Admin Login </h3>
                    <label for="AdmLoginEmail"> Email</label>
                        <input type="email" id="AdmLoginEmail" name="email" value="<?php echo htmlspecialchars($admLoginEmail) ?>">
                    <p id="AdmLoginEmailError" class="error"></p>
                    <span class="error">
                    <?php echo htmlspecialchars($admLoginEmailError) ?> 
                    </span>
                    <label for="AdmLoginPassword"> Password</label>
                    <input type="password" id="AdmLoginPassword" name="password" value="<?php echo htmlspecialchars($admLoginPassword) ?>">
                    <p id="AdmLoginPasswordError" class="error"></p>
                    <?php echo htmlspecialchars($admLoginPasswordError) ?>


                    <input type="submit" class="btn" value="Login">
                    <input type="reset" class="btn-grey" value="Reset">

                    <p>
                    <input type="checkbox" name="remember" id="remember"
                    <?php if($Remember) echo "Checked"?>> Rememember Me
                    </p>


                    <p id="AdmLoginMsg" class="message"></p>
                     <p> <?php echo $Message ?> </p>
                    <p class="muted"> <a href="admin.php"> open the Admin portal </a> </p>
                    <p><a href="adminregister.php" id="adminregisterbtn"> Register </a> </p>
                </form>
        <div class="footer"> Wayfare Car Rental Service </div>
    </body>
</html>