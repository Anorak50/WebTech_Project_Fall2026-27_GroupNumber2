<?php 
include "../../Controller/dashboardcontroller.php"; 
?>

<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../Design/home.css">
        <script src="../JS/home.js" defer></script>
        <title> Wayfare - Car Rental </title>
    </head>
    <body>

        <div class="topbar">
            <a class="logo" href="index.php">  Wayfare </a>
            <div class="menu">
                <a href="index.php"> Home </a>
                <a href="#cars"> Cars </a>
                <a href="#portals"> Login </a>
            </div>
        </div>

        <div class="header">
            <h1> Rent the right car, right now </h1>
            <p> Clean cars, fair prices and an optional driver. Book in under a minute. </p>
        </div>

        <div class="container">
            <form id="searchForm" class="filterbox" method="post">
                <div class="field">
                    <label for="pickupLocation"> Pickup Location </label>
                    <select id="pickupLocation" name="pickupLocation">
                        <option value=""> Select </option>
                        <?php foreach($Branches as $Branch) { ?>
                        <option value="<?php echo htmlspecialchars($Branch["branch_id"]); ?>" <?php if($PickupLocation == $Branch["branch_id"]){ echo "selected";} ?>> <?php echo htmlspecialchars($Branch["name"]); ?>, <?php echo htmlspecialchars($Branch["city"]); ?> </option>
                        <?php } ?>
                    </select>
                    <p id="PickupLocationError" class="error"><?php echo $PickupLocationError; ?></p>
                </div>
                <div class="field">
                    <label for="dropLocation"> Drop Location </label>
                    <select id="dropLocation" name="dropLocation">
                        <option value=""> Select </option>
                        <?php foreach($Branches as $Branch) { ?>
                        <option value="<?php echo $Branch["branch_id"]; ?>" <?php if($DropLocation == $Branch["branch_id"]){ echo "selected";} ?>> <?php echo htmlspecialchars($Branch["name"]); ?>, <?php echo htmlspecialchars($Branch["city"]); ?> </option>
                        <?php } ?>
                    </select>
                    <p id="DropLocationError" class="error"><?php echo $DropLocationError; ?></p>
                </div>
                <div class="field">
                    <label for="pickupDate"> Pickup Date </label>
                    <input type="date" id="pickupDate" name="pickupDate" value="<?php echo htmlspecialchars($PickupDate); ?>">
                    <p id="PickupDateError" class="error"><?php echo $PickupDateError; ?></p>
                </div>
                <div class="field">
                    <label for="pickupTime"> Pickup Time </label>
                    <input type="time" id="pickupTime" name="pickupTime" value="<?php echo htmlspecialchars($PickupTime); ?>">
                    <p id="PickupTimeError" class="error"><?php echo $PickupTimeError; ?></p>
                </div>
                <div class="field">
                    <label for="returnDate"> Return Date </label>
                    <input type="date" id="returnDate" name="returnDate" value="<?php echo htmlspecialchars($ReturnDate); ?>">
                    <p id="ReturnDateError" class="error"><?php echo $ReturnDateError; ?></p>
                </div>
                <div class="field">
                    <label for="returnTime"> Return Time </label>
                    <input type="time" id="returnTime" name="returnTime" value="<?php echo htmlspecialchars($ReturnTime); ?>">
                    <p id="ReturnTimeError" class="error"><?php echo $ReturnTimeError; ?></p>
                </div>
                <div class="searchbtn">
                    <input type="submit" class="btn" value="Search">
                </div>
            </form>
            <p id="carMsg" class="message"><?php echo $Message; ?></p>
            <?php if($Searched) { ?>
            <p> <a class="btn-grey" href="index.php"> Show all cars </a> </p>
            <?php } ?>

            <h2 id="cars"> Our cars </h2>
            <div class="carlist">

                <?php foreach($Cars as $Car) { ?>
                <div class="carrow">
                    <div class="carpic"> <img src="<?php echo getCarImage($Car["type"]); ?>"> </div>
                    <div class="carinfo">
                        <h3 class="carname"> <?php echo htmlspecialchars($Car["name"]); ?> </h3>
                        <p class="carprice">  <b>$<?php echo $Car["price_per_day"]; ?></b> <span >/ day</span> </p>
                        <ul class="carspecs">
                            <li class="cartype">🚗 <?php echo htmlspecialchars($Car["type"]); ?></li>
                            <li>💺 <?php echo $Car["seats"]; ?> seats</li>
                        </ul>
                        <p class="carlocation"> 📍 <?php echo htmlspecialchars($Car["location"]); ?> <?php if($Car["status"] == "Maintenance") { ?><span > Maintenance </span><?php } ?> </p>
                        <?php if($Car["available"]) { ?>
                        <a class="btn" href="Pages/customerlogin.html">  Rent Now </a>
                        <?php } else { ?>
                        <button class="btn-grey" disabled> Not available </button>
                        <?php } ?>
                    </div>
                </div>

                <?php } ?>
                <?php if(count($Cars) == 0) { ?>
                <p class="center"> No cars found </p>
                <?php } ?>
            </div>

            <h2 id="portals"> Login </h2>
            <p class="center "> Choose your user type to open its login page. </p>
            <div class="grid">

                <div class="card">
                    <div class="cardbody">
                        <h3> Admin </h3>
                        <div > Manages users, branches and all bookings. </div>
                        <div class="cardlink"> <a class="btn" href="../../../Admin/View/Pages/adminlogin.php"> Admin Login </a> </div>
                    </div>
                </div>

                <div class="card">
                    <div class="cardbody">
                        <h3> Manager </h3>
                        <div> Manages the fleet, approves bookings and assigns drivers. </div>
                        <div class="cardlink"> <a class="btn" href="../../../Manager/View/Pages/managerlogin.php"> Manager Login </a> </div>
                    </div>
                </div>

                <div class="card">
                    <div class="cardbody">
                        <h3> Driver </h3>
                        <div > Sees assigned trips and manages leave and profile. </div>
                        <div class="cardlink"> <a class="btn" href="../../../Driver/View/Pages/driverlogin.php"> Driver Login </a> </div>
                    </div>
                </div>

                <div class="card">
                    <div class="cardbody">
                        <h3> Customer </h3>
                        <div > Browses cars, books them and manages bookings. </div>
                        <div class="cardlink"> <a class="btn" href="../../../Customer/View/Pages/customerlogin.php"> Customer Login </a> </div>
                    </div>
                </div>

            </div>

        </div>

        <div class="footer">   Wayfare Car Rental Services </div>

    </body>
</html>