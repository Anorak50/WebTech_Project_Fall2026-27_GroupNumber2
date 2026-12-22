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
       <div class="menu">
            <div class="logo"><h2>Wayfare</h2><p>Welcome to Wayfare</p></div>
                <!-- <a href="admin.php">Home</a> -->
        </div>
    </div>
                <!-- login form -->
                <form id="adminLoginForm" class="panel" method="POST" novalidate>
                    <h3> Admin Login </h3>
                    <label for="AdmLoginEmail"> Email</label>
                    <input type="email" id="AdmLoginEmail" name="email" value="<?php echo htmlspecialchars($admLoginEmail) ?>">
                    <p id="AdmLoginEmailError" class="error"><?php echo htmlspecialchars($admLoginEmailError); ?></p>
                    <label for="AdmLoginPassword"> Password</label>
                    <input type="password" id="AdmLoginPassword" name="password" value="<?php echo htmlspecialchars($admLoginPassword) ?>">
                    <p id="AdmLoginPasswordError" class="error"><?php echo htmlspecialchars($admLoginPasswordError); ?></p>

                    <input type="submit" class="btn" value="Login">
                    <input type="reset" class="btn-grey" value="Reset">

                    <p>
                    <input type="checkbox" name="remember" id="remember"
                    <?php if($Remember) echo "Checked"?>> Rememember Me
                    </p>


                    <p id="AdmLoginMsg" class="message" style="color: <?php echo $MessageColor; ?>;"><?php echo htmlspecialchars($Message); ?></p>
                
                    <p><a href="adminregister.php" id="adminregisterbtn"> Register </a> </p>
                </form>
        <div class="footer"> Wayfare Car Rental Service </div>
    </body>
</html>