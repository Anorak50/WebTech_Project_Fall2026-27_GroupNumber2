<?php
require_once __DIR__ . "/../../Controller/managerprofileController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/managerprofile.css">
        <script src="../JS/managercommon.js" defer></script>
        <script src="../JS/managerprofile.js" defer></script>
        <title> Manager - My Profile </title>
    </head>
    <body>

        <div class="topbar">
            <a class="logo" href="../../../Dashboard/View/Pages/index.html"> Wayfare </a>
            <div class="menu">
                <a href="../../../Dashboard/View/Pages/index.html"> Home </a>
                <a href="manager.php"> My Portal </a>
                <span class="muted" id="userName"><?php echo htmlspecialchars($managerName); ?></span>
            </div>
            <a class="btn-grey" href="managerlogout.php"> Logout </a>
        </div>

        <div id="msg" class="message"><?php echo renderBannerMessage($topMessage, $topMessageIsError); ?></div>

        <div class="portal">

            <div class="side">
                <h3> Manager Menu </h3>
                <a href="manager.php"> Fleet Management </a>
                <a href="managerapprovals.php"> Booking Approvals </a>
                <a href="managermaintenance.php"> Maintenance Log </a>
                <a class="active" href="managerprofile.php"> My Profile </a>
            </div>

            <div class="content" id="app">

                <div class="pagehead">
                    <p class="eyebrow"> MANAGER / ACCOUNT </p>
                    <h1> My Profile </h1>
                    <p> View and update your personal account information. </p>
                </div>

                <div class="panel">
                    <h2> Profile Information </h2>
                    <p class="muted"> Update your contact details, branch assignment, experience or password. </p>

                    <form id="profileForm" method="post" action="" novalidate>
                        <fieldset>
                            <legend> Personal Information </legend>
                            <table class="formtable">
                                <tr>
                                    <td><label for="ProfileName"> Full Name: </label></td>
                                    <td>
                                        <input type="text" id="ProfileName" name="ProfileName" placeholder="Enter your name" value="<?php echo htmlspecialchars($profileName); ?>">
                                        <p id="ProfileNameError" class="error"><?php echo htmlspecialchars($profileNameError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ProfileEmail"> Email: </label></td>
                                    <td>
                                        <input type="text" id="ProfileEmail" name="ProfileEmail" placeholder="Enter your email" value="<?php echo htmlspecialchars($profileEmail); ?>">
                                        <p id="ProfileEmailError" class="error"><?php echo htmlspecialchars($profileEmailError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ProfilePhone"> Phone: </label></td>
                                    <td>
                                        <input type="text" id="ProfilePhone" name="ProfilePhone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($profilePhone); ?>">
                                        <p id="ProfilePhoneError" class="error"><?php echo htmlspecialchars($profilePhoneError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ProfileAge"> Age: </label></td>
                                    <td>
                                        <input type="text" id="ProfileAge" name="ProfileAge" placeholder="22 to 65" value="<?php echo htmlspecialchars($profileAge); ?>">
                                        <p id="ProfileAgeError" class="error"><?php echo htmlspecialchars($profileAgeError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ProfileExperience"> Experience (Years): </label></td>
                                    <td>
                                        <input type="text" id="ProfileExperience" name="ProfileExperience" placeholder="0 to 43" value="<?php echo htmlspecialchars($profileExperience); ?>">
                                        <p id="ProfileExperienceError" class="error"><?php echo htmlspecialchars($profileExperienceError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ProfileGender"> Gender: </label></td>
                                    <td>
                                        <select id="ProfileGender" name="ProfileGender">
                                            <option value=""> Select Gender </option>
                                            <?php foreach (["Male", "Female", "Other"] as $gOpt): ?>
                                                <option value="<?php echo $gOpt; ?>" <?php if ($profileGender === $gOpt) echo "selected"; ?>> <?php echo $gOpt; ?> </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <p id="ProfileGenderError" class="error"><?php echo htmlspecialchars($profileGenderError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ProfileBranch"> Assigned Branch: </label></td>
                                    <td>
                                        <select id="ProfileBranch" name="ProfileBranch">
                                            <option value=""> Select Branch </option>
                                            <?php foreach ($branches as $branch): ?>
                                                <?php $bId = (string)$branch["branch_id"]; ?>
                                                <option value="<?php echo htmlspecialchars($bId); ?>" <?php if ($profileBranch === $bId) echo "selected"; ?>>
                                                    <?php echo htmlspecialchars($branch["name"] . " - " . $branch["city"]); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <p id="ProfileBranchError" class="error"><?php echo htmlspecialchars($profileBranchError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ProfileRole"> Account Role: </label></td>
                                    <td>
                                        <input type="text" id="ProfileRole" value="<?php echo htmlspecialchars(ucfirst($profileRole)); ?>" readonly>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ProfileStatus"> Account Status: </label></td>
                                    <td>
                                        <input type="text" id="ProfileStatus" value="<?php echo htmlspecialchars(ucfirst($profileStatus)); ?>" readonly>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ProfilePassword"> New Password: </label></td>
                                    <td>
                                        <input type="password" id="ProfilePassword" name="ProfilePassword" placeholder="Leave blank to keep current password">
                                        <p class="muted"> If changing: 8-72 chars with uppercase, lowercase, number, and symbol. </p>
                                        <p id="ProfilePasswordError" class="error"><?php echo htmlspecialchars($profilePasswordError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="ProfileConfirm"> Confirm New Password: </label></td>
                                    <td>
                                        <input type="password" id="ProfileConfirm" name="ProfileConfirm" placeholder="Re-enter new password">
                                        <p id="ProfileConfirmError" class="error"><?php echo htmlspecialchars($profileConfirmError); ?></p>
                                    </td>
                                </tr>
                            </table>

                            <div class="actions">
                                <input type="submit" class="btn" value="Save Changes">
                                <input type="reset" class="btn-grey" value="Reset">
                            </div>
                        </fieldset>
                    </form>
                </div>

            </div>
        </div>

    </body>
</html>
