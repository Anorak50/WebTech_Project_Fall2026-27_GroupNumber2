<?php include "../../Controller/AdminAuthController.php"; ?>
<?php include "../../Controller/adminAddUserController.php"; ?>
<?php include "../../Controller/editUserController.php"; ?>
<?php include "../../Controller/userListController.php"; ?>
<?php include "../../Controller/dashboardController.php"; ?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/admin.css">
    <script src="../JS/admin.js" defer></script>
    <script src="../JS/checkUser.js" defer></script>
    <title>Admin - Dashboard</title>
</head>
<body>

   <!-- Topbar -->
<div class="topbar">

    <div class="logo">
        <h2>Wayfare</h2>
        <p>My Portal</p>
    </div>

    <div class="topbar-nav">
        <div class="menu">
            <a href="admin.php">Home</a>
            <span class="muted">
                <?php echo htmlspecialchars($AdminName); ?> (admin)
            </span>
        </div>

        <a href="../../Controller/LogoutController.php" id="logoutBtn">
            Logout
        </a>
    </div>

</div>


    <!-- Sidebar -->
    <div class="side">
        <a class="active" href="admin.php"> Dashboard and users </a>
        <a href="branches.php"> Branches and bookings </a>
        <!-- <a href="adminregister.php"> Register admin </a> -->
    </div>

    

<!-- Content  -->
<div class="content">

    <p id="msg" class="message"></p>

    <!-- Dashboard -->
    <div class="panel">
        <h3>Dashboard</h3>
        <div class="stats">
            <div>
                <b><?php echo htmlspecialchars($dashboardStats['total_users']); ?></b>
                Users
            </div>
            <div>
                <b><?php echo htmlspecialchars($dashboardStats['total_cars']); ?></b>
                Cars
            </div>
            <div>
                <b><?php echo htmlspecialchars($dashboardStats['total_bookings']); ?></b>
                Bookings
            </div>
            <div>
                <b>$<?php echo htmlspecialchars($dashboardStats['total_revenue']); ?></b>
                Revenue (completed)
            </div>
        </div>

    </div>
    <!-- User Table -->
    <div class="panel">
        <h3>Users</h3>
        <div class="tablebox">
            <table id="userTable" class="pick">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                </tr>
                <?php foreach ($userList as $user) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user["name"]); ?></td>
                        <td><?php echo htmlspecialchars($user["email"]); ?></td>
                        <td><?php echo htmlspecialchars($user["phone"]); ?></td>
                        <td><?php echo htmlspecialchars($user["role"]); ?></td>
                        <td><?php echo htmlspecialchars($user["status"]); ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>
    <!-- Add User Form -->
    <form id="userForm" class="panel" method="POST" novalidate>
        <h3>Add user</h3>
        <label for="addUserName">Full name</label>
        <input type="text" id="addUserName" name="Name" value="<?php echo htmlspecialchars($addUserName); ?>">
        <p id="addUserNameError" class="error"><?php echo htmlspecialchars($addUserNameError); ?></p>
        <label for="addUserEmail"> Email</label>
        <input type="email" id="addUserEmail" name="Email" value="<?php echo htmlspecialchars($addUserEmail); ?>" oninput="checkAddUser()">
        <p id="addUserEmailError" class="error"><?php echo htmlspecialchars($addUserEmailError); ?></p>
        <label for="addUserPhone"> Phone</label>    
        <input type="text" id="addUserPhone" name="Phone" value="<?php echo htmlspecialchars($addUserPhone); ?>">
        <p id="addUserPhoneError" class="error"><?php echo htmlspecialchars($addUserPhoneError); ?></p>
        <label for="addUserAge"> Age</label>
                        <input type="number" id="addUserAge" name="Age" value="<?php echo htmlspecialchars($addUserAge); ?>">
                    <p id="addUserAgeError" class="error"><?php echo htmlspecialchars($addUserAgeError); ?></p>
        <label for="addUserGender"> Gender</label>
        <div class="radiogroup">
                        <label><input type="radio" name="Gender" value="Male" <?php if ($addUserGender === "Male") echo "checked"; ?>> Male</label>
                        <label><input type="radio" name="Gender" value="Female" <?php if ($addUserGender === "Female") echo "checked"; ?>> Female</label>
                        <label><input type="radio" name="Gender" value="Other" <?php if ($addUserGender === "Other") echo "checked"; ?>> Other</label>
        </div>
        <p id="addUserGenderError" class="error"><?php echo htmlspecialchars($addUserGenderError); ?></p>
        <label for="addUserRole"> Role</label>
                        <select id="addUserRole" name ="Role">
                            <option value=""> Select a role </option>
                            <option value="admin" <?php if ($addUserRole === "admin") echo "selected"; ?>> Admin </option>
                            <option value="manager" <?php if ($addUserRole === "manager") echo "selected"; ?>> Manager </option>
                            <option value="driver" <?php if ($addUserRole === "driver") echo "selected"; ?>> Driver </option>
                            <option value="customer" <?php if ($addUserRole === "customer") echo "selected"; ?>> Customer </option>
                        </select>
        <p id="addUserRoleError" class="error"><?php echo htmlspecialchars($addUserRoleError); ?></p> 

        <label for="UserStatus"> Status</label>
        <div class="radiogroup">
                        <label><input type="radio" name="UserStatus" value="active" <?php if ($addUserStatus === "active") echo "checked"; ?>> Active</label>
                        <label><input type="radio" name="UserStatus" value="inactive" <?php if ($addUserStatus === "inactive") echo "checked"; ?>> Inactive</label>
        </div>
        <label for="addUserPassword"> Password</label>
        <input type="password" id="addUserPassword" name="password" value="<?php echo htmlspecialchars($addUserPassword); ?>">
        <p id="addUserPasswordError" class="error"><?php echo htmlspecialchars($addUserPasswordError); ?></p>

        <input type="submit" class="btn" name="AddUser" value="Add user">
        <input type="reset" class="btn-grey" value="Reset">

    </form>
    <!-- Edit User Form -->
    <form id="editUserForm" class="panel" method="POST" novalidate>
        <h3>Edit user</h3>

        <input type="hidden" name="EditUserID"
        value="<?php echo $editUserID; ?>">

        <label for="EditUserSearchEmail">User Email</label>
        <input type="email" id="EditUserSearchEmail"
        name="SearchEmail"
        value="<?php echo htmlspecialchars($searchEmail ?? ''); ?>"
        placeholder="Enter user's email">
        <br>
        <input type="submit" name="FindUser"
        class="btn" value="Find User">
        <p class="error">
        <?php echo $editUserError ?? ''; ?></p>

        <hr>

        <label for="EditUserName">Full name
            <input type="text" id="EditUserName" name="EditName"
            value="<?php echo htmlspecialchars($editUserName ?? ''); ?>" placeholder="Enter The Name">
        </label>
        <p id="EditUserNameError" class="error">
        <?php echo $editUserNameError ?? ''; ?></p>
        <label for="EditUserEmail">Email
        <input
        type="email"
        id="EditUserEmail"
        name="EditEmail"
        value="<?php echo htmlspecialchars($editUserEmail ?? ''); ?>"
        placeholder="Enter The Email">
        </label>
        <p id="EditUserEmailError" class="error">
        <?php echo $editUserEmailError ?? ''; ?></p>
        <label for="EditUserPhone">Phone
            <input type="text" id="EditUserPhone" name="EditPhone"
                value="<?php echo htmlspecialchars($editUserPhone ?? ''); ?>" placeholder="01XXXXXXXXX">
        </label>
        <p id="EditUserPhoneError" class="error">
        <?php echo $editUserPhoneError ?? ''; ?></p>
         <label for="EditUserAge">Age
        <input type="number" id="EditUserAge" name="EditAge"
            value="<?php echo htmlspecialchars($editUserAge ?? ''); ?>"
            placeholder="Enter age"></label>
    <p id="EditUserAgeError" class="error">
        <?php echo $editUserAgeError ?? ''; ?>
    </p>
        <label for="EditUserRole">Role
            <select id="EditUserRole" name="Role">
                <option value="">Select a role</option>
                <option value="customer" <?php if (($editUserRole ?? '') == "customer") echo "selected"; ?>>Customer</option>
                <option value="driver" <?php if (($editUserRole ?? '') == "driver") echo "selected"; ?>>Driver</option>
                <option value="manager" <?php if (($editUserRole ?? '') == "manager") echo "selected"; ?>>Manager</option>
                <option value="admin" <?php if (($editUserRole ?? '') == "admin") echo "selected"; ?>>Admin</option>
            </select>
        </label>
        <p id="EditUserRoleError" class="error">
        <?php echo $editUserRoleError ?? ''; ?></p>    
        <label>Status</label>
        <div class="radiogroup">
            <label>
                <input type="radio" name="UserStatus"
                    value="active" <?php if (($editUserStatus ?? '') == "active") echo "checked"; ?>>
                Active
            </label>
            <label>
                <input type="radio" name="UserStatus"
                    value="inactive" <?php if (($editUserStatus ?? '') == "inactive") echo "checked"; ?>>
                Inactive
            </label>
        </div>
        <p id="EditUserStatusError" class="error">
        <?php echo $editUserStatusError ?? ''; ?></p>
        <label for="EditUserPassword">
            New password (leave empty to keep the old one)
            <input type="password" id="EditUserPassword" name="EditPassword"
                placeholder="At least 8 characters, a letter and a number">
        </label>
        <p id="EditUserPasswordError" class="error">
        <?php echo $editUserPasswordError ?? ''; ?></p>


        <input type="submit" class="btn" name="UpdateUser" value="Update user">
        <input type="reset" class="btn-grey" value="Cancel">

    </form>

</div>  
</body>
</html>