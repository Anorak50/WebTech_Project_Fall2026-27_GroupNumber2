<?php
require_once __DIR__ . "/../../Controller/managerloginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/managerlogin.css">
        <script src="../JS/managercommon.js" defer></script>
        <script src="../JS/managerlogin.js" defer></script>
        <title> Manager - Login </title>
    </head>
    <body>

        <div class="topbar">
            <a class="logo" href="../../../Dashboard/View/Pages/index.html"> Wayfare </a>
            <div class="menu">
                <a href="../../../Dashboard/View/Pages/index.html"> Home </a>
                <a href="managerregister.php"> Register </a>
            </div>
        </div>

        <div class="splitcard">
            <div class="formside">
                <form id="managerLoginForm" method="post" action="" novalidate>
                    <h2> Manager Login </h2>
                    <p class="muted center"> Welcome back. Sign in to your manager portal. </p>

                    <label for="MgrLoginEmail"> Email
                        <input type="text" id="MgrLoginEmail" name="MgrLoginEmail" placeholder="Enter Your Email" value="<?php echo htmlspecialchars($mgrLoginEmail); ?>">
                    </label>
                    <p id="MgrLoginEmailError" class="error"><?php echo htmlspecialchars($mgrLoginEmailError); ?></p>

                    <label for="MgrLoginPassword"> Password
                        <input type="password" id="MgrLoginPassword" name="MgrLoginPassword" placeholder="8+ chars (upper, lower, number, symbol)">
                    </label>
                    <p id="MgrLoginPasswordError" class="error"><?php echo htmlspecialchars($mgrLoginPasswordError); ?></p>

                    <div class="checkrow">
                        <label><input type="checkbox" name="remember" id="remember" <?php if ($remember) echo "checked"; ?>> Remember Me</label>
                    </div>

                    <input type="submit" class="btn" value="Login">
                    <input type="reset" class="btn-grey" value="Reset">
                    <p id="MgrLoginMsg" class="message"><?php echo renderBannerMessage($message, $messageIsError); ?></p>

                    <p class="muted center"> New manager? <a href="managerregister.php"> Create an account </a> </p>
                </form>
            </div>
        </div>

        <div class="footer"> &copy; 2026 Wayfare Car Rental - Created by Team Wayfare </div>

    </body>
</html>
