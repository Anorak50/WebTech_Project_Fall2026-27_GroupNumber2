<?php
require_once __DIR__ . "/../../Controller/managerapprovalsController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/managerapprovals.css">
        <script src="../JS/managerapprovals.js" defer></script>
        <title> Manager - Booking Approvals </title>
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
                <a class="active" href="managerapprovals.php"> Booking Approvals </a>
                <a href="managermaintenance.php"> Maintenance Log </a>
                <a href="managerprofile.php"> My Profile </a>
            </div>

            <div class="content" id="app">

                <div class="pagehead">
                    <p class="eyebrow"> MANAGER / BOOKINGS </p>
                    <h1> Booking Approvals </h1>
                    <p> Review customer bookings, approve or reject requests and assign active drivers. </p>
                </div>

                <div class="panel">
                    <div class="panelhead">
                        <div>
                            <h2> Booking Requests </h2>
                            <p class="muted"> A driver can be assigned when a booking is approved or changed later. </p>
                        </div>
                        <div class="filter">
                            <label for="bookingFilter"> Filter by status: </label>
                            <select id="bookingFilter" onchange="filterBookingsAjax()">
                                <option value="" <?php if ($statusFilter === "") echo "selected"; ?>> All statuses </option>
                                <?php foreach (["Pending", "Approved", "Rejected", "Cancelled", "Started", "Completed"] as $st): ?>
                                    <option value="<?php echo $st; ?>" <?php if ($statusFilter === $st) echo "selected"; ?>> <?php echo $st; ?> </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="tablebox">
                        <table>
                            <thead>
                                <tr>
                                    <th> Booking ID </th>
                                    <th> Customer </th>
                                    <th> Car </th>
                                    <th> Rental Dates </th>
                                    <th> Total </th>
                                    <th> Status </th>
                                    <th> Driver </th>
                                    <th> Actions </th>
                                </tr>
                            </thead>
                            <tbody id="bookingRows">
                                <?php echo buildApprovalRowsHtml($db, $bookings); ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </body>
</html>
