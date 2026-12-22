<?php
require_once __DIR__ . "/../../Controller/managerregisterController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/managerregister.css">
        <script src="../JS/manager_ajax.js" defer></script>
        <script src="../JS/managervalidation.js" defer></script>
        <title> Manager - Register </title>
    </head>
    <body>

        <div class="topbar">
            <a class="logo" href="../../../Dashboard/View/Pages/index.html"> Wayfare </a>
            <div class="menu">
                <a href="../../../Dashboard/View/Pages/index.html"> Home </a>
                <a href="managerlogin.php"> Login </a>
            </div>
        </div>

        <div class="splitcard">
            <div class="formside">
                <form id="managerRegisterForm" method="post" action="" novalidate>
                    <h2> Manager Registration </h2>
                    <p class="muted center"> Fill in your details to create a manager account. </p>

                    <label for="MgrName"> Full name
                        <input type="text" id="MgrName" name="MgrName" placeholder="Enter Your Name" value="<?php echo htmlspecialchars($mgrName); ?>">
                    </label>
                    <p id="MgrNameError" class="error"><?php echo htmlspecialchars($mgrNameError); ?></p>

                    <label for="MgrEmail"> Email
                        <input type="text" id="MgrEmail" name="MgrEmail" placeholder="Enter Your Email" value="<?php echo htmlspecialchars($mgrEmail); ?>" onblur="checkManagerEmail()" oninput="checkManagerEmail()">
                    </label>
                    <p id="emailAjaxStatus" class="muted"></p>
                    <p id="MgrEmailError" class="error"><?php echo htmlspecialchars($mgrEmailError); ?></p>

                    <label for="MgrPhone"> Phone
                        <input type="text" id="MgrPhone" name="MgrPhone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($mgrPhone); ?>">
                    </label>
                    <p id="MgrPhoneError" class="error"><?php echo htmlspecialchars($mgrPhoneError); ?></p>

                    <div class="formrow">
                        <div class="field">
                            <label for="MgrAge"> Age
                                <input type="text" id="MgrAge" name="MgrAge" placeholder="22 to 65" value="<?php echo htmlspecialchars($mgrAge); ?>">
                            </label>
                            <p id="MgrAgeError" class="error"><?php echo htmlspecialchars($mgrAgeError); ?></p>
                        </div>
                        <div class="field">
                            <label for="MgrExperience"> Years of experience
                                <input type="text" id="MgrExperience" name="MgrExperience" placeholder="0 to 43" value="<?php echo htmlspecialchars($mgrExperience); ?>">
                            </label>
                            <p id="MgrExperienceError" class="error"><?php echo htmlspecialchars($mgrExperienceError); ?></p>
                        </div>
                    </div>

                    <label> Gender </label>
                    <div class="radiogroup">
                        <label><input type="radio" name="MgrGender" value="Male" <?php if ($mgrGender === "Male") echo "checked"; ?>> Male</label>
                        <label><input type="radio" name="MgrGender" value="Female" <?php if ($mgrGender === "Female") echo "checked"; ?>> Female</label>
                        <label><input type="radio" name="MgrGender" value="Other" <?php if ($mgrGender === "Other") echo "checked"; ?>> Other</label>
                    </div>
                    <p id="MgrGenderError" class="error"><?php echo htmlspecialchars($mgrGenderError); ?></p>

                    <label for="MgrBranch"> Branch to manage
                        <select id="MgrBranch" name="MgrBranch">
                            <option value=""> Select a branch </option>
                            <?php foreach ($branches as $branch): ?>
                                <?php $bId = (string)$branch["branch_id"]; ?>
                                <option value="<?php echo htmlspecialchars($bId); ?>" <?php if ($mgrBranch === $bId) echo "selected"; ?>>
                                    <?php echo htmlspecialchars($branch["name"] . ", " . $branch["city"]); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <p id="MgrBranchError" class="error"><?php echo htmlspecialchars($mgrBranchError); ?></p>

                    <div class="formrow">
                        <div class="field">
                            <label for="MgrPassword"> Password
                                <input type="password" id="MgrPassword" name="MgrPassword" placeholder="8+ chars, upper, lower, number, symbol">
                            </label>
                            <p id="MgrPasswordError" class="error"><?php echo htmlspecialchars($mgrPasswordError); ?></p>
                        </div>
                        <div class="field">
                            <label for="MgrConfirm"> Confirm password
                                <input type="password" id="MgrConfirm" name="MgrConfirm" placeholder="Type the password again">
                            </label>
                            <p id="MgrConfirmError" class="error"><?php echo htmlspecialchars($mgrConfirmError); ?></p>
                        </div>
                    </div>

                    <div class="checkrow">
                        <label><input type="checkbox" id="MgrTerms" name="MgrTerms" <?php if ($mgrTerms) echo "checked"; ?>> I agree to the manager code of conduct and company policy</label>
                    </div>
                    <p id="MgrTermsError" class="error"><?php echo htmlspecialchars($mgrTermsError); ?></p>

                    <input type="submit" class="btn" value="Register">
                    <input type="reset" class="btn-grey" value="Reset">
                    <p id="MgrRegMsg" class="message"><?php echo renderBannerMessage($message, $messageIsError); ?></p>

                    <p class="muted center"> Already have an account? <a href="managerlogin.php"> Login </a> </p>
                </form>
            </div>
        </div>

        <div class="footer"> &copy; 2026 Wayfare Car Rental - Created by Team Wayfare </div>

    </body>
</html>
