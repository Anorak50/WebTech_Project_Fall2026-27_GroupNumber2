<?php 
include "../../Controller/driverlogincontroller.php"; 
?>

<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/driverlogin.css">
        <script src="../JS/driver.js" defer></script>
        <title> Wayfare - Driver Login </title>
    </head>
    <body>

        <div class="topbar">
            <a class="logo" href="../../../Dashboard/View/Pages/index.html"> Wayfare </a>
            <div class="menu">
                <a href="../../../Dashboard/View/Pages/index.html"> Home </a>
                <a href="driverregister.php"  >Register</a>
            </div>
        </div>

        <div class="container">
            <form id="driverLoginForm" class="panel" method="post">
                <h3> Driver Login </h3>

                <h4>Username</h4>
                <input type="text" id="DrvLoginUsername" name="DrvLoginUsername" placeholder="Enter Your Username" value="<?php echo $Username ?>" >
                <p id="DrvLoginUsernameError" name="DrvLoginUsernameError" class="error" ><?php echo $UsernameError ?></p>

                <h4>Password</h4>
                <input type="password" id="DrvLoginPassword" name="DrvLoginPassword" placeholder="Enter Your Password" value="<?php echo $Password ?>">
                <p id="DrvLoginPasswordError" name="DrvLoginPasswordError" class="error"><?php echo $PasswordError ?></p>

                <input type="submit" class="btn" value="Login">
                <input type="reset" class="btn-grey" value="Reset">

                <p>
                    <input type="checkbox" name="remember" id="remember"
                    <?php if($Remember) echo "checked"?>> Remember Me
                </p>

                <p class="success"> <?php echo $Message ?> </p>

                <!-- <p class="muted">  <a href="driver.php"> open the Driver portal </a> </p> -->
            </form>

            
        </div>

        <div class="footer"> Wayfare Car Rental Services</div>

    </body>
</html>
