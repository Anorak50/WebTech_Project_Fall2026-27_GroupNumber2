<?php 
include "../../Controller/leavescontroller.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/leaves.css">
        <script src="../JS/driver.js" defer></script>
        <title> Driver - Leave and Profile </title>
    </head>
    <body>

        <div class="topbar">
            <a class="logo" href="../../../Dashboard/View/Pages/index.php">  Wayfare </a>
            <div class="menu">
                <a href="../../../Dashboard/View/Pages/index.php"> Home </a>
                <a href="driver.php"> My trips </a>
                <a class="active" href="leaves.php"> Leave and profile </a>
                <span class="muted"> <?php echo htmlspecialchars($DriverName); ?>  </span>
            </div>
            <a class="btn-grey" href="driver.php?logout=1"> Logout </a>
        </div>

        <div class="container">
            
                <p id="msg" class="message"></p>

                <div class="panel">
                    <h3> My profile </h3>
                    <p>
                        <b>Name:</b> <?php echo htmlspecialchars($Profile["name"]); ?> <br>
                        <b>Email:</b> <?php echo htmlspecialchars($Profile["email"]); ?> <br>
                        <b>Phone:</b> <?php echo htmlspecialchars($Profile["phone"]); ?> <br>
                        <b>Age:</b> <?php echo $Profile["age"]; ?> <br>
                        <b>Gender:</b> <?php echo $Profile["gender"]; ?> <br>
                        <b>License type:</b> <?php echo $Profile["license_type"]; ?>
                    </p>
                </div>

                <form id="profileForm" class="panel" method="post">
                    <h3> Edit profile </h3>

                    <h4>Name</h4>
                    <input type="text" id="DriverName" name="DrvName" value="<?php echo htmlspecialchars($Name); ?>" placeholder="Enter Your Name">
                    <p id="DriverNameError" class="error"><?php echo $NameError ?></p>

                    <h4>Email</h4>
                    <input type="email" id="DriverEmail" oninput="checkEmail()" name="DrvEmail" value="<?php echo htmlspecialchars($Email); ?>" placeholder="Enter Your Email">
                    <p id="DriverEmailError" class="error"><?php echo $EmailError; ?></p>

                    <h4>Phone</h4>
                    <input type="text" id="DriverPhone" name="DrvPhone" value="<?php echo htmlspecialchars($Phone); ?>" placeholder="01XXXXXXXXX">
                    <p id="DriverPhoneError" class="error"><?php echo $PhoneError; ?></p>

                    <h4>Age</h4>
                    <input type="number" id="DriverAge" name="DrvAge" value="<?php echo htmlspecialchars($Age); ?>" placeholder="Enter Your Age">
                    <p id="DriverAgeError" class="error"><?php echo $AgeError; ?></p>

                    <h4>Gender</h4>
                    <div class="radiogroup">
                        <label><input type="radio" name="DrvGender" value="Male"  <?php if($Gender=="Male"){echo "checked";}?>> Male</label>
                        <label><input type="radio" name="DrvGender" value="Female" <?php if($Gender=="Female"){echo "checked";}?>> Female</label>
                    </div>
                    <p id="DriverGenderError" class="error"><?php echo $GenderError; ?></p>

                    <h4>License Type</h4>
                        <select id="DriverLicense" name="DrvLicenseType">
                            <option value="" <?php if($LicenseType==""){echo "selected";}?>> Select license type </option>
                            <option value="Light" <?php if($LicenseType=="Light"){echo "selected";}?>> Light </option>
                            <option value="Medium" <?php if($LicenseType=="Medium"){echo "selected";}?>> Medium </option>
                            <option value="Heavy" <?php if($LicenseType=="Heavy"){echo "selected";}?>> Heavy </option>
                        </select>
                    <p id="DriverLicenseError" class="error"><?php echo $LicenseTypeError; ?></p>

                    <input type="submit" class="btn" name="profileSubmit" value="Save profile">
                    <input type="reset" class="btn-grey" name="profileReset" value="Reset">
                    <p class="success"><?php echo $Message1; ?></p>
                </form>


                <form id="passwordForm" class="panel" method="post">
                    <h3> Change password </h3>

                    <h4>New Password</h4>
                    <input type="password" id="NewPassword" name="DrvPassword" placeholder="Enter your new password">
                    <p id="NewPasswordError" class="error"><?php echo $PassError; ?></p>

                    <h4>Confirm Password</h4>
                    <input type="password" id="ConfirmPassword" name="DrvConfirm" placeholder="Confirm your new password">
                    <p id="ConfirmPasswordError" class="error"><?php echo $ConfirmPassError; ?></p>

                    <input type="submit" class="btn" name="passSubmit" value="Change password">
                    <input type="reset" class="btn-grey" name="passReset" value="Reset">
                    <p class="success"><?php echo $Message2; ?></p>
                </form>

                
                <div class="panel">
                    <h3> My leave requests </h3>
                    <div class="tablebox">
                        <table id="leaveTable">
                            <tr>
                                <th> Date </th>
                                <th> Type </th>
                                <th> Duration </th>
                                <th> Reason </th>
                                <th> Status </th>
                            </tr>
                            <?php foreach($Leaves as $Leave) { ?>
                            <tr>
                                <td> <?php echo $Leave["leave_date"]; ?> </td>
                                <td> <?php echo $Leave["leave_type"]; ?> </td>
                                <td> <?php echo $Leave["duration"]; ?> </td>
                                <td> <?php echo htmlspecialchars($Leave["reason"]); ?> </td>
                                <td> <span class="req<?php echo $Leave["status"]; ?>"> <?php echo $Leave["status"]; ?> </span> </td>
                            </tr>
                            <?php } ?>
                        </table>
                    </div>

                    
                    <div class="actions">
                        <button class="btn-grey" id="editLeaveBtn" disabled> Edit </button>
                        <button class="btn-red" id="deleteLeaveBtn" disabled> Delete </button>
                    </div>
                </div>


                <form id="leaveForm" class="panel" method="post">
                    <h3> New leave request </h3>

                    <h4>Leave Type</h4>
                        <select id="LeaveType" name="LeaveType">
                            <option value="" <?php if($LeaveType==""){echo "selected";}?> > Select leave type </option>
                            <option value="Sick" <?php if($LeaveType=="Sick"){echo "selected";}?> > Sick </option>
                            <option value="Family" <?php if($LeaveType=="Family"){echo "selected";}?> > Family </option>
                            <option value="Personal" <?php if($LeaveType=="Personal"){echo "selected";}?> > Personal </option>
                        </select>
                    <p id="LeaveTypeError" class="error"><?php echo $LeaveTypeError; ?></p>

                    <h4>Leave Date</h4>
                        <input type="date" id="LeaveDate" name="LeaveDate" value="<?php echo htmlspecialchars($LeaveDate); ?>">
                    <p id="LeaveDateError" class="error"><?php echo $LeaveDateError; ?></p>

                    <h4>Duration</h4>
                    <div class="radiogroup">
                        <label><input type="radio" name="duration" value="Full day" <?php if($Duration=="Full day"){echo "checked";}?> > Full day</label>
                        <label><input type="radio" name="duration" value="Half day" <?php if($Duration=="Half day"){echo "checked";}?> > Half day</label>
                    </div>
                    <p id="LeaveDurationError" class="error"><?php echo $DurationError; ?></p>

                    <h4>Reason</h4>
                    <textarea id="LeaveReason" name="LeaveReason" placeholder="Write the reason"><?php echo htmlspecialchars($Reason); ?></textarea>
                    <p id="LeaveReasonError" class="error"><?php echo htmlspecialchars($ReasonError); ?></p>

                    <input type="submit" class="btn" name="leaveSubmit" value="Add request">
                    <input type="reset" class="btn-grey" name="leaveReset" value="Reset">
                    <p class="success"><?php echo $Message3; ?></p>
                </form>
        </div>
        <script src="../JS/checkEmail.js"> </script>

    </body>
</html>     