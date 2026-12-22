<?php
include "../../Controller/customerlogincontroller.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/customer.css">
    <title>Customer Login</title>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>Wayfare</h2>
        </div>

        <h1>Customer Login Form</h1>

        <form id="loginForm" method="POST" action="" >

            <fieldset>
                <legend>Customer Login Information</legend>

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

            <p>
                <input type="checkbox" name="remember" id="remember"
                <?php if($Remember) echo "checked"; ?>> Remember Me
            </p>

            <br>

            <input type="submit" class="btn4" value="Login">
          

          <p>Don't have an account? <a href="customerregister.php">Register Here</a></p>
            <!-- <p><a href="customer.php">Go to Customer Portal</a></p> -->
           

        </form>

        <p><?php echo $Message; ?></p>

        <div class="backtopage">
           <a href="../../../Dashboard/View/Pages/index.php" class="btn4">Back to Main Page</a>
        </div>

    </div>

    <div class="footer">
        <h4>Wayfare Customer Portal</h4>
    </div>

</body>
</html>
