<?php include "../../Controller/AdminAuthController.php"; ?>
<?php include "../../Controller/addBranchController.php"; ?>
<?php include "../../Controller/editBranchController.php"; ?>
<?php include "../../Controller/bookingFilterController.php"; ?>
<?php include "../../Controller/branchListController.php"; ?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/admin.css">
    <!-- <script src="../JS/admin.js" defer></script> -->
    <title>Admin - Dashboard</title>
</head>
<body>
    <!-- Topbar -->
    <!-- Topbar -->
<div class="topbar">

    <div class="logo">
        <h2>Wayfare</h2>
        <p>Edit Branches Info</p>
    </div>

    <div class="topbar-nav">
        <div class="menu">
            <a href="admin.php">Home</a>
            <span class="muted">Ark Admin (admin)</span>
        </div>

        <a href="../../Controller/LogoutController.php" id="logoutBtn">
            Logout
        </a>
    </div>

</div>

    <!-- SIDEBAR -->
    <div class="side">
        <a href="admin.php"> Dashboard and users </a>
        <a class="active" href="branches.php"> Branches and bookings </a>
        <!-- <a href="adminregister.php"> Register admin </a> -->
    </div>

    <!-- Content  -->
    <div class="content">
        <div id="msg" class="message"></div>

    <!-- Branches -->
    <div class="panel">
        <h2>Branches</h2>
        <div class="tablebox">
            <table id="branchTable" class="pick">
                    <tr>
                        <th>Branch Name</th>
                        <th>City</th>
                        <th>Cars</th>
                    </tr>
                    <?php foreach ($branchList as $branch) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($branch["name"]); ?></td>
                            <td><?php echo htmlspecialchars($branch["city"]); ?></td>
                            <td><?php echo htmlspecialchars($branch["total_cars"]); ?></td>
                        </tr>
                    <?php } ?>
            </table>
        </div>
    </div>

    <!-- Add Branch -->
    <form id="branchForm" class="panel" method="POST" novalidate>
        <h2>Add Branch</h2>

        <label for="BranchName">Branch Name</label>
        <input type="text" id="BranchName" name="BranchName" value="<?php echo htmlspecialchars($branchName); ?>">


        <label for="BranchCity">City</label>
        <input type="text" id="BranchCity" name="BranchCity" value="<?php echo htmlspecialchars($branchCity); ?>">
        <p id="BranchCityError" class="error"><?php echo $branchError; ?></p>

        <input type="submit" class="btn" name="AddBranch" value="Add Branch"></button>
    </form>

    <!-- Edit Branch -->
    <form id="editBranchForm" class="panel" method="POST" novalidate>
        <h2>Edit Branch</h2>

        <label for="SearchBranchID">Branch ID</label>
        <input type="number" id="SearchBranchID" name="SearchBranchID" value="<?php echo htmlspecialchars($searchBranchID); ?>" placeholder="Enter Branch ID">
        <input type="submit" class="btn" name="FindBranch" value="Find Branch">
        <p class="error"> <?php echo $editBranchError; ?></p>
        <hr>

        <input type="hidden" name="EditBranchID" value="<?php echo $editBranchID; ?>">


        <label for="EditBranchName">Branch Name</label>
        <input type="text" id="EditBranchName" name="EditBranchName" value="<?php echo htmlspecialchars($editBranchName); ?>">

        <label for="EditBranchCity">City</label>
        <input type="text" id="EditBranchCity" name="EditBranchCity" value="<?php echo htmlspecialchars($editBranchCity); ?>">

        <p class="error"> <?php echo $updateBranchError; ?></p>


        <input type="submit" class="btn" name="UpdateBranch" value="Update Branch"></button>
    </form>

    <!-- Booking Filter -->
    <form id="bookingFilterForm" class="panel" method="POST" novalidate>
        <h2>Filter Bookings</h2>

        <label for="BookingStatus">Booking Status</label>
        <select id="BookingStatus" name="BookingStatus">
            <option value="" <?php if ($bookingStatus == "") echo "selected"; ?>>All Statuses</option>
            <option value="Pending" <?php if ($bookingStatus == "Pending") echo "selected"; ?>>Pending</option>
            <option value="Approved" <?php if ($bookingStatus == "Approved") echo "selected"; ?>>Approved</option>
            <option value="Rejected" <?php if ($bookingStatus == "Rejected") echo "selected"; ?>>Rejected</option>
            <option value="Cancelled" <?php if ($bookingStatus == "Cancelled") echo "selected"; ?>>Cancelled</option>
            <option value="Started" <?php if ($bookingStatus == "Started") echo "selected"; ?>>Started</option>
            <option value="Completed" <?php if ($bookingStatus == "Completed") echo "selected"; ?>>Completed</option>
        </select>

        <label for="BookingFrom">From Date</label>
        <input type="date" id="BookingFrom" name="BookingFrom" value="<?php echo htmlspecialchars($bookingFrom); ?>">

        <label for="BookingTo">To Date</label>
        <input type="date" id="BookingTo" name="BookingTo" value="<?php echo htmlspecialchars($bookingTo); ?>">

        <p class="error"> <?php echo $bookingError; ?></p>
        <br>

        <input type="submit" class="btn" value="Apply Filter" name="ApplyFilter"></button>
    </form>

    <!-- Bookings -->
    <div class="panel">
        <h2>Bookings</h2>

        <div class="tablebox">
            <table id="bookingTable" class="pick">
                    <tr>
                        <th>Booking ID</th>
                        <th>Customer</th>
                        <th>Car</th>
                        <th>Branch</th>
                        <th>Booking Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                <?php if (!empty($bookingList))
                { ?>
                <?php foreach ($bookingList as $booking)
                { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($booking["booking_id"]); ?></td>
                        <td><?php echo htmlspecialchars($booking["customer_name"]); ?></td>
                        <td><?php echo htmlspecialchars($booking["car_name"]); ?></td>
                        <td><?php echo htmlspecialchars($booking["branch_name"] ?? "Unassigned"); ?></td>
                        <td><?php echo htmlspecialchars($booking["booking_date"]); ?></td>
                        <td>$<?php echo htmlspecialchars($booking["total_amount"]); ?></td>
                        <td>
                            <span class="badge st-<?php echo htmlspecialchars($booking["status"]); ?>">
                            <?php echo htmlspecialchars($booking["status"]); ?>
                            </span>
                        </td>
                    </tr>
        <?php   } ?>

        <?php } else { ?>
                    <tr>
                        <td colspan="7">No bookings found.</td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</div>

</body>
</html>