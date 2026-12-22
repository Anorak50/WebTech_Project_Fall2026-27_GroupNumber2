<?php
require_once __DIR__ . "/../../Controller/managermaintenanceController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/managermaintenance.css">
        <script src="../JS/managercommon.js" defer></script>
        <script src="../JS/managermaintenance.js" defer></script>
        <title> Manager - Maintenance </title>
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
                <a class="active" href="managermaintenance.php"> Maintenance Log </a>
                <a href="managerprofile.php"> My Profile </a>
            </div>

            <div class="content" id="app">

                <div class="pagehead">
                    <p class="eyebrow"> MANAGER / FLEET CARE </p>
                    <h1> Maintenance Log </h1>
                    <p> Record vehicle maintenance and keep unavailable cars out of the rental fleet. </p>
                </div>

                <div class="panel">
                    <h2> Add Maintenance Entry </h2>
                    <form id="maintenanceForm" method="post" action="" novalidate>
                        <input type="hidden" name="action" value="add">
                        <fieldset>
                            <legend> Maintenance Information </legend>
                            <table class="formtable">
                                <tr>
                                    <td><label for="MaintenanceCar"> Select Car: </label></td>
                                    <td>
                                        <select id="MaintenanceCar" name="MaintenanceCar">
                                            <option value=""> Select a car </option>
                                            <?php foreach ($cars as $car): ?>
                                                <?php $cId = (string)$car["car_id"]; ?>
                                                <option value="<?php echo htmlspecialchars($cId); ?>" <?php if ($maintenanceCar === $cId) echo "selected"; ?>>
                                                    <?php echo htmlspecialchars($car["name"] . " (" . $car["status"] . ")"); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <p id="MaintenanceCarError" class="error"><?php echo htmlspecialchars($maintenanceCarError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="MaintenanceNote"> Maintenance Note: </label></td>
                                    <td>
                                        <textarea id="MaintenanceNote" name="MaintenanceNote" rows="4" placeholder="Describe the maintenance work (5-500 characters)"><?php echo htmlspecialchars($maintenanceNote); ?></textarea>
                                        <p id="MaintenanceNoteError" class="error"><?php echo htmlspecialchars($maintenanceNoteError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="MaintenanceDate"> Date: </label></td>
                                    <td>
                                        <input type="text" id="MaintenanceDate" name="MaintenanceDate" placeholder="YYYY-MM-DD" value="<?php echo htmlspecialchars($maintenanceDate); ?>">
                                        <p id="MaintenanceDateError" class="error"><?php echo htmlspecialchars($maintenanceDateError); ?></p>
                                    </td>
                                </tr>
                            </table>

                            <div class="actions">
                                <input type="submit" class="btn" value="Add Entry">
                                <input type="reset" class="btn-grey" value="Clear">
                            </div>
                        </fieldset>
                    </form>
                </div>

                <div class="panel">
                    <div class="panelhead">
                        <div>
                            <h2> Maintenance Records </h2>
                            <p class="muted"> Deleting the last maintenance record returns a car to Available if its current status is Maintenance. </p>
                        </div>
                    </div>

                    <div class="tablebox">
                        <table>
                            <thead>
                                <tr>
                                    <th> Record ID </th>
                                    <th> Car </th>
                                    <th> Note </th>
                                    <th> Date </th>
                                    <th> Car Status </th>
                                    <th> Action </th>
                                </tr>
                            </thead>
                            <tbody id="maintenanceRows">
                                <?php if (count($records) === 0): ?>
                                    <tr><td colspan="6" class="empty"> No maintenance records found. </td></tr>
                                <?php else: ?>
                                    <?php foreach ($records as $rec): ?>
                                        <tr>
                                            <td><?php echo (int)$rec["maintenance_id"]; ?></td>
                                            <td><?php echo htmlspecialchars($rec["car_name"]); ?></td>
                                            <td><?php echo htmlspecialchars($rec["note"]); ?></td>
                                            <td><?php echo htmlspecialchars($rec["maintenance_date"]); ?></td>
                                            <td><?php echo renderStatusBadge($rec["car_status"]); ?></td>
                                            <td>
                                                <form method="post" action="" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this maintenance record?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="maintenance_id" value="<?php echo (int)$rec["maintenance_id"]; ?>">
                                                    <button type="submit" class="btn-red"> Delete </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </body>
</html>
