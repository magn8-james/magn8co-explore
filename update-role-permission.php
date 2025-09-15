<?php
include 'load.php';
// error_reporting(E_ALL);
// ini_set("display_errors", 1);

$roleID = isset($_POST['roleID']) ? $_POST['roleID'] : 0;
$permissionID = isset($_POST['permissionID']) ? $_POST['permissionID'] : 0;
$state = isset($_POST['state']) ? $_POST['state'] : 0;

if (isset($permissionID) && isset($state))
{
    $rolePermission = $scdb->get_row("SELECT * FROM role_permissions WHERE permissionID = '" . $permissionID . "' AND roleID = '" . $roleID . "';");

    if ($rolePermission->type)
}

echo true;