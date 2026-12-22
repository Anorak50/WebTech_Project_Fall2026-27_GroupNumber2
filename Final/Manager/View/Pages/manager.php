<?php
require_once __DIR__ . "/../../Controller/managerController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/manager.css">
        <script src="../JS/manager_ajax.js" defer></script>
        <script src="../JS/managervalidation.js" defer></script>
        <title> Manager - Fleet </title>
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
                <a class="active" href="manager.php"> Fleet Management </a>
                <a href="managerapprovals.php"> Booking Approvals </a>
                <a href="managermaintenance.php"> Maintenance Log </a>
                <a href="managerprofile.php"> My Profile </a>
            </div>

            <div class="content" id="app">

                <div class="pagehead">
                    <p class="eyebrow"> MANAGER / FLEET </p>
                    <h1> Fleet Management </h1>
                    <p> Manage cars, update their information and control fleet availability. </p>
                </div>

                <div class="stats">
                    <div> <span> Total Cars </span> <strong id="totalCars"><?php echo $stats["total"]; ?></strong> </div>
                    <div> <span> Available </span> <strong id="availableCars"><?php echo $stats["available"]; ?></strong> </div>
                    <div> <span> Booked </span> <strong id="bookedCars"><?php echo $stats["booked"]; ?></strong> </div>
                    <div> <span> Maintenance </span> <strong id="maintenanceCars"><?php echo $stats["maintenance"]; ?></strong> </div>
                </div>

                <div class="panel">
                    <h2 id="carFormTitle"><?php echo htmlspecialchars($formTitle); ?></h2>
                    <form id="carForm" method="post" action="" onreset="resetCarFormState()" novalidate>
                        <input type="hidden" name="action" value="save">
                        <input type="hidden" id="CarId" name="CarId" value="<?php echo htmlspecialchars($carId); ?>">

                        <fieldset>
                            <legend> Car Information </legend>
                            <table class="formtable">
                                <tr>
                                    <td><label for="CarName"> Car Name: </label></td>
                                    <td>
                                        <input type="text" id="CarName" name="CarName" placeholder="Enter car name" value="<?php echo htmlspecialchars($carName); ?>">
                                        <p id="CarNameError" class="error"><?php echo htmlspecialchars($carNameError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="CarType"> Car Type: </label></td>
                                    <td>
                                        <select id="CarType" name="CarType">
                                            <option value=""> Select car type </option>
                                            <?php foreach (["Sedan", "SUV", "Van", "Hatchback"] as $typeOpt): ?>
                                                <option value="<?php echo $typeOpt; ?>" <?php if ($carType === $typeOpt) echo "selected"; ?>> <?php echo $typeOpt; ?> </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <p id="CarTypeError" class="error"><?php echo htmlspecialchars($carTypeError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="CarSeats"> Seats: </label></td>
                                    <td>
                                        <input type="text" id="CarSeats" name="CarSeats" placeholder="1 to 60" value="<?php echo htmlspecialchars($carSeats); ?>">
                                        <p id="CarSeatsError" class="error"><?php echo htmlspecialchars($carSeatsError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="CarPrice"> Price Per Day ($): </label></td>
                                    <td>
                                        <input type="text" id="CarPrice" name="CarPrice" placeholder="10.00 to 50000.00" value="<?php echo htmlspecialchars($carPrice); ?>">
                                        <p id="CarPriceError" class="error"><?php echo htmlspecialchars($carPriceError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="CarBranch"> Branch: </label></td>
                                    <td>
                                        <select id="CarBranch" name="CarBranch">
                                            <option value=""> Select a branch </option>
                                            <?php foreach ($branches as $branch): ?>
                                                <?php $bId = (string)$branch["branch_id"]; ?>
                                                <option value="<?php echo htmlspecialchars($bId); ?>" <?php if ($carBranch === $bId) echo "selected"; ?>>
                                                    <?php echo htmlspecialchars($branch["name"] . " - " . $branch["city"]); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <p id="CarBranchError" class="error"><?php echo htmlspecialchars($carBranchError); ?></p>
                                    </td>
                                </tr>
                                <tr>
                                    <td><label for="CarStatus"> Status: </label></td>
                                    <td>
                                        <select id="CarStatus" name="CarStatus">
                                            <?php foreach (["Available", "Booked", "Maintenance"] as $statusOpt): ?>
                                                <option value="<?php echo $statusOpt; ?>" <?php if ($carStatus === $statusOpt) echo "selected"; ?>> <?php echo $statusOpt; ?> </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <p id="CarStatusError" class="error"><?php echo htmlspecialchars($carStatusError); ?></p>
                                    </td>
                                </tr>
                            </table>

                            <div class="actions">
                                <input type="submit" id="carSubmit" class="btn" value="<?php echo htmlspecialchars($submitLabel); ?>">
                                <input type="reset" class="btn-grey" value="Clear">
                            </div>
                        </fieldset>
                    </form>
                </div>

                <div class="panel">
                    <div class="panelhead">
                        <div>
                            <h2> Car Fleet </h2>
                            <p class="muted"> All cars currently registered in Wayfare. </p>
                        </div>
                        <input type="text" id="carSearch" class="search" placeholder="Search car name" oninput="searchFleetCars()">
                    </div>

                    <div class="tablebox">
                        <table>
                            <thead>
                                <tr>
                                    <th> ID </th>
                                    <th> Car Name </th>
                                    <th> Type </th>
                                    <th> Seats </th>
                                    <th> Price / Day </th>
                                    <th> Branch </th>
                                    <th> Status </th>
                                    <th> Actions </th>
                                </tr>
                            </thead>
                            <tbody id="carRows">
                                <?php echo buildFleetRowsHtml($cars); ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

    </body>
</html>
