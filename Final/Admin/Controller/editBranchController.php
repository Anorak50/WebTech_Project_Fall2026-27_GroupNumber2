<?php
require_once __DIR__ . "/../Model/db.php";


$editBranchID = 0;
$searchBranchID = $editBranchName = $editBranchCity = $editBranchError = $updateBranchError = "";



$db = new Database();

if(isset($_POST["FindBranch"]))
{
    $searchBranchID = $_POST["SearchBranchID"] ?? "";
    if ($searchBranchID == "" || !is_numeric($searchBranchID) || $searchBranchID <= 0)
    {
        $editBranchError = "Please enter a valid Branch ID.";
    }
    else
    {
        $branch = $db->getBranchById($searchBranchID);
        if($branch)
        {
            $editBranchID = $branch["branch_id"];
            $editBranchName = $branch["name"];
            $editBranchCity = $branch["city"];
        }
        else
        {
            $editBranchError = "No branch found with this ID.";
        }
    }
}
else if(isset($_POST["UpdateBranch"]))
{
    $editBranchID = (int)($_POST["EditBranchID"] ?? 0);
    $editBranchName = trim($_POST["EditBranchName"] ?? "");
    $editBranchCity = trim($_POST["EditBranchCity"] ?? "");
    if($editBranchID <= 0)
    {
        $updateBranchError = "Invalid Branch ID.";
    }
    else if($editBranchName == "")
    {
        $updateBranchError = "Branch name is required.";
    }
    else if($editBranchCity == "")
    {
        $updateBranchError = "City is required.";
    }
    else
    {
        $result = $db->updateBranch($editBranchID, $editBranchName, $editBranchCity);
        if($result)
        {   
            header("Location: branches.php");
            exit();
        }
        else
        {
            $updateBranchError = "Failed to update branch.";
        }
    }
}

?>