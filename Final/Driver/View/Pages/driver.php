<?php 
include "../../Controller/drivercontroller.php"; 
?>

<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/driver.css">
        <script src="../JS/driver.js" defer></script>
        <title> Driver - My Trips </title>
    </head>
    <body>

        <div class="topbar">
            <a class="logo" href="../../../Dashboard/View/Pages/index.php">  Wayfare </a>
            <div class="menu">
                <a href="../../../Dashboard/View/Pages/index.php"> Home </a>
                <a href="driver.php"> My Trips </a>
                <a href="leaves.php"> Leave and profile </a>
                
                <span class="muted"> <?php echo htmlspecialchars($Name); ?> </span>
            </div>
            <a class="btn-grey" href="driver.php?logout=1"> Logout </a>
        </div>

        <div class="container">
                <p id="msg" class="message"> <?php echo $Message; ?> </p>

                <div class="panel">
                    <h3> Trip summary </h3>
                    <div class="stats">
                        <div> <b> <?php echo $Total; ?>  </b> Assigned trips </div>
                        <div> <b> <?php echo $Active; ?> </b> Upcoming / active </div>
                        <div> <b> <?php echo $Completed; ?> </b> Completed </div>
                    </div>
                </div>

                <div class="panel">
                    <h3> My trips </h3>

                    <form id="filterForm" class="toolbar">
                        <select id="statusFilter">
                            <option value=""> All trips </option>
                            <option> Approved </option>
                            <option> Started </option>
                            <option> Completed </option>
                        </select>
                    </form>

                    <form method="post">
                        <div class="tablebox">
                            <table id="tripTable">
                                <tr>
                                    <th> Car </th>
                                    <th> Customer </th>
                                    <th> Dates </th>
                                    <th> Total </th>
                                    <th> Status </th>
                                    <th> Select </th>
                                </tr>
                                <?php foreach($Trips as $Trip) { ?>
                                <tr>
                                    <td> <?php echo htmlspecialchars($Trip["car_name"]); ?> </td>
                                    <td> <?php echo htmlspecialchars($Trip["customer_name"]); ?> </td>
                                    <td> <?php echo $Trip["start_date"]; ?> to <?php echo $Trip["end_date"]; ?> </td>
                                    <td> $<?php echo $Trip["total_amount"]; ?> </td>
                                    <td> <span class="req<?php echo $Trip["status"]; ?>"> <?php echo $Trip["status"]; ?></span> </td>
                                    <td> <input type="radio" name="booking_id" value="<?php echo $Trip["booking_id"]; ?>"> </td>
                                </tr>
                                <?php } ?>
                                
                            </table>
                        </div>
                        <p class="error"><?php echo $TripError; ?></p>

                        <div class="actions">
                            <button class="btn" type="submit"  name="action" value="start"> Start </button>
                            <button class="btn" type="submit"  name="action" value="complete" > Complete </button>
                            <button class="btn-red" type="submit"  name="action" value="decline"> Decline </button>
                        </div>
                    </form>
                </div>
            
        </div>

    </body>
</html>