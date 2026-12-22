<?php
require_once __DIR__ . "/../Model/db.php";

$branchName = "";
$branchCity = "";
$branchError = "";


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["AddBranch"]))
{
    $branchName = trim($_POST["BranchName"] ?? "");
    $branchCity = trim($_POST["BranchCity"] ?? "");

    if ($branchName == "")
    {
        $branchError = "Branch name is required.";
    }
    else if ($branchCity == "")
    {
        $branchError = "City is required.";
    }
    else if (!preg_match("/^[a-zA-Z][a-zA-Z .'-]{1,99}$/", $branchName))
    {
        $branchError = "Invalid branch name.";
    }
    else if (!preg_match("/^[a-zA-Z][a-zA-Z .'-]{1,99}$/", $branchCity))
    {
        $branchError = "Invalid city name.";
    }
    else
    {
        $db = new Database();
        $result = $db->addBranch($branchName, $branchCity);
        if ($result)
        {
            header("Location: branches.php");
            exit();
        }
        else
        {
            $branchError = "Failed to add branch.";
        }
    }
}

?>