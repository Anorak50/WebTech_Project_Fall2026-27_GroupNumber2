<?php
session_start();
session_unset();
session_destroy();
header("Location: ../../../Dashboard/View/Pages/index.php");
exit();
?>