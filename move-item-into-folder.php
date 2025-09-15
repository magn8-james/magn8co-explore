<?php 
include 'load.php'; 

$itemID = isset($_POST['itemID']) ? $_POST['itemID'] : 0;
$itemType = isset($_POST['itemType']) ? $_POST['itemType'] : 0;
$newFolder = isset($_POST['newFolder']) ? $_POST['newFolder'] : 0;

if ($itemType == "folder")
{
    $updated = $scdb->query("UPDATE email_folders SET folderID = '" . $newFolder . "' WHERE ID = '" . $itemID . "';");
}
else if ($itemType == "email")
{
    $updated = $scdb->query("UPDATE emails SET folderID = '" . $newFolder . "' WHERE ID = '" . $itemID . "';");
}